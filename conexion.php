<?php

define ('DB_HOST' , 'sql203.infinityfree.com');
define  ('DB_USER' , 'if0_42150712');
define ('DB_PASS', '4APklF9Vf4');
define('DB_NAME' , 'if0_42150712_farmacia_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>

