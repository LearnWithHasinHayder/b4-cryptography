<?php 
$letters = "abcdefghijklmnopqrstuvwxyz1234567890";
// $key = "t16qrcasz8bxvmfydi3kh40p25euw7no9jlg";
$letters2 = str_split($letters);
shuffle($letters2);
$key = join('',$letters2);
echo $key;