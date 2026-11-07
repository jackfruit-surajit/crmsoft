<?php
define('BASEPATH', 1);
require 'application/config/app-config.php';
$mysqli = new mysqli(APP_DB_HOSTNAME, APP_DB_USERNAME, APP_DB_PASSWORD, APP_DB_NAME);
$res = $mysqli->query('SELECT * FROM tbluser_meta WHERE meta_key = "recent_searches"');
if ($res) {
    echo "Found " . $res->num_rows . " rows in tbluser_meta for recent_searches\n";
    while ($row = $res->fetch_assoc()) {
        echo "Staff ID: " . $row['staff_id'] . ", Value: " . $row['meta_value'] . "\n";
    }
}
