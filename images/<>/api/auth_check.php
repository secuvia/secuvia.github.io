<?php
require "config.php";
require "jwt.php";

$headers = getallheaders();
$jwt = str_replace("Bearer ","",$headers["Authorization"] ?? "");

$user = verify_jwt($jwt);
if (!$user || $user["exp"] < time()) {
  http_response_code(401);
  exit;
}

echo json_encode($user);

