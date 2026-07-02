<?php
session_start();

$db = new PDO("sqlite:/var/www/html/trenzych/database/vpn.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function isLoggedIn(){
    return isset($_SESSION['admin']);
}
?>
