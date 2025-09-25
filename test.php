<?php 

include './connect.php';
$table = "users";
// $name = filterRequest("namerequest");
$data = array( 
"users_name" => "hahahah",
"users_email" => "hahahah@gmail.com",
"users_phone" => "12121222212",
"users_verfiycode" => "1111111111111"



);
$count = insertData($table , $data);
$to= 'lol@gmail.com';
$subject= 'test email';
$body= 'this is test email';
$headers= 'From: lmaooo@hmail.com' . "\r\n" .
'Reply-To:llllllllllll@gmail.com' . "\r\n" ;
mail($to, $subject, $body, $headers);
