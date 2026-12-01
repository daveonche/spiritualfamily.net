<?php
/**
 * Dataroot delta export for the old shared host (Story S1.13 carry-forward).
 *
 * The fresh production restore needs the dataroot files the old host
 * gained since the VPS dataroot snapshot, but the old host has no SSH and
 * the full dataroot is ~48 GB. Uploaded into the old site's document
 * root, this script packs only files with mtime newer than a cutoff
 * epoch into resumable, downloadable batches. Read-only against the live
 * dataroot; no Elgg APIs; PHP 7.x syntax (the old host's runtime).
 *
 * Setup: set DATAROOT_PATH and ACCESS_KEY below, upload next to the
 * site's index.php under an unguessable name, drive over HTTPS, then
 * delete the script and the state directory once the VPS import is
 * verified.
 *
 * Actions (append &key=<ACCESS_KEY> to every URL):
 *   ?action=ping                  environment and progress report
 *   ?action=scan[&cutoff=<epoch>] resumable walk; the first call stores
 *                                 the cutoff (default: 6 months before
 *                                 that request)
 *   ?action=pack                  pack the next batch from the match list
 *   ?action=list                  JSON manifest: batches, sizes, md5s
 *   ?action=download&batch=<name> stream one batch (single Range honored)
 *   ?action=reset                 wipe all state
 *
 * Cutoff guidance: set it at or before the recorded VPS dataroot transfer
 * date — never at the VPS probe's newest mtime (cron logs, regenerated
 * icons and bot avatars are VPS-side noise, not upload signals). Use 0
 * for a full export; omit &cutoff for the six-month default. Over-
 * inclusion is harmless (extraction overwrites identical content);
 * under-inclusion is the only failure mode. For a final pre-cutover
 * top-up, reset and re-scan with cutoff = the epoch this run's first
 * scan started.
 *
 * Batches land in .delta_export_state/output/ next to this script,
 * web-denied via a generated .htaccess; verify each batch md5 against
 * ?action=list on the VPS before extracting.
 */

declare(strict_types=1);

const DATAROOT_PATH = '/CHANGE/ME/to/the/elgg/data/directory';
const ACCESS_KEY = '';
const STATE_DIR_NAME = '.delta_export_state';
const SCAN_TIME_BUDGET = 20;          // seconds of walking per scan request
const SCAN_MAX_ENTRIES = 50000;       // hard yield cap per scan request
const BATCH_MAX_BYTES = 134217728;    // 128 MiB uncompressed per batch
const BATCH_MAX_FILES = 1000;         // files per batch
const DOWNLOAD_CHUNK_BYTES = 4194304; // 4 MiB streaming chunks
const DEFAULT_CUTOFF_AGE = '-6 months'; // scan default when &cutoff is omitted

/** Fail the request with a JSON error payload and a non-200 status. */
function fail(string $message, int $status = 500): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array('error' => $message)) . "\n";
    exit(1);
}

function state_dir(): string
{
    return __DIR__ . '/' . STATE_DIR_NAME;
}

function state_path(string $name): string
{
    return state_dir() . '/' . $name;
}

function output_dir(): string
{
    return state_dir() . '/output';
}

/** Load state.json, or bootstrap a fresh state array. */
function load_state(): array
{
    $file = state_path('state.json');
    if (is_file($file)) {
        $state = json_decode((string) file_get_contents($file), true);
        if (is_array($state)) {
            return $state;
        }
        fail('state.json is corrupt; run ?action=reset and restart');
    }
    return array(
        'cutoff' => null,
        'stack' => null,
        'scanned' => false,
        'examined' => 0,
        'matched' => 0,
        'packed' => 0,
        'skipped_missing' => 0,
        'batch_seq' => 0,
        'batches' => array(),
    );
}

/** Persist state atomically (temp file + rename). */
function save_state(array $state): void
{
    $tmp = state_path('state.json.tmp');
    if (file_put_contents($tmp, json_encode($state), LOCK_EX) === false
        || !rename($tmp, state_path('state.json'))
    ) {
        fail('cannot persist state.json');
    }
}

/** Create state/output dirs (0700) and web-deny them via .htaccess. */
function ensure_state_dir(): void
{
    foreach (array(state_dir(), output_dir()) as $dir) {
        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
            fail('cannot create state directory: ' . $dir);
        }
    }
    $htaccess = state_dir() . '/.htaccess';
    if (!is_file($htaccess)) {
        file_put_contents(
            $htaccess,
            "Require all denied\n"
            . "<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n"
        );
    }
}

/**
 * Walk DATAROOT_PATH depth-first (entries sorted per directory;
 * subdirectories pushed in reverse so the stack pops in sorted order)
 * and append every file with mtime > cutoff to matches.txt. The
 * unprocessed directory stack persists between requests, so a scan
 * resumes where the time budget stopped it; directories are processed
 * atomically (the budget is checked between directories only), so no
 * duplicate match lines can be produced.
 */
function scan_step(array &$state): array
{
    if ($state['scanned']) {
        return array(
            'done' => true,
            'examined_this_request' => 0,
            'matched_this_request' => 0,
            'unreadable_directories' => array(),
        );
    }
    $root = rtrim(DATAROOT_PATH, '/\\');
    if (!is_dir($root)) {
        fail('DATAROOT_PATH is not a directory: ' . $root);
    }
    $stack = $state['stack'];
    if ($stack === null) {
        $stack = array($root);
    }
    $cutoff = (int) $state['cutoff'];
    $handle = fopen(state_path('matches.txt'), 'ab');
    if ($handle === false) {
        fail('cannot append to matches.txt');
    }
    $start = time();
    $examined = 0;
    $matched = 0;
    $unreadable = array();
    while ($stack !== []) {
        if ((time() - $start) >= SCAN_TIME_BUDGET || $examined >= SCAN_MAX_ENTRIES) {
            break;
        }
        $dir = array_pop($stack);
        $entries = scandir($dir, SCANDIR_SORT_ASCENDING);
        if ($entries === false) {
            $unreadable[] = $dir;
            continue;
        }
        $subdirs = array();
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $dir . '/' . $entry;
            $examined++;
            if (is_dir($path)) {
                $subdirs[] = $path;
                continue;
            }
            if (!is_file($path)) {
                continue; // broken symlink or special file
            }
            $mtime = filemtime($path);
            if ($mtime !== false && $mtime > $cutoff) {
                fwrite($handle, substr($path, strlen($root) + 1) . "\n");
                $matched++;
            }
        }
        $stack = array_merge($stack, array_reverse($subdirs));
    }
    fclose($handle);
    $state['stack'] = ($stack === []) ? null : $stack;
    $state['scanned'] = ($stack === []);
    $state['examined'] += $examined;
    $state['matched'] += $matched;
    return array(
        'done' => $state['scanned'],
        'examined_this_request' => $examined,
        'matched_this_request' => $matched,
        'unreadable_directories' => $unreadable,
    );
}

/**
 * Pack the next batch from matches.txt (files from index state.packed
 * onward, up to BATCH_MAX_BYTES uncompressed or BATCH_MAX_FILES; a file
 * larger than the limit is packed alone). ZipArchive when available,
 * else a pure-PHP ustar tarball. The batch enters the manifest with size
 * and md5 only after the archive closes, so an interrupted pack is
 * simply retried.
 */
function pack_next_batch(array &$state): array
{
    if (!$state['scanned']) {
        fail('scan not finished; repeat ?action=scan until done=true before packing');
    }
    $root = rtrim(DATAROOT_PATH, '/\\');
    $lines = file(state_path('matches.txt'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        fail('cannot read matches.txt');
    }
    $total = count($lines);
    if ($state['packed'] >= $total) {
        return array(
            'done' => true,
            'packed_total' => $state['packed'],
            'match_total' => $total,
        );
    }
    set_time_limit(0); // best effort; hosts that forbid it keep the default
    $number = (int) $state['batch_seq'] + 1;
    $use_zip = class_exists('ZipArchive');
    $name = sprintf('delta_batch_%04d.%s', $number, $use_zip ? 'zip' : 'tar');
    $target = output_dir() . '/' . $name;

    $archive = null;
    $tar = null;
    if ($use_zip) {
        $archive = new ZipArchive();
        if ($archive->open($target, ZipArchive::CREATE) !== true) {
            fail('cannot create zip archive: ' . $target);
        }
    } else {
        $tar = fopen($target, 'wb');
        if ($tar === false) {
            fail('cannot create tar archive: ' . $target);
        }
    }

    $included = 0;
    $bytes = 0;
    $missing = 0;
    $index = (int) $state['packed'];
    while ($index < $total
        && $included < BATCH_MAX_FILES
        && ($included === 0 || $bytes < BATCH_MAX_BYTES)
    ) {
        $rel = $lines[$index];
        $index++;
        $abs = $root . '/' . $rel;
        if (!is_file($abs)) {
            $missing++; // deleted since the scan; recorded, then skipped
            $state['skipped_missing']++;
            continue;
        }
        $size = filesize($abs);
        if ($size === false) {
            $missing++;
            continue;
        }
        if ($included > 0 && $bytes + $size > BATCH_MAX_BYTES) {
            $index--; // put the file back for the next batch
            break;
        }
        if ($archive !== null) {
            if (!$archive->addFile($abs, $rel)) {
                fail('zip addFile failed: ' . $rel);
            }
        } else {
            tar_write_file($tar, $abs, $rel, $size);
        }
        $included++;
        $bytes += $size;
    }

    if ($archive !== null) {
        if (!$archive->close()) {
            fail('zip close failed for ' . $name);
        }
    } else {
        tar_finish($tar);
    }

    $md5 = md5_file($target);
    if ($md5 === false) {
        fail('cannot hash the finished batch: ' . $name);
    }
    $state['packed'] = $index;
    $state['batch_seq'] = $number;
    $state['batches'][] = array(
        'name' => $name,
        'files' => $included,
        'bytes' => (int) filesize($target),
        'md5' => $md5,
    );
    return array(
        'done' => ($state['packed'] >= $total),
        'batch' => $name,
        'files' => $included,
        'uncompressed_bytes' => $bytes,
        'missing_skipped' => $missing,
        'packed_total' => $state['packed'],
        'match_total' => $total,
    );
}

/**
 * Write one file into a ustar tarball (pure-PHP fallback): 512-byte
 * header, content padded to 512 bytes; names longer than 100 chars are
 * split into prefix + name per the ustar format.
 */
function tar_write_file($handle, string $abs_path, string $archive_path, int $size): void
{
    $name = $archive_path;
    $prefix = '';
    if (strlen($name) > 100) {
        $pos = strrpos(substr($name, 0, 100), '/');
        if ($pos === false || $pos > 155 || strlen($name) - $pos - 1 > 100) {
            fail('tar name too long and not splittable: ' . $name);
        }
        $prefix = substr($name, 0, $pos);
        $name = substr($name, $pos + 1);
    }
    $mtime = filemtime($abs_path);
    if ($mtime === false) {
        fail('cannot stat for packing: ' . $abs_path);
    }
    $header = str_pad($name, 100, "\0")
        . str_pad('644', 7, '0', STR_PAD_LEFT) . "\0"
        . str_pad('0', 7, '0', STR_PAD_LEFT) . "\0"
        . str_pad('0', 7, '0', STR_PAD_LEFT) . "\0"
        . str_pad(decoct($size), 11, '0', STR_PAD_LEFT) . "\0"
        . str_pad(decoct($mtime), 11, '0', STR_PAD_LEFT) . "\0"
        . '        ' // checksum placeholder (8 spaces)
        . '0'        // typeflag: regular file
        . str_pad('', 100, "\0") // linkname
        . 'ustar' . "\0" . '00'  // magic + version
        . str_pad('', 32, "\0")  // uname
        . str_pad('', 32, "\0")  // gname
        . str_pad('', 8, "\0")   // devmajor
        . str_pad('', 8, "\0")   // devminor
        . str_pad($prefix, 155, "\0");
    $header = str_pad($header, 512, "\0");
    $checksum = array_sum(unpack('C*', $header));
    $header = substr($header, 0, 148)
        . str_pad(decoct($checksum), 6, '0', STR_PAD_LEFT) . "\0 "
        . substr($header, 156);
    fwrite($handle, $header);

    $fh = fopen($abs_path, 'rb');
    if ($fh === false) {
        fail('cannot read for packing: ' . $abs_path);
    }
    $written = 0;
    while (!feof($fh)) {
        $chunk = fread($fh, DOWNLOAD_CHUNK_BYTES);
        if ($chunk === false || $chunk === '') {
            break;
        }
        fwrite($handle, $chunk);
        $written += strlen($chunk);
    }
    fclose($fh);
    if ($written !== $size) {
        fail('file changed size while packing: ' . $abs_path);
    }
    $padding = (512 - ($size % 512)) % 512;
    if ($padding > 0) {
        fwrite($handle, str_repeat("\0", $padding));
    }
}

/** Close a ustar tarball: two zero blocks, padded to a 10240-byte record. */
function tar_finish($handle): void
{
    fwrite($handle, str_repeat("\0", 1024));
    $remainder = ftell($handle) % 10240;
    if ($remainder > 0) {
        fwrite($handle, str_repeat("\0", 10240 - $remainder));
    }
    fclose($handle);
}

/**
 * Stream one batch; a single "bytes=a-b" (or suffix "bytes=-n") Range is
 * honored so an interrupted transfer resumes instead of restarting.
 */
function stream_batch(array $batch): void
{
    $file = output_dir() . '/' . $batch['name'];
    $size = (int) filesize($file);
    $start = 0;
    $end = $size - 1;
    $status = 200;
    if (isset($_SERVER['HTTP_RANGE'])
        && preg_match('/^bytes=(\d*)-(\d*)$/', (string) $_SERVER['HTTP_RANGE'], $m) === 1
    ) {
        if ($m[1] === '' && $m[2] !== '') {
            $start = max(0, $size - (int) $m[2]);
        } else {
            if ($m[1] !== '') {
                $start = (int) $m[1];
            }
            if ($m[2] !== '') {
                $end = min((int) $m[2], $size - 1);
            }
        }
        if ($start > $end || $start >= $size) {
            http_response_code(416);
            header('Content-Range: bytes */' . (string) $size);
            exit(1);
        }
        $status = 206;
    }
    http_response_code($status);
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $batch['name'] . '"');
    header('Accept-Ranges: bytes');
    header('Content-Length: ' . (string) ($end - $start + 1));
    if ($status === 206) {
        header('Content-Range: bytes ' . $start . '-' . $end . '/' . (string) $size);
    }
    set_time_limit(0);
    while (ob_get_level() > 0) {
        ob_end_flush();
    }
    $handle = fopen($file, 'rb');
    if ($handle === false) {
        fail('cannot open batch for streaming: ' . $batch['name']);
    }
    fseek($handle, $start);
    $left = $end - $start + 1;
    while ($left > 0) {
        $chunk = fread($handle, min(DOWNLOAD_CHUNK_BYTES, $left));
        if ($chunk === false || $chunk === '') {
            break;
        }
        echo $chunk;
        $left -= strlen($chunk);
        flush();
    }
    fclose($handle);
    exit(0);
}

/** Wipe the state directory so the next run starts fresh. */
function reset_state(): void
{
    $dir = state_dir();
    if (!is_dir($dir)) {
        return;
    }
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iterator as $item) {
        $path = (string) $item;
        if ($item->isDir()) {
            if (!rmdir($path)) {
                fail('cannot remove directory during reset: ' . $path);
            }
        } elseif (!unlink($path)) {
            fail('cannot remove file during reset: ' . $path);
        }
    }
    if (!rmdir($dir)) {
        fail('cannot remove state directory during reset');
    }
}

/** Environment and progress report for ?action=ping. */
function ping_report(array $state): array
{
    $root = rtrim(DATAROOT_PATH, '/\\');
    return array(
        'php' => PHP_VERSION,
        'zip_archive' => class_exists('ZipArchive'),
        'dataroot' => $root,
        'dataroot_is_dir' => is_dir($root),
        'dataroot_readable' => is_dir($root) && is_readable($root),
        'script_dir_writable' => is_writable(__DIR__),
        'disk_free_bytes' => function_exists('disk_free_space')
            ? (int) disk_free_space(__DIR__)
            : null,
        'cutoff' => $state['cutoff'],
        'cutoff_utc' => $state['cutoff'] !== null ? gmdate('c', (int) $state['cutoff']) : null,
        'scanned' => $state['scanned'],
        'examined_entries' => $state['examined'],
        'matched_files' => $state['matched'],
        'packed_files' => $state['packed'],
        'batches' => count($state['batches']),
    );
}

// ---- entry point ---------------------------------------------------------

if (ACCESS_KEY === '') {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "ACCESS_KEY is empty: edit the script before use\n";
    exit(1);
}

$key = isset($_GET['key']) ? (string) $_GET['key'] : '';
if ($key === '' || !hash_equals(ACCESS_KEY, $key)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "forbidden: missing or wrong ?key=\n";
    exit(1);
}

$action = isset($_GET['action']) ? (string) $_GET['action'] : '';
if ($action === '') {
    fail('missing ?action= (ping, scan, pack, list, download, reset)', 400);
}

ensure_state_dir();
$state = load_state();

switch ($action) {
    case 'ping':
        $payload = ping_report($state);
        break;
    case 'scan':
        if ($state['cutoff'] === null) {
            $cutoff = isset($_GET['cutoff']) ? trim((string) $_GET['cutoff']) : '';
            if ($cutoff === '') {
                $default = strtotime(DEFAULT_CUTOFF_AGE);
                if ($default === false) {
                    fail('cannot compute the default cutoff age: ' . DEFAULT_CUTOFF_AGE);
                }
                $state['cutoff'] = $default;
            } elseif (preg_match('/^\d+$/', $cutoff)) {
                $state['cutoff'] = (int) $cutoff;
            } else {
                fail('cutoff must be epoch seconds, or omit it for the ' . DEFAULT_CUTOFF_AGE . ' default');
            }
        }
        $payload = array_merge(
            array('cutoff' => $state['cutoff']),
            scan_step($state)
        );
        break;
    case 'pack':
        $payload = pack_next_batch($state);
        break;
    case 'list':
        $payload = array(
            'cutoff' => $state['cutoff'],
            'cutoff_utc' => $state['cutoff'] !== null ? gmdate('c', (int) $state['cutoff']) : null,
            'scanned' => $state['scanned'],
            'examined_entries' => $state['examined'],
            'matched_files' => $state['matched'],
            'packed_files' => $state['packed'],
            'skipped_missing' => $state['skipped_missing'],
            'batches' => $state['batches'],
        );
        break;
    case 'download':
        $name = isset($_GET['batch']) ? (string) $_GET['batch'] : '';
        $found = null;
        foreach ($state['batches'] as $batch) {
            if ($batch['name'] === $name) {
                $found = $batch;
                break;
            }
        }
        if ($found === null) {
            fail('unknown batch (run ?action=list): ' . $name, 404);
        }
        stream_batch($found); // exits
        break;
    case 'reset':
        reset_state();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('reset' => true)) . "\n";
        exit(0);
    default:
        fail('unknown action: ' . $action, 400);
}

if ($action === 'scan' || $action === 'pack') {
    save_state($state);
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($payload) . "\n";
