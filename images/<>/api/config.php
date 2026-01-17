

<?php
$pdo = new PDO("mysql:host=localhost;dbname=secuvia","dbuser","dbpass");
$secret = "SECURVIA_JWT_SECRET";
require __DIR__."/vendor/autoload.php"; // firebase/php-jwt
use Firebase\JWT\JWT;

$db = new mysqli("localhost","root","","secuvia");
define("JWT_SECRET","CHANGE_THIS_SECRET");
