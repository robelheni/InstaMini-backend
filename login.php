<?php
require_once 'config.php';

if($_SERVER ['REQUEST_METHOD']  !=='POST'){
    sendResponse(false, 'only post requests are allowed');

}


$input = json_decode(file_get_contents('php://input'), true);


//check if the required fields are filled

if(!isset($input['username']) || !isset($input['password'])){
    sendResponse(false, 'username/email and password are required');
}


//extract datta

$usernameOrEmail = trim($input['username']);
$password = $input['password'];

//connect to the database

$conn = getDBConnection();

//check if input is email or username
$isEmail = filter_var($usernameOrEmail, FILTER_VALIDATE_EMAIL);

//search for user based on what they typed
if($isEmail){
    $stmt = $conn ->prepare("SELECT id,email,full_name,username, password FROM users WHERE  email =?");
}else {
    $stmt = $conn->prepare("SELECT id,email,full_name, username, password FROM users WHERE usename = ?");
}

$stmt-> bind_param("s", $usernameOrEmail);
$stmt -> execute();
$result = $stmt ->get_result();

//check if the user is found

if($result->num_rows ===0){
    $stmt ->close();
    $conn->close();
    sendResponse(false, 'Invalid credentials');
}

//get user dat as associativr array
//fetch_assoc() = (builtin)one of mysqli methods that lets you fetch one row at a time.
// -> used for access a property or a method
$user =$result->fetch_assoc();

// Close database connection (don't need it anymore)
$stmt->close();
$conn->close();

if(!password_verify($password, $user['password'])){
    sendResponse(false, "Invalid credentials");
}
// Success! Return user data (WITHOUT password!)
$userData = [
    'id' => $user['id'],
    'email' => $user['email'],
    'fullName' => $user['full_name'],
    'userName' => $user['username']
];

sendResponse(true, 'Login successful', $userData);
?>