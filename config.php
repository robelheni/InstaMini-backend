<?php

//this will make php  to print the exact error
error_reporting(E_ALL);
ini_set('display_errors', 1);

//Allowing react native to talk to php
header("Access-Control-Allow-Origin: *"); //allows the the app to make requests to this PHP backend
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); //tells the server which HTTP methods are allowed, for login /signup usually used POST.
header("Access-Control-Allow-Headers: Content-Type"); //Allows your frontend to send JSON data (Content-Type: application/json)
header("Content-Type: application/json"); //tells the client (your app) that this backend will always send JSON responses

// this a preflight request, sending options rrequest to check am i allowed to POST this from frontend
if($_SERVER['REQUEST_METHOD']==='OPTIONS'){
    http_response_code(200);// this answers it okay, that what the 200 is for

    exit(); //stop execution so it doesnt run the test of the script
}

//Database configuration 

define('DB_HOST', 'localhost'); //seeting the database
define('DB_USER', 'root'); //sets the username , default username is root for xampp
define('DB_PASS', ''); //Dafualt XAMPP password is empty
define('DB_NAME', 'insta_mini');//name of the database you want to connect

//a function to connect the database

function getDBConnection(){
    //creating a local variable to store the connection object
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); //Create MySQL connection object

    if ($conn->connect_error){
        http_response_code(500); //servor error
        echo json_encode([
            'success' => false,
            'message' => 'Database connection failed:' . $conn->connect_error

        ]);
        exit(); //stop everything
    }

    return $conn;
}

// // Test
// $conn = getDBConnection();
// echo json_encode([
//     "success" => true,
//     "message" => "Database connected successfully!"
// ]);
// $conn->close();  // Always close connections when done!

//helper function
//Instead of manually writing echo json_encode(...) every time, you just call sendResponse(true, "User saved").
function sendResponse($success, $message, $data = null) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit();
}
//That’s the moment PHP actually tries to connect to MySQL and gives you a usable $conn object.
//this $conn and the one in the finction are two diffrnt variables.
$conn = getDBConnection();


//test to testt both function s

//sendResponse(true, "Config.php is complete!", ["database" => DB_NAME]);


?>