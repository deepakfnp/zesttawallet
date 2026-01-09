<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE', 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code



// JWT Configuration
defined('JWT_SECRET') OR define('JWT_SECRET', getenv('JWT_SECRET') ?: 'db50271b6580861cc0d225e81c602af3');
defined('JWT_EXPIRY') OR define('JWT_EXPIRY', 900); // 15 minutes
defined('JWT_REFRESH_EXPIRY') OR define('JWT_REFRESH_EXPIRY', 604800); // 7 days

// Security Configuration
defined('PASSWORD_HASH_ALGO') OR define('PASSWORD_HASH_ALGO', 'argon2id');
defined('ARGON2_MEMORY_COST') OR define('ARGON2_MEMORY_COST', 65536);
defined('ARGON2_TIME_COST') OR define('ARGON2_TIME_COST', 4);
defined('ARGON2_PARALLELISM') OR define('ARGON2_PARALLELISM', 1);

// Rate Limiting
defined('LOGIN_MAX_ATTEMPTS') OR define('LOGIN_MAX_ATTEMPTS', 3);
defined('LOGIN_LOCK_DURATION') OR define('LOGIN_LOCK_DURATION', 300); // 5 minutes
defined('OTP_EXPIRY') OR define('OTP_EXPIRY', 600); // 10 minutes
defined('OTP_MAX_ATTEMPTS') OR define('OTP_MAX_ATTEMPTS', 3);

// Wallet Rules
defined('MIN_WALLET_ALLOCATION') OR define('MIN_WALLET_ALLOCATION', 100);
defined('MAX_WALLET_ALLOCATION') OR define('MAX_WALLET_ALLOCATION', 1000000);

// Roles
defined('ROLE_ZESTTA_ADMIN') OR define('ROLE_ZESTTA_ADMIN', 'zestta_admin');
defined('ROLE_COMPANY_ADMIN') OR define('ROLE_COMPANY_ADMIN', 'company_admin');
defined('ROLE_SUBADMIN') OR define('ROLE_SUBADMIN', 'subadmin');
defined('ROLE_EMPLOYEE') OR define('ROLE_EMPLOYEE', 'employee');

// User Status
defined('STATUS_ACTIVE') OR define('STATUS_ACTIVE', 'active');
defined('STATUS_INACTIVE') OR define('STATUS_INACTIVE', 'inactive');
defined('STATUS_PENDING') OR define('STATUS_PENDING', 'pending');

// Approval Types
defined('APPROVAL_EMPLOYEE_CREATION') OR define('APPROVAL_EMPLOYEE_CREATION', 'employee_creation');
defined('APPROVAL_WALLET_TRANSFER') OR define('APPROVAL_WALLET_TRANSFER', 'wallet_transfer');
defined('APPROVAL_STATUS_CHANGE') OR define('APPROVAL_STATUS_CHANGE', 'status_change');
defined('APPROVAL_SERVICE_ALLOCATION') OR define('APPROVAL_SERVICE_ALLOCATION', 'service_allocation');

// Notification Types
defined('NOTIF_WALLET_SPEND') OR define('NOTIF_WALLET_SPEND', 'wallet_spend');
defined('NOTIF_WALLET_TRANSFER') OR define('NOTIF_WALLET_TRANSFER', 'wallet_transfer');
defined('NOTIF_APPROVAL_REQUEST') OR define('NOTIF_APPROVAL_REQUEST', 'approval_request');
defined('NOTIF_STATUS_CHANGE') OR define('NOTIF_STATUS_CHANGE', 'status_change');
defined('NOTIF_SYSTEM') OR define('NOTIF_SYSTEM', 'system');

// Transaction Types
defined('TRANSACTION_ALLOCATION') OR define('TRANSACTION_ALLOCATION', 'allocation');
defined('TRANSACTION_TRANSFER') OR define('TRANSACTION_TRANSFER', 'transfer');
defined('TRANSACTION_SPEND') OR define('TRANSACTION_SPEND', 'spend');
defined('TRANSACTION_REVERSAL') OR define('TRANSACTION_REVERSAL', 'reversal');

// Pagination
defined('ITEMS_PER_PAGE') OR define('ITEMS_PER_PAGE', 20);

// Email Configuration
defined('SENDER_EMAIL') OR define('SENDER_EMAIL', getenv('SENDER_EMAIL') ?: 'noreply@zestta.com');
defined('SENDER_NAME') OR define('SENDER_NAME', 'Zestta Wallet System');
