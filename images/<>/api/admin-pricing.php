<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare(
  "INSERT INTO services(name,price) VALUES(?,?)"
);
$stmt->execute([$data["name"],$data["price"]]);
