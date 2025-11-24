<?

// HTTPS
if( !defined('SITE_SERVER_PROTOCOL') ) {
	define('SITE_SERVER_PROTOCOL', (CMain::IsHTTPS()) ? 'https://' : 'http://');
}

// HIGHLOAD BLOCKS
if( !defined('HBLOCK_PAYMENT_FORMS') ) {
	define('HBLOCK_PAYMENT_FORMS', 7);
}

define('AMOCRM_SUBDOMAIN', 'educent');
define('AMOCRM_CLIENT_SECRET', 'BLuHJYuDsHj4IAZKmtEGFCNd6PDrM0TRLVzZtZY0TUaKLcjezlCUH9fr6Q1QmkM9');
define('AMOCRM_CLIENT_ID', '8e50bf39-7f54-47f1-85da-d52dbac288e0');