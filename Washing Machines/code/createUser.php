<?php

include 'db_connect.php';

$username = isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '';
$email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
$password = isset($_POST['password']) ? htmlspecialchars($_POST['password']) : '';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$emailExists = false;
$usernameExists = false;

$sql = "SELECT username FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result_username = $stmt->get_result();

if($result_username->$num_rows > 0){
    $usernameExists = true;
}

$sql = "SELECT email FROM users WHERE email=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result_email = $stmt->get_result();

if($result_email->$num_rows > 0){
    $emailExists = true;
}

if($usernameExists = false && $emailExists = false){
    $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss",$username,$email,$hashed_password);

    if($stmt->execute()){
        echo "User registered successfully!<br>";
        echo "Username : {$username}<br>";
        echo "Email : {$email}<br>";
    }else{
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    if($usernameExists == true){
        echo "The username already exists<br>";
    }
    if($emailExists == true){
        echo "The email address has already been used<br>";
    }
}
$conn->close();

?>