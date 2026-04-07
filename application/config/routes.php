<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| ---------------------------------------------------------------
| KOTAXI DELIVERY SERVICE - Routes
| ---------------------------------------------------------------
*/

$route['default_controller'] = 'AuthController';
$route['404_override']       = '';
$route['translate_uri_dashes'] = FALSE;

// ── Auth ──────────────────────────────────────────────────────
$route['login']               = 'AuthController/login';
$route['login/post']          = 'AuthController/login_post';
$route['logout']              = 'AuthController/logout';

// ── Admin ─────────────────────────────────────────────────────
$route['admin']                       = 'AdminController/dashboard';
$route['admin/dashboard']             = 'AdminController/dashboard';
$route['admin/packages']              = 'AdminController/packages';
$route['admin/packages/add']          = 'AdminController/add_package';
$route['admin/packages/add/post']     = 'AdminController/add_package_post';
$route['admin/packages/assign/(:num)']= 'AdminController/assign_driver/$1';
$route['admin/packages/assign/(:num)/post'] = 'AdminController/assign_driver_post/$1';
$route['admin/packages/view/(:num)']  = 'AdminController/view_package/$1';
$route['admin/packages/status/(:num)']= 'AdminController/update_status/$1';
$route['admin/branches']              = 'AdminController/branches';
$route['admin/branches/add']          = 'AdminController/add_branch';
$route['admin/branches/add/post']     = 'AdminController/add_branch_post';
$route['admin/users']                 = 'AdminController/users';
$route['admin/users/add']             = 'AdminController/add_user';
$route['admin/users/add/post']        = 'AdminController/add_user_post';
$route['admin/reports']               = 'AdminController/reports';
$route['admin/sms-logs']              = 'AdminController/sms_logs';

// ── Package ───────────────────────────────────────────────────
$route['package/add']              = 'PackageController/add';
$route['package/add/post']         = 'PackageController/add_post';
$route['package/list']             = 'PackageController/index';
$route['package/view/(:num)']      = 'PackageController/view/$1';
$route['package/status/(:num)/post'] = 'PackageController/update_status_post/$1';

// ── Driver ────────────────────────────────────────────────────
$route['driver']                     = 'DriverController/dashboard';
$route['driver/dashboard']           = 'DriverController/dashboard';
$route['driver/package/(:num)']      = 'DriverController/view_package/$1';
$route['driver/update-status/(:num)/post'] = 'DriverController/update_status_post/$1';
$route['driver/handover/(:num)']     = 'DriverController/handover/$1';
$route['driver/handover/(:num)/post']= 'DriverController/handover_post/$1';

// ── Tracking (public) ─────────────────────────────────────────
$route['track']                   = 'TrackingController/index';
$route['track/(:any)']            = 'TrackingController/track/$1';

// ── REST API ──────────────────────────────────────────────────
$route['api/v1/track/(:any)']         = 'ApiController/track/$1';
$route['api/v1/packages']             = 'ApiController/packages';
$route['api/v1/packages/(:num)']      = 'ApiController/package/$1';
$route['api/v1/packages/(:num)/status/post'] = 'ApiController/update_status/$1';
$route['api/v1/driver/packages']      = 'ApiController/driver_packages';
$route['api/v1/driver/handover/post'] = 'ApiController/driver_handover';
$route['api/v1/auth/login/post']      = 'ApiController/login';
