<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

$conn = getDBConnection();

$data = [
    'database' => DB_NAME,
    'timestamp' => date('Y-m-d H:i:s')
];

$conn->close();// close the database connection because leaving conn open wastes server resources

sendResponse(true, 'Backend is working!', $data);

?>