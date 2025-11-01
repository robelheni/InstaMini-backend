<?php
require_once 'config.php';

//how was this page accessed, only by POST
if ($_SERVER['REQUEST_METHOD'] !='POST'){
    sendResponse(false, 'only POST requests are allowed');

}

//it reads rawJSON dat from the frontend, turns it into a PHP array, and stors it in $input
$input = json_decode(file_get_contents('php://input'),true);

//send back what was recieved to the front end in jason format to let the front end know we recieved the data
// echo jason_encode([
//     'recieved' =>$input
// ])

//$input is the box holdng all data from the frontend
//this if statemnt checks if all the important things are inside that box
if(!isset($input['email']) || !isset($input['userName'])||
!isset($input['fullName'])|| !isset($input['password'])){
    sendResponse(false, 'all fields are required');
}

//extract and clean the data
$email = trim($input['email']);
$fullName = trim($input['fullName']);
$userName = trim($input['userName']);
$password = $input['password'];

//validae email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
    sendResponse(false, 'Invalid email format');
}

// Validate username format
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $userName)) {
    sendResponse(false, 'Username must be 3-50 characters (letters, numbers, underscore only)');
}

//validate password

if(strlen($password) <6) {
    sendResponse(false, 'Pasword must be at least 6 characters');
}

//connect to database

$conn = getDBConnection();

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    sendResponse(false, 'Email already registered');
}

$stmt->close();

// Check if username already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $userName);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    $conn->close();
    sendResponse(false, 'Username already taken');
}
$stmt->close();

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


// Insert new user into database
//ssss means all of them are strings
$stmt = $conn->prepare("INSERT INTO users (email, full_name, username, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $email, $fullName, $userName, $hashedPassword);
//$stmt->execute();

// Try to execute the insert
if ($stmt->execute()) {
    // Success! Get the new user's ID
    $userId = $conn->insert_id;
    
    // Prepare user data to send back (WITHOUT password!)
    $userData = [
        'id' => $userId,
        'email' => $email,
        'fullName' => $fullName,
        'userName' => $userName
    ];
    
    // Clean up
    $stmt->close();
    $conn->close();
    
    // Send success response
    sendResponse(true, 'Account created successfully', $userData);
} else {
    // Something went wrong
    $stmt->close();
    $conn->close();
    sendResponse(false, 'Failed to create account: ' . $conn->error);
}


?>