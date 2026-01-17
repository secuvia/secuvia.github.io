<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = $data["email"];
$pass = password_hash($data["password"], PASSWORD_BCRYPT);

$stmt = $db->prepare("INSERT INTO users(email,password) VALUES (?,?)");
$stmt->bind_param("ss",$email,$pass);

if ($stmt->execute())
  echo json_encode(["success"=>true]);
else
  http_response_code(400);

