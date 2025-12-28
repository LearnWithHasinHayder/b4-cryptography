<?php 
$commonPasswords = [
    '123',
    'abcdef',
    'password',
    'abc123'
];

foreach($commonPasswords as $cp){
    echo md5($cp);
    echo PHP_EOL;
}