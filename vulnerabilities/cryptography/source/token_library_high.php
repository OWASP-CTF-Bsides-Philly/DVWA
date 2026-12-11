<?php
require_once __DIR__ . '/secure_crypto.php';
function create_token() { return json_encode(['token'=>demo_seal(json_encode(['userid'=>2,'ex'=>time()+900]))]); }
function check_token($data) {
    $input = json_decode($data,true);
    $plain = is_array($input) ? demo_open($input['token'] ?? null) : false;
    $claims = $plain === false ? null : json_decode($plain,true);
    if (is_array($claims) && ($claims['userid'] ?? null) === 2 && ($claims['ex'] ?? 0) > time()) return json_encode(['status'=>200,'user'=>'Bungle','level'=>'user']);
    return json_encode(['status'=>526,'message'=>'Invalid or expired token']);
}
?>
