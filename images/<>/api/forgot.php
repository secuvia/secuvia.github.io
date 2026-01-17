<?php
require "config.php";

$data=json_decode(file_get_contents("php://input"),true);
$email=$data["email"];

$token=bin2hex(random_bytes(32));
$exp=time()+900;

$stmt=$db->prepare("UPDATE users SET reset_token=?,reset_expiry=? WHERE email=?");
$stmt->bind_param("sis",$token,$exp,$email);
$stmt->execute();

/* MAIL (use SMTP in production) */
$link="http://localhost/secuvia/reset.html?token=$token";
mail($email,"Reset Password","Reset link: $link");

echo json_encode(["ok"=>true]);
