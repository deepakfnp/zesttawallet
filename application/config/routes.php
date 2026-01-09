<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// Default route
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ============================================
// AUTH ROUTES
// ============================================

// Login and authentication
$route['auth/login']['post'] = 'auth/login';
$route['auth/verifyOTP']['post'] = 'auth/verifyOTP';
$route['auth/refresh']['post'] = 'auth/refresh';
$route['auth/logout']['get'] = 'auth/logout';
$route['auth']['get'] = 'auth/index';
$route['^auth'] = 'auth';

// ============================================
// MIGRATION ROUTES (Development Only)
// ============================================

$route['migrate/latest']['get'] = 'migrate/latest';
$route['migrate/rollback/(:num)']['get'] = 'migrate/rollback_step/$1';
$route['migrate/rollback']['get'] = 'migrate/rollback';
$route['^migrate'] = 'migrate';

// ============================================
// DASHBOARD ROUTES (All Roles)
// ============================================

$route['dashboard']['get'] = 'dashboard/index';
$route['dashboard_admin']['get'] = 'dashboard_admin/index';
$route['dashboard_company']['get'] = 'dashboard_company/index';
$route['dashboard_subadmin']['get'] = 'dashboard_subadmin/index';
$route['dashboard_employee']['get'] = 'dashboard_employee/index';

// ============================================
// USER MANAGEMENT ROUTES
// ============================================

$route['users']['get'] = 'users/index';
$route['users/create']['get'] = 'users/create';
$route['users/store']['post'] = 'users/store';
$route['users/view/(:any)']['get'] = 'users/view/$1';
$route['users/edit/(:any)']['get'] = 'users/edit/$1';
$route['users/update/(:any)']['post'] = 'users/update/$1';
$route['users/toggleStatus/(:any)']['post'] = 'users/toggleStatus/$1';
$route['users/toggleFreeze/(:any)']['post'] = 'users/toggleFreeze/$1';
$route['users/delete/(:any)']['post'] = 'users/delete/$1';


$route['activate/confirm']['post'] = 'activate/confirm';
$route['activate/(:any)/(:any)']['get'] = 'activate/index/$1/$2';

// ============================================
// COMPANY ROUTES
// ============================================
$route['companies']['get'] = 'companies/index';
$route['companies/create']['get'] = 'companies/create';
$route['companies/store']['post'] = 'companies/store';
$route['companies/view/(:any)']['get'] = 'companies/view/$1';
$route['companies/edit/(:any)']['get'] = 'companies/edit/$1';
$route['companies/update/(:any)']['post'] = 'companies/update/$1';


// ============================================
// WALLET ROUTES
// ============================================

// Wallet balance view
$route['wallet/balance']['get'] = 'wallet/balance';
$route['wallet/balance/(:any)']['get'] = 'wallet/balance/$1';

// Wallet transactions
$route['wallet/transactions']['get'] = 'wallet/transactions';
$route['wallet/transactions/(:any)']['get'] = 'wallet/transactions/$1';

// Allocate balance
$route['wallet/allocate']['get'] = 'wallet/allocate';
$route['wallet/allocate']['post'] = 'wallet/allocate_balance';

// Bulk allocate by tier
$route['wallet/allocate-tier']['get'] = 'wallet/allocate_tier';
$route['wallet/allocate-tier']['post'] = 'wallet/allocate_tier_balance';

// Transfer wallet
$route['wallet/transfer']['get'] = 'wallet/transfer';
$route['wallet/transfer']['post'] = 'wallet/transfer_balance';

// Freeze/Unfreeze wallet
$route['wallet/freeze/(:any)']['post'] = 'wallet/freeze/$1';
$route['wallet/unfreeze/(:any)']['post'] = 'wallet/unfreeze/$1';

// Get wallet summary (API)
$route['wallet/summary/(:any)']['get'] = 'wallet/summary/$1';

// ============================================
// APPROVAL ROUTES
// ============================================

// List pending approvals
$route['approvals']['get'] = 'approvals/index';
$route['approvals/pending']['get'] = 'approvals/pending';
$route['approvals/history']['get'] = 'approvals/history';

// View approval detail
$route['approvals/view/(:any)']['get'] = 'approvals/view/$1';

// Approve/Reject
$route['approvals/approve/(:any)']['post'] = 'approvals/approve/$1';
$route['approvals/reject/(:any)']['post'] = 'approvals/reject/$1';

// ============================================
// NOTIFICATION ROUTES
// ============================================

$route['notifications']['get'] = 'notifications/index';
$route['notifications/mark-read/(:any)']['post'] = 'notifications/mark_read/$1';
$route['notifications/mark-all-read']['post'] = 'notifications/mark_all_read';
$route['notifications/delete/(:any)']['delete'] = 'notifications/delete/$1';

// ============================================
// SERVICE ROUTES
// ============================================

$route['services']['get'] = 'services/index';
$route['services/(:any)']['get'] = 'services/view/$1';
$route['services/create']['get'] = 'services/create';
$route['services/create']['post'] = 'services/store';

// Allocate services
$route['services/allocate']['post'] = 'services/allocate';

// ============================================
// API ROUTES (v1)
// ============================================

// Auth API
$route['api/v1/auth/login']['post'] = 'api/auth_api/login';
$route['api/v1/auth/verify-otp']['post'] = 'api/auth_api/verify_otp';
$route['api/v1/auth/refresh']['post'] = 'api/auth_api/refresh';

// Wallet API
$route['api/v1/wallet/balance/(:any)']['get'] = 'api/wallet_api/get_balance/$1';
$route['api/v1/wallet/transactions/(:any)']['get'] = 'api/wallet_api/get_transactions/$1';
$route['api/v1/wallet/allocate']['post'] = 'api/wallet_api/allocate';
$route['api/v1/wallet/transfer']['post'] = 'api/wallet_api/transfer';
$route['api/v1/wallet/spend']['post'] = 'api/wallet_api/spend';

// Users API
$route['api/v1/users/(:any)']['get'] = 'api/users_api/get/$1';
$route['api/v1/users']['get'] = 'api/users_api/list';
$route['api/v1/users']['post'] = 'api/users_api/create';
$route['api/v1/users/(:any)']['put'] = 'api/users_api/update/$1';

// Approvals API
$route['api/v1/approvals/pending']['get'] = 'api/approvals_api/pending';
$route['api/v1/approvals/(:any)']['get'] = 'api/approvals_api/get/$1';
$route['api/v1/approvals/(:any)/approve']['post'] = 'api/approvals_api/approve/$1';
$route['api/v1/approvals/(:any)/reject']['post'] = 'api/approvals_api/reject/$1';

// ============================================
// CATCH-ALL (must be last)
// ============================================

// If no route matches, show 404
$route['.*'] = 'pages/not_found';