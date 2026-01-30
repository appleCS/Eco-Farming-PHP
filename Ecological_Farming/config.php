<?php
 
$db_user = "root";
$db_pass = "123";
$db_name = "eco_far";

$db = new PDO ('mysql:host=localhost;dbname=' . $db_name . ';charset=utf8', $db_user, $db_pass);
$db->setAttribute(PDO:: ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
