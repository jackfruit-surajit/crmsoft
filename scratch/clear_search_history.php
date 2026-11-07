<?php
define('BASEPATH', 1);
require 'application/config/app-config.php';
$mysqli = new mysqli(APP_DB_HOSTNAME, APP_DB_USERNAME, APP_DB_PASSWORD, APP_DB_NAME);
$mysqli->query('DELETE FROM tbluser_meta WHERE meta_key = "recent_searches"');
echo "Deleted " . $mysqli->affected_rows . " rows from tbluser_meta\n";
