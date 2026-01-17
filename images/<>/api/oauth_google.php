<?php
require "config.php";
require "jwt.php";

$googleId = $_GET["id"];
$email = $_GET["email"];

$stmt = $db->prepare("SELECT * FROM users WHERE provider_id=?");
$stmt->bind_param("s",$googleId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
  $stmt = $db->prepare("INSERT INTO users(email,provider,provider_id) VALUES (?,?,?)");
  $provider="google";
  $stmt->bind_param("sss",$email,$provider,$googleId);
  $stmt->execute();
  $id = $db->insert_id;
  $role="user";
} else {
  $id=$user["id"]; $role=$user["role"];
}

echo json_encode([
  "token"=>create_jwt(["id"=>$id,"email"=>$email,"role"=>$role,"exp"=>time()+3600])
]);

