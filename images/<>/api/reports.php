<?php
require "config.php";

$token = str_replace("Bearer ","",$_SERVER["HTTP_AUTHORIZATION"]);
$data = JWT::decode($token,$secret,["HS256"]);

$stmt=$pdo->prepare("SELECT * FROM reports WHERE user_id=?");
$stmt->execute([$data->id]);

echo json_encode($stmt->fetchAll());
