<?php 
$db = new PDO("mysql:host=localhost;dbname=202309150130;charset=utf8mb4","root","root");
$db->exec("DELETE FROM zbp_config WHERE conf_Name='cache' AND conf_Key='templates_md5'");
echo "MD5缓存已清\n";
