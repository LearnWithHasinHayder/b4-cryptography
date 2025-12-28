<?php 
$message = "Hello World";
$calculatedHash = '$2y$12$m4cBmjewosVU5O8gUnNLIOJA9O0pAz1qkFD4avcpTFW4gKNPmXpHG';
$calculatedHash2 = '$2y$12$9MtXoI9kQ78Dik4Ut/5pMu/glNhSG0GWe9SVkLlR4/5fsoKdXY47G';
// $hash = password_hash($message,PASSWORD_BCRYPT);
// echo $hash;

if(password_verify($message,$calculatedHash2)){
    echo "Correct";
}else{
    echo "Incorrect";
}