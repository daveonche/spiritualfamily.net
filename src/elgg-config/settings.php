<?php
/**
 * Defines database credentials.
 *
 * Most of Elgg's configuration is stored in the database.  This file contains the
 * credentials to connect to the database, as well as a few optional configuration
 * values.
 *
 * The Elgg installation attempts to populate this file with the correct settings
 * and then rename it to settings.php.
 *
 * @todo Turn this into something we handle more automatically.
 * @package    Elgg.Core
 * @subpackage Configuration
 */

date_default_timezone_set(getenv("ELGG_TIMEZONE"));

global $CONFIG;
if (!isset($CONFIG)) {
	$CONFIG = new \stdClass;
}

/*
 * Standard configuration
 *
 * You will use the same database connection for reads and writes.
 * This is the easiest configuration, and will suit 99.99% of setups. However, if you're
 * running a really popular site, you'll probably want to spread out your database connections
 * and implement database replication.  That's beyond the scope of this configuration file
 * to explain, but if you know you need it, skip past this section.
 */

/**
 * The database username
 *
 * @global string $CONFIG->dbuser
 */
$CONFIG->dbuser = getenv("MYSQL_USER");

/**
 * The database password
 *
 * @global string $CONFIG->dbpass
 */
$CONFIG->dbpass = getenv("MYSQL_PASSWORD");

/**
 * The database name
 *
 * @global string $CONFIG->dbname
 */
$CONFIG->dbname = getenv("MYSQL_DATABASE");

/**
 * The database host.
 *
 * For most installations, this is 'localhost'
 *
 * @global string $CONFIG->dbhost
 */
$CONFIG->dbhost = getenv("MYSQL_HOST");

/**
 * The database prefix
 *
 * This prefix will be appended to all Elgg tables.  If you're sharing
 * a database with other applications, use a database prefix to namespace tables
 * in order to avoid table name collisions.
 *
 * @global string $CONFIG->dbprefix
 */
$CONFIG->dbprefix = getenv("ELGG_DB_PREFIX");

/**
 * Multiple database connections
 *
 * Elgg supports master/slave MySQL configurations. The master should be set as
 * the 'write' connection and the slave(s) as the 'read' connection(s).
 *
 * To use, uncomment the below configuration and update for your site.
 */
//$CONFIG->db['split'] = true;

//$CONFIG->db['write']['dbuser'] = "";
//$CONFIG->db['write']['dbpass'] = "";
//$CONFIG->db['write']['dbname'] = "";
//$CONFIG->db['write']['dbhost'] = "";

//$CONFIG->db['read'][0]['dbuser'] = "";
//$CONFIG->db['read'][0]['dbpass'] = "";
//$CONFIG->db['read'][0]['dbname'] = "";
//$CONFIG->db['read'][0]['dbhost'] = "";
//$CONFIG->db['read'][1]['dbuser'] = "";
//$CONFIG->db['read'][1]['dbpass'] = "";
//$CONFIG->db['read'][1]['dbname'] = "";
//$CONFIG->db['read'][1]['dbhost'] = "";

/**
 * Memcache setup (optional)
 * This is where you may optionally set up memcache.
 *
 * Requirements:
 * 	1) One or more memcache servers (http://www.danga.com/memcached/)
 *  2) PHP memcache wrapper (http://php.net/manual/en/memcache.setup.php)
 *
 * You can set a namespace prefix if you run multiple Elgg instances
 * on the same Memcache server.
 *
 * Note: Multiple server support is only available on server 1.2.1
 * or higher with PECL library > 2.0.0
 */
//$CONFIG->memcache = true;
//
//$CONFIG->memcache_servers = array (
//	array('server1', 11211),
//	array('server2', 11211)
//);

// namespace prefix
// $CONFIG->memcache_namespace_prefix = '';

/**
 * Better caching performance
 *
 * Configuring the location of your data directory and enabling simplecache in
 * the settings.php file improves caching performance. It allows Elgg to skip
 * connecting to the database when serving cached JavaScript and CSS files. If
 * you uncomment and configure these settings, you will not be able to change
 * them from the Elgg advanced settings page.
 */
$CONFIG->dataroot = getenv("WWW_DATA") . "/";
//$CONFIG->simplecache_enabled = true;

/**
 * Enable the boot cache
 *
 * Elgg can store most non-user-specific boot up data in a cache. If you want to
 * enable this, uncomment the next line to set it to 10. Although Elgg has a built-
 * in invalidation strategy for this cache, you should consider a small TTL to
 * minimize the damage if the cache should grow stale.
 */
//$CONFIG->boot_cache_ttl = 10;

/**
 * Set cache directory
 *
 * By default, Elgg uses the data directory to store cache files, but this may
 * be undesirable for sites with the data directory on a distributed file system
 * (e.g. multiple servers with load balancing). You can specify a separate location
 * for the cache files here.
 */
$CONFIG->cacheroot = getenv("WWW_CACHE") . "/";

/**
 * Site URL (Story S1.9 Step 8)
 *
 * Elgg 3.3 sniffs the site URL from the Symfony Request object when
 * $CONFIG->wwwroot is unset (engine/classes/Elgg/Config.php: "If not
 * provided, this is sniffed from the Symfony Request object"). Behind
 * the production TLS-terminating proxy the sniff yields http:// —
 * breaking the upgrade path's RewriteTest self-check and every
 * generated absolute URL. Pin the URL per environment instead:
 * ELGG_WWWROOT must carry the scheme (https:// in production via
 * Coolify environment settings). Unset or empty keeps the
 * request-sniffing fallback (direct, unproxied local development).
 */
$elggWwwroot = getenv("ELGG_WWWROOT");
if ($elggWwwroot !== false && $elggWwwroot !== '') {
	$CONFIG->wwwroot = rtrim($elggWwwroot, '/') . '/';
}

/**
 * Logging verbosity
 *
 * Per-environment log verbosity (Story S1.8 Step 1; level set updated at
 * the S1.13 Elgg 7.1.4 hop): the value is read from the environment,
 * never hard-coded. Valid values are the PSR-3 log levels the 7.x logger
 * accepts — the core's own MigrateDebugConfig supported_levels: debug,
 * info, notice, warning, error, critical, alert, emergency. The 2.3-era
 * uppercase names (OFF, INFO, ...) are rejected by Elgg 7's
 * Elgg\Logger::assertLevel() — a boot-fataling InvalidArgumentException
 * on every request (deprecated in 6.1, removed in 7.x).
 *
 * warning (the committed template default) logs errors and deprecation
 * notices — the early-warning signal for the next major-version upgrade —
 * without notice-level chatter. notice is the verbose development value.
 *
 * When the variable is unset or invalid, $CONFIG->debug stays unset and
 * the core logger derives its level from error_reporting() (with the
 * E_ALL baseline set below: notice).
 */
$elggDebugLevel = getenv("ELGG_DEBUG_LEVEL");
if ($elggDebugLevel !== false && in_array($elggDebugLevel, array('debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'), true)) {
	$CONFIG->debug = $elggDebugLevel;
}

/**
 * Log file destination
 *
 * Per-environment log destination (Story S1.8 Step 1): Elgg 2.3 writes
 * every log event through PHP's error_log() (exception handler, PHP
 * error handler, and the default elgg_dump path), so the destination is
 * the error_log ini setting.
 *
 * When ELGG_LOG_FILE is set, log events are appended to that file (it
 * must live on a persistent volume — see compose.yml fs-dataroot).
 * When unset (the committed template default), the SAPI default applies:
 * under the image's Apache/mod_php web SAPI that is the Apache error log
 * (symlinked to container stderr) — observable via `docker compose logs app`.
 */
$elggLogFile = getenv("ELGG_LOG_FILE");
if ($elggLogFile !== false && $elggLogFile !== '') {
	ini_set('error_log', $elggLogFile);
}

/**
 * PHP error handling baseline (Story S1.8 Step 2)
 *
 * Elgg's sanctioned handlers — _elgg_php_error_handler and
 * _elgg_php_exception_handler, registered by Elgg\BootService during
 * boot — capture uncaught errors and exceptions into the application
 * log. Every sink writes through PHP's error_log(), so their output
 * follows the per-environment destination wired above (ELGG_LOG_FILE)
 * and the severity filtering of ELGG_DEBUG_LEVEL. This baseline feeds
 * those handlers completely and keeps the log the only observable
 * channel:
 *
 * - error_reporting(E_ALL): every diagnostic — including deprecation
 *   notices, the early-warning signal for the next major-version
 *   upgrade — reaches the core handler (its elgglib.php gate checks
 *   error_reporting()).
 * - display_errors off: internal detail is never exposed in responses,
 *   in either environment shape.
 * - log_errors on: PHP-level errors outside the core handlers (early
 *   bootstrap, fatal shutdowns) still land in the configured log.
 */
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

/**
 * Enable SendFile file serving
 *
 * After enabling X-Sendfile/X-Accel on your server, you can enable its support in Elgg. Set the
 * X-Sendfile-Type value to "X-Sendfile" (Apache) or "X-Accel-Redirect" (Nginx).
 *
 * @global string $CONFIG->{'X-Sendfile-Type'}
 */
//$CONFIG->{'X-Sendfile-Type'} = '';

/**
 * Configure X-Accel on nginx (see SendFile above)
 *
 * For Nginx, you'll likely also need to set this to a mapping like: "/path/to/dataroot/=/download/".
 *
 * @global string $CONFIG->{'X-Accel-Mapping'}
 */
//$CONFIG->{'X-Accel-Mapping'} = '';

/**
 * Cookie configuration
 *
 * Elgg uses 2 cookies: a PHP session cookie and an extended login cookie
 * (also called the remember me cookie). See the PHP manual for documentation on
 * each of these parameters. Possible options:
 *
 *  - Set the session name to share the session across applications.
 *  - Set the path because Elgg is not installed in the root of the web directory.
 *  - Set the secure option to true if you only serve the site over HTTPS.
 *  - Set the expire option on the remember me cookie to change its lifetime
 *
 * To use, uncomment the appropriate sections below and update for your site.
 *
 * @global array $CONFIG->cookies
 */
// get the default parameters from php.ini
//$CONFIG->cookies['session'] = session_get_cookie_params();
//$CONFIG->cookies['session']['name'] = "Elgg";
// optionally overwrite the defaults from php.ini below
//$CONFIG->cookies['session']['path'] = "/";
//$CONFIG->cookies['session']['domain'] = "";
//$CONFIG->cookies['session']['secure'] = false;
//$CONFIG->cookies['session']['httponly'] = false;

// extended session cookie
//$CONFIG->cookies['remember_me'] = session_get_cookie_params();
//$CONFIG->cookies['remember_me']['name'] = "elggperm";
//$CONFIG->cookies['remember_me']['expire'] = strtotime("+30 days");
// optionally overwrite the defaults from php.ini below
//$CONFIG->cookies['remember_me']['path'] = "/";
//$CONFIG->cookies['remember_me']['domain'] = "";
//$CONFIG->cookies['remember_me']['secure'] = false;
//$CONFIG->cookies['remember_me']['httponly'] = false;


/**
 * Emailer transport (Story S1.13 Step 7)
 *
 * Elgg 7 sends mail through Symfony Mailer with the core default DSN
 * sendmail://default (engine/classes/Elgg/Config.php), which spawns the
 * OS sendmail binary directly (/usr/sbin/sendmail -bs) and never calls
 * PHP mail() — bypassing the sendmail_path ini and the image's
 * msmtp-sendmail wrapper (docker/app/php/mail.ini) that carried the
 * S1.6–S1.12 mail path. Observed 2026-12-02: lost-password mail was
 * accepted by the container's sendmail-bin and never reached the SMTP
 * relay — silent non-delivery, no exception, no bounce, while the site
 * reported "email sent" and the direct mail() path (wrapper → msmtp →
 * relay) delivered.
 *
 * Override the DSN to route Symfony's sendmail transport through the
 * wrapper. The command must carry -t (Symfony validates -bs/-t; -t reads
 * recipients from the message headers, and Symfony appends -f<sender>
 * itself — the wrapper forwards both to msmtp, which uses -f as the
 * envelope-from). -t over -bs because the wrapper/msmtp path is proven
 * with -t (sendmail_path carried it since S1.6). The wrapper reads
 * MAIL_SMTP_* from the environment at send time: compose.yml development
 * defaults capture to MailHog; production Coolify settings relay through
 * smtp.stackmail.com. The %20 is the URL-encoded space the DSN parser
 * decodes before the command is spawned.
 */
$CONFIG->emailer_transport = 'sendmail://default?command=/usr/local/bin/msmtp-sendmail%20-t';

/**
 * Use non-standard headers for broken MTAs.
 *
 * The default header EOL for headers is \r\n.  This causes problems
 * on some broken MTAs.  Setting this to true will cause Elgg to use
 * \n, which will fix some problems sending email on broken MTAs.
 *
 * @global bool $CONFIG->broken_mta
 */
$CONFIG->broken_mta = false;

/**
 * Disable the database query cache
 *
 * Elgg stores each query and its results in a query cache.
 * On large sites or long-running scripts, this cache can grow to be
 * large.  To disable query caching, set this to true.
 *
 * @global bool $CONFIG->db_disable_query_cache
 */
$CONFIG->db_disable_query_cache = false;

/**
 * Automatically disable plugins that are unable to boot
 *
 * Elgg will disable unbootable plugins. If you set this to false plugins
 * will no longer be disabled if they are not bootable. This could cause requests
 * to your site to fail as required views, classes or cached data could be missing.
 *
 * Setting this to false could be useful during deployment of new code.
 *
 * @global bool $CONFIG->auto_disable_plugins
 */
$CONFIG->auto_disable_plugins = true;

/**
 * Minimum password length
 *
 * This value is used when validating a user's password during registration.
 *
 * @global int $CONFIG->min_password_length
 */
$CONFIG->min_password_length = 6;

/**
 * This is an optional script used to override Elgg's default handling of
 * uncaught exceptions.
 *
 * This should be an absolute file path to a php script that will be called
 * any time an uncaught exception is thrown.
 *
 * The script will have access to the following variables as part of the scope
 * global $CONFIG
 * $exception - the unhandled exception
 *
 * @warning - the database may not be available
 *
 * @global string $CONFIG->exception_include
 */
$CONFIG->exception_include = '';

/**
 * To enable profiling, uncomment the following lines, and replace __some_secret__ with a
 * secret key. When enabled, profiling data will show in the JS console.
 */
//if (isset($_REQUEST['__some_secret__'])) {
//
//	// send profiling data to the JS console?
//	$CONFIG->enable_profiling = true;
//
//	// profile all queries? A page with a ton of queries could eat up memory.
//	$CONFIG->profiling_sql = false;
//
//	// in the list, don't include times that don't contribute at least this much to the
//	// total time captured. .1% by default
//	$CONFIG->profiling_minimum_percentage = .1;
//}
