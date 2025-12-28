<?php 
$message = "Hello World";
$hash = password_hash($message,PASSWORD_DEFAULT);
$hash = password_hash($message,PASSWORD_ARGON2I);
$hash = password_hash($message,PASSWORD_ARGON2ID);
echo $hash;

// if(password_verify($message,$calculatedHash2)){
//     echo "Correct";
// }else{
//     echo "Incorrect";
// }