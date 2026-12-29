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
 * Deployed template (Story S1.13 Step 7): restructured onto the elgg/elgg
 * 7.1.4 settings.example.php — the core's own template, re-adopted at every
 * core pin bump per docs/deployment/deploy_runbook.md (Settings template
 * maintenance). Every {{placeholder}} the installer would write is replaced
 * by the container environment variable of the same concern; the mapping is
 * recorded inline per section.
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
 * The full file path for Elgg data storage. E.g. "/path/to/elgg-data/"
 *
 * {{dataroot}} → WWW_DATA (the compose fs-dataroot volume mount target)
 *
 * @global string $CONFIG->dataroot
 */
$CONFIG->dataroot = getenv("WWW_DATA") . "/";

/**
 * The installation root URL of the site. E.g. "https://example.org/elgg/"
 *
 * If not provided, this is sniffed from the Symfony Request object
 *
 * Story S1.9 Step 8: behind the production TLS-terminating proxy the sniff
 * yields http:// — breaking the upgrade path's RewriteTest self-check and
 * every generated absolute URL — so the URL is pinned per environment
 * instead: {{wwwroot}} → ELGG_WWWROOT (https:// in production via Coolify
 * environment settings). Unset or empty keeps the request-sniffing fallback
 * (direct, unproxied local development).
 *
 * @global string $CONFIG->wwwroot
 */
$elggWwwroot = getenv("ELGG_WWWROOT");
if ($elggWwwroot !== false && $elggWwwroot !== '') {
	$CONFIG->wwwroot = rtrim($elggWwwroot, '/') . '/';
}

/**
 * The database username
 *
 * {{dbuser}} → MYSQL_USER
 *
 * @global string $CONFIG->dbuser
 */
$CONFIG->dbuser = getenv("MYSQL_USER");

/**
 * The database password
 *
 * {{dbpassword}} → MYSQL_PASSWORD
 *
 * @global string $CONFIG->dbpass
 */
$CONFIG->dbpass = getenv("MYSQL_PASSWORD");

/**
 * The database name
 *
 * {{dbname}} → MYSQL_DATABASE
 *
 * @global string $CONFIG->dbname
 */
$CONFIG->dbname = getenv("MYSQL_DATABASE");

/**
 * The database host.
 *
 * For most installations, this is 'localhost'
 *
 * {{dbhost}} → MYSQL_HOST
 *
 * @global string $CONFIG->dbhost
 */
$CONFIG->dbhost = getenv("MYSQL_HOST");

/**
 * The database port.
 *
 * For most installations, this is 3306
 *
 * The compose stack reaches dbm over the internal Docker network on
 * MariaDB's default port; no port variable is injected.
 *
 * @global string $CONFIG->dbport
 */
$CONFIG->dbport = '3306';

/**
 * The database prefix
 *
 * This prefix will be appended to all Elgg tables.  If you're sharing
 * a database with other applications, use a database prefix to namespace tables
 * in order to avoid table name collisions.
 *
 * {{dbprefix}} → ELGG_DB_PREFIX
 *
 * @global string $CONFIG->dbprefix
 */
$CONFIG->dbprefix = getenv("ELGG_DB_PREFIX");

/**
 * The database encoding.
 *
 * If installing a fresh instance of Elgg 3.x or later, this MUST be set to "utf8mb4".
 * If you've upgraded an earlier Elgg version, do not set this until you have
 * manually converted your Elgg tables to utf8mb4.
 *
 * @global string $CONFIG->dbencoding
 */
$CONFIG->dbencoding = 'utf8mb4';

/**
 * Multiple database connections
 *
 * Elgg supports master/slave database configurations. The master should be set as
 * the 'write' connection and the slave(s) as the 'read' connection(s).
 *
 * To use, uncomment the below configuration and update for your site.
 */
//$CONFIG->db['split'] = true;

//$CONFIG->db['write']['dbuser'] = "";
//$CONFIG->db['write']['dbpass'] = "";
//$CONFIG->db['write']['dbname'] = "";
//$CONFIG->db['write']['dbhost'] = "";
//$CONFIG->db['write']['dbport'] = "";

//$CONFIG->db['read'][0]['dbuser'] = "";
//$CONFIG->db['read'][0]['dbpass'] = "";
//$CONFIG->db['read'][0]['dbname'] = "";
//$CONFIG->db['read'][0]['dbhost'] = "";
//$CONFIG->db['read'][0]['dbport'] = "";
//$CONFIG->db['read'][1]['dbuser'] = "";
//$CONFIG->db['read'][1]['dbpass'] = "";
//$CONFIG->db['read'][1]['dbname'] = "";
//$CONFIG->db['read'][1]['dbhost'] = "";
//$CONFIG->db['read'][1]['dbport'] = "";

/**
 * Better caching performance
 *
 * Configuring simplecache in the settings.php file improves caching performance.
 * It allows Elgg to skip connecting to the database when serving cached JavaScript
 * and CSS files. If you uncomment and configure these settings, you will not be able
 * to change them from the Elgg advanced settings page.
 */
//$CONFIG->simplecache_enabled = true;

/**
 * Configure the boot cache TTL
 *
 * Elgg can store most non-user-specific boot up data in a cache. If you want to
 * configure how long Elgg takes before invalidating this cache, uncomment the next line
 * and set it to a number of seconds. If not set Elgg will default to 3600 seconds.
 */
//$CONFIG->boot_cache_ttl = 3600;

/**
 * Set cache directory
 *
 * By default, Elgg uses the data directory to store cache files, but this may
 * be undesirable for sites with the data directory on a distributed file system
 * (e.g. multiple servers with load balancing). You can specify a separate location
 * for the cache files here.
 *
 * Pinned to its own compose volume ({{cacheroot}} → WWW_CACHE) so caches
 * never share the dataroot volume.
 */
$CONFIG->cacheroot = getenv("WWW_CACHE") . "/";

/**
 * Set local cache directory
 *
 * By default, Elgg uses the cache directory to store cache files, but this may
 * be undesirable for sites with a cache location on a network share used by multiple webservers.
 * You can specify a separate location for the local cache files here.
 */
//$CONFIG->localcacheroot = "";

/**
 * Set views simplecache directory
 *
 * Elgg uses the asset directory to store cached asset files.
 * By default, assets are stored in the cache root and site owners are
 * advised to symlink project root /cache to asset root.
 * Using this config value, you can change the default behavior
 */
//$CONFIG->assetroot = "";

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
 * @see https://www.php.net/manual/en/function.session-get-cookie-params.php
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
//$CONFIG->cookies['session']['samesite'] = ''; // 'Strict' or 'Lax'

// extended session cookie
//$CONFIG->cookies['remember_me'] = session_get_cookie_params();
//$CONFIG->cookies['remember_me']['name'] = "elggperm";
//$CONFIG->cookies['remember_me']['expire'] = strtotime("+30 days");
// optionally overwrite the defaults from php.ini below
//$CONFIG->cookies['remember_me']['path'] = "/";
//$CONFIG->cookies['remember_me']['domain'] = "";
//$CONFIG->cookies['remember_me']['secure'] = false;
//$CONFIG->cookies['remember_me']['httponly'] = false;
//$CONFIG->cookies['remember_me']['samesite'] = ''; // 'Strict' or 'Lax'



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
 * Control if Elgg should always validate classes previously stored in the ClassMap.
 * You can disable this for performance reasons (less disk checks) but you need to make sure the class map will never get stale data.
 *
 * @global bool $CONFIG->class_loader_verify_file_existence
 */
//$CONFIG->class_loader_verify_file_existence = false;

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

/**
 * Maximum php execution time for actions (in seconds)
 *
 * This setting can be used to set a custom default php execution time only for all registered Elgg actions.
 * Note that if some actions set their own execution time limit, this setting will no affect those actions.
 *
 * @global int $CONFIG->action_time_limit
 */
$CONFIG->action_time_limit = 120;

/**
 * Allow access to PHPInfo
 *
 * This setting can be used to allow site administrators access to the PHPInfo page.
 * By default this is not allowed.
 *
 * @global bool $CONFIG->allow_phpinfo
 */
$CONFIG->allow_phpinfo = false;

/**
 * Configure image settings
 *
 * The 'image_processor' setting can be used to select a different image processor. By default, the GD library is used.
 * Currently only 'imagick' is supported as a different configuration.
 * For Imagick the 'imagick' extension is required.
 *
 * @global string $CONFIG->image_processor
 *
 * In order to help prevent OOM issues with image resizing limitations can be set on the source images
 *
 * @global int $CONFIG->image_resize_max_height     Max height of the source image (default: 10000 (px))
 * @global int $CONFIG->image_resize_max_resolution Max resolution of the source image (default: 16777216 (16MP))
 * @global int $CONFIG->image_resize_max_width      Max width of the source image (default: 10000 (px))
 */
//$CONFIG->image_processor = 'imagick';
//$CONFIG->image_resize_max_height = 10000;
//$CONFIG->image_resize_max_resolution = 16777216; // 16MP
//$CONFIG->image_resize_max_width = 10000;

/**
 * Control if webp images are allowed to be served for icons (if supported by server and browser).
 * Default enabled
 *
 * @global bool $CONFIG->webp_enabled
 */
//$CONFIG->webp_enabled = false;

/**
 * Email subject length limit
 *
 * The length limit for email subjects, defaults to 998 as described in http://www.faqs.org/rfcs/rfc2822.html
 *
 * @global int $CONFIG->emailer_transport
 */
//$CONFIG->email_subject_limit = 998;

/**
 * Configure emailer transport
 *
 * This setting can be used to select a different emailer transport. By default, the Symfony Sendmail Transport is used.
 * This setting is a DSN protocol string which sets the configuration options for the different mail transports
 *
 * @see https://symfony.com/doc/current/mailer.html#using-built-in-transports
 *
 * An example to use SMTP would be 'smtp://user:password@smtp.host.domain:port'
 *
 * Story S1.13 Step 7: the core default (sendmail://default) spawns the OS sendmail
 * binary directly and never calls PHP mail(), bypassing the sendmail_path ini and the
 * image's msmtp-sendmail wrapper — observed 2026-12-02 as silent non-delivery
 * (sendmail-bin accepted, no local MTA, no exception, no bounce). The SMTP DSN below
 * talks to the relay directly: symfony's SMTP transport performs the STARTTLS upgrade
 * itself when the relay advertises it (EsmtpTransport's autoTls path) — the
 * submission-port behaviour the wrapper's --tls=on provided — and the credentials
 * are percent-encoded so DSN reserved characters survive Dsn.php's rawurldecode.
 * Auth stays conditional on MAIL_SMTP_AUTH=on (the wrapper's own contract): the
 * development MailHog capture endpoint takes no credentials. getenv() never
 * interpolates inside a quoted DSN string, so the value is assembled with sprintf().
 *
 * @global string $CONFIG->emailer_transport
 */
$elggMailHost = getenv("MAIL_SMTP_HOST");
$elggMailPort = getenv("MAIL_SMTP_PORT");
if ($elggMailHost !== false && $elggMailHost !== '' && $elggMailPort !== false && $elggMailPort !== '') {
	$elggMailUser = getenv("MAIL_SMTP_USER");
	$elggMailPassword = getenv("MAIL_SMTP_PASSWORD");
	if (getenv("MAIL_SMTP_AUTH") === "on" && $elggMailUser !== false && $elggMailUser !== '' && $elggMailPassword !== false && $elggMailPassword !== '') {
		$CONFIG->emailer_transport = sprintf(
			'smtp://%s:%s@%s:%s',
			rawurlencode($elggMailUser),
			rawurlencode($elggMailPassword),
			$elggMailHost,
			$elggMailPort
		);
	} else {
		$CONFIG->emailer_transport = sprintf('smtp://%s:%s', $elggMailHost, $elggMailPort);
	}
}

/**
 * Configure notification queue delay
 *
 * This setting can be used to delay the processing of queued notifications. This can help when users create content and
 * quickly remove the content. A notification could be send out to subscribers about content which will be removed quickly
 *
 * The setting needs to be the number of seconds to delay the notification queue processing (eg. 3 minutes => 180 seconds)
 * Default: 0 (no delay)
 */
//$CONFIG->notifications_queue_delay = 180;

/**
 * Proxy configuration
 *
 * These settings can be used whenever there is the need to (optionally) configure a proxy
 */
$CONFIG->proxy = [
// 	'host' => '127.0.0.1',
// 	'port' => 25,
// 	'verify_ssl' => false,
// 	'username' => 'user',
// 	'password' => 'pass',
];

/**
 * Logging level
 *
 * By default, the logging level at boot-time is calculated from PHP's error_reporting(), and during boot
 * it is changed to the value specified on the Advanced Settings page. INFO-level events like DB queries
 * will not be logged during the initial boot.
 *
 * However, if the level is set here, it will be used during the entire request. It can be set to one of
 * the constants from \Psr\Log\LogLevel. E.g., use 'info' to log all DB queries during boot up.
 *
 * Story S1.8 Step 1 (level set updated at the S1.13 Elgg 7.1.4 hop): the value is read
 * from the environment, never hard-coded. Valid values are the PSR-3 log levels the
 * 7.x logger accepts — the core's own MigrateDebugConfig supported_levels: debug, info,
 * notice, warning, error, critical, alert, emergency. The 2.3-era uppercase names
 * (OFF, INFO, ...) are rejected by Elgg 7's Elgg\Logger::assertLevel() — a
 * boot-fataling InvalidArgumentException on every request (deprecated in 6.1, removed
 * in 7.x). warning (the committed template default) logs errors and deprecation
 * notices — the early-warning signal for the next major-version upgrade — without
 * notice-level chatter. When the variable is unset or invalid, $CONFIG->debug stays
 * unset and the core logger derives its level from error_reporting() (with the E_ALL
 * baseline set below: notice).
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
 * Language to locale mapping
 *
 * Some features support mapping a language to a locale setting (for example date presentations). In this setting
 * the mapping between language (key) and locale setting (values) can be configured.
 *
 * For example if you wish to present English dates in USA format make the mapping 'en' => ['en_US'], or if you
 * wish to use UK format 'en' => ['en_UK'].
 *
 * It's possible to configure the locale mapping for multiple languages, for example:
 * [
 * 	'en' => ['en_US', 'en_UK'],
 * 	'nl' => ['nl_NL'],
 * ]
 *
 * It's also possible to add new languages to the supported languages
 * [
 * 	'my_language' => [], // no locale mapping
 * 	'my_language2' => ['en_US'], // using USA locale mapping
 * ]
 *
 * @see https://secure.php.net/manual/en/function.setlocale.php
 */
//$CONFIG->language_to_locale_mapping = [];

/**
 * Control if site language to be detected by browser language.
 */
//$CONFIG->language_detect_from_browser = true;

/**
 * When your webserver is behind a loadbalancer or reverse proxy server some client information (IP, protocol, etc) is
 * stored in different headers. For Elgg to be able to access these headers you need to configure the IP addresses of
 * the loadbalancer/reverse proxy.
 *
 * @see https://symfony.com/doc/3.3/deployment/proxies.html
 */
//$CONFIG->http_request_trusted_proxy_ips = [
//	'ip-address-1',
//	'ip-address-2',
//];

/**
 * When your webserver is behind a loadbalancer or reverse proxy server some client information (IP, protocol, etc) is
 * stored in different headers. For Elgg to be able to access these headers you need to configure the headers it's allowed to read.
 * This is a bitwise flag of the allowed headers, if nothing is configured all commonly used headers are allowed.
 *
 * @see https://symfony.com/doc/3.3/deployment/proxies.html
 */
//$CONFIG->http_request_trusted_proxy_headers = '';

/**
 * PayPal API environment (sandbox vs production)
 *
 * Read from the container environment so development keeps using the PayPal
 * sandbox even when a live database (carrying the production plugin setting)
 * is imported, and the VPS/production deployment switches to production
 * without editing the database. Valid values: sandbox, production. When unset
 * or invalid, the plugin setting on hypepayments ('environment') is used.
 *
 * @global string $CONFIG->paypal_environment
 */
$elggPaypalEnvironment = getenv("PAYPAL_ENVIRONMENT");
if ($elggPaypalEnvironment === "sandbox" || $elggPaypalEnvironment === "production") {
	$CONFIG->paypal_environment = $elggPaypalEnvironment;
}
