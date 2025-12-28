<?php 
$messge = "Welcome to Hashing and Encryption";
$hash = md5($messge);
echo $hash;

if(md5("Welcome to Hashing and Encryption")=="2d4261463eadc5e85b7f327569a04116"){
    echo "You are in";
}