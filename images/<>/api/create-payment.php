<?php
require "config.php";
\Stripe\Stripe::setApiKey("sk_test_xxx");

$data = json_decode(file_get_contents("php://input"), true);

$session = \Stripe\Checkout\Session::create([
  "payment_method_types"=>["card"],
  "line_items"=>[[
    "price_data"=>[
      "currency"=>"inr",
      "product_data"=>["name"=>$data["service"]],
      "unit_amount"=>$data["price"]*100
    ],
    "quantity"=>1
  ]],
  "mode"=>"payment",
  "success_url"=>"https://secuvia.in/dashboard.html",
  "cancel_url"=>"https://secuvia.in/pay.html"
]);

echo json_encode(["url"=>$session->url]);
