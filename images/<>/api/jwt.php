<?php
function b64($d){return rtrim(strtr(base64_encode($d),'+/','-_'),'=');}

function create_jwt($p){
  $h=b64(json_encode(["alg"=>"HS256","typ"=>"JWT"]));
  $b=b64(json_encode($p));
  $s=b64(hash_hmac("sha256","$h.$b",JWT_SECRET,true));
  return "$h.$b.$s";
}

