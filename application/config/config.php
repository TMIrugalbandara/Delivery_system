<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| KOTAXI DELIVERY SERVICE — CodeIgniter 3 Main Config
|--------------------------------------------------------------------------
*/

// ── Base URL ──────────────────────────────────────────────────
// Set this to your server URL, e.g. 'http://localhost/kotaxi/'
$config['base_url'] = 'http://localhost/delivery_system/index.php/';

// ── Index Page ────────────────────────────────────────────────
// Set to '' when using .htaccess rewrite
$config['index_page'] = '';

// ── URI Protocol ─────────────────────────────────────────────
$config['uri_protocol'] = 'REQUEST_URI';

// ── URL Suffix ────────────────────────────────────────────────
$config['url_suffix'] = '';

// ── Default Language ─────────────────────────────────────────
$config['language'] = 'english';

// ── Default Charset ───────────────────────────────────────────
$config['charset'] = 'UTF-8';

// ── Enable/Disable System Hooks ───────────────────────────────
$config['enable_hooks'] = FALSE;

// ── Subclass Prefix ───────────────────────────────────────────
$config['subclass_prefix'] = 'MY_';

// ── Composer Auto-loading ─────────────────────────────────────
$config['composer_autoload'] = FALSE;

// ── Allowed URL Characters ────────────────────────────────────
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';

// ── Enable Query Strings ──────────────────────────────────────
$config['allow_get_array']      = TRUE;
$config['enable_query_strings'] = FALSE;
$config['controller_trigger']   = 'c';
$config['function_trigger']     = 'm';
$config['directory_trigger']    = 'd';

// ── Error Logging ─────────────────────────────────────────────
$config['log_threshold']    = 1; // 0=none, 1=errors, 2=debug, 3=info, 4=all
$config['log_path']         = APPPATH . 'logs/';
$config['log_file_extension'] = '';
$config['log_file_permissions'] = 0644;
$config['log_date_format']  = 'Y-m-d H:i:s';

// ── Error Views ───────────────────────────────────────────────
$config['error_views_path'] = APPPATH . 'views/errors/native/';

// ── Cache ─────────────────────────────────────────────────────
$config['cache_path']       = APPPATH . 'cache/';
$config['cache_query_string'] = FALSE;

// ── Encryption Key (CHANGE THIS IN PRODUCTION!) ───────────────
$config['encryption_key']   = 'KOTAXI_CHANGE_THIS_SECRET_KEY_2025!';

// ── Session ───────────────────────────────────────────────────
$config['sess_driver']          = 'files';
$config['sess_cookie_name']     = 'kotaxi_session';
$config['sess_expiration']      = 7200;
$config['sess_save_path']       = APPPATH . 'cache/sessions/';
$config['sess_match_ip']        = FALSE;
$config['sess_time_to_update']  = 300;
$config['sess_regenerate_destroy'] = FALSE;

// ── Cookie Settings ───────────────────────────────────────────
$config['cookie_prefix']    = 'kotaxi_';
$config['cookie_domain']    = '';
$config['cookie_path']      = '/';
$config['cookie_secure']    = FALSE;
$config['cookie_httponly']  = FALSE;

// ── Standardize Newlines ──────────────────────────────────────
$config['standardize_newlines'] = FALSE;

// ── Global XSS Filtering ─────────────────────────────────────
$config['global_xss_filtering'] = FALSE;

// ── CSRF Protection ───────────────────────────────────────────
$config['csrf_protection']   = TRUE;
$config['csrf_token_name']   = 'csrf_kotaxi';
$config['csrf_cookie_name']  = 'csrf_kotaxi';
$config['csrf_expire']       = 7200;
$config['csrf_regenerate']   = TRUE;
$config['csrf_exclude_uris'] = array('api/v1/(.*)'); // Exclude API from CSRF

// ── Output Compression ────────────────────────────────────────
$config['compress_output']   = FALSE;

// ── Reverse Proxy ─────────────────────────────────────────────
$config['proxy_ips']         = '';

// ── Mime Types ────────────────────────────────────────────────
$config['mimes_path']        = APPPATH . 'config/';

// ── Rewrite Short Tags ────────────────────────────────────────
$config['rewrite_short_tags'] = FALSE;
