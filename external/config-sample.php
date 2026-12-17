<?php
 /* Edit this file and save it as config.php to your external server directory 
    External server configuration
*/

define('school',          'Musterschule Musterstadt');
define('SCHOOL_HOMEPAGE', 'https://www.example.com'); // used in CSP header for theme assets
// set this to TRUE if you want the students to authenticate themselves with their birthday:
define('require_birthday', TRUE);

define('WALLET_USE_APPLE', 1);  // set to 1 to offer the respective pass type
define('WALLET_USE_GOOGLE', 1);

// internal URLs to request
define('internal_server', '<your internal server URL>');

// Shared key for requests to the internal server; same value as PORTAL_KEY in the internal config.php
define('PORTAL_KEY', '<replace-with-random-key>');

// Link to the school's privacy notice for the digital ID (shown above the wallet buttons)
define('PRIVACY_URL', 'https://www.example.com/datenschutz-schuelerausweis/');

// HMAC secret for birthday verification (use a long random string, e.g. openssl rand -hex 32)
define('BDAY_HMAC_SECRET', '<replace-with-random-secret>');

// set to false on production. The log is written to the application folder: keep it out of the web root
// or make sure .htaccess blocks *.log
define('logging', false);

// no configuration needed below
define('verify_url',      internal_server.'/ID/internal/verify/');
define('register_url',    internal_server.'/ID/internal/register/');
define('lookup_url',      internal_server.'/ID/internal/lookup/');
define('apple_pass_url',  internal_server.'/ID/internal/apple/');

?>