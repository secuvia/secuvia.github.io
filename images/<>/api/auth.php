<?php
function createToken($user){
  global $secret;
  return JWT::encode([
    "id"=>$user["id"],
    "role"=>$user["role"],
    "exp"=>time()+86400
  ], $secret, "HS256");
}
