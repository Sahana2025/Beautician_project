<?php
// Database configuration
/*define('DB_HOST', 'localhost;port=3307');
define('DB_NAME', 'beautician_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
//Website config
//define("IMAGE_LINK","https://www.carisolgroup.com/cpxxx/images/");
define("IMAGE_LINK","/beautician/uploads/");
//define("IMAGE_FOLDER","/home/jntvmiriwroh/public_html/backup/image/");
define("IMAGE_FOLDER","uploads/");*/

// Database configuration
define('DB_HOST', 'localhost;port=3307');
define('DB_NAME', 'beautician_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Website config
define("IMAGE_LINK", "/Beautician/public/uploads/");  // Ensure this path is relative to your project URL
define("IMAGE_FOLDER", "public/uploads/"); // This is the local folder path on your file system

?>