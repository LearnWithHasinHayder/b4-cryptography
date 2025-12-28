<?php 
$messge = "123";
$hash = sha1($messge);
echo $hash;
echo PHP_EOL;
echo hash('sha256',$messge);
echo PHP_EOL;
echo hash('sha512',$messge);