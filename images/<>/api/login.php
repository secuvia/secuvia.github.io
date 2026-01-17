<?php
require "config.php";
require "jwt.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

$stmt = $db->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if(!$user || !password_verify($password,$user["password"])){
  http_response_code(401);
  echo json_encode(["error"=>"Invalid"]);
  exit;
}

$token = create_jwt([
  "id"=>$user["id"],
  "email"=>$user["email"],
  "role"=>$user["role"],
  "exp"=>time()+3600
]);

echo json_encode([
  "token"=>$token,
  "role"=>$user["role"]
]);

