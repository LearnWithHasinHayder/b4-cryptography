<?php 
$list = hash_algos();
//print_r($list);
$message = "Hello World";
foreach($list as $algo){
    echo "$algo = ".hash($algo,$message)."\n";
}
