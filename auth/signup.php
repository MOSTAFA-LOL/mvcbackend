<?php

include '../connect.php';
$username = filterRequest("username");
$email = filterRequest("email");
$phone = filterRequest("phone");
$password= filterRequest("password");
$verfiycode = '0';
$statment = $con->prepare("SELECT * FROM users where users_email = ? OR users_phone = ?");
$statment->execute(array($email, $phone));
$conunt = $statment->rowCount();


if($conunt > 0){
    printFailure();
} else {
    $data = array( 
        "users_name" => $username,
        "users_email" => $email,
        "users_phone" => $phone,
        "users_pass" => sha1($password),
        "users_verfiycode" => $verfiycode
    );
    $count = insertData("users" , $data);
  
}