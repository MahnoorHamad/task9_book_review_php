<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/config.php';
function auth_required($mysqli){
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if(!preg_match('/Bearer\s+(.+)/i',$auth,$m)) respond(['error'=>'Authorization missing'],401);
    $token = $m[1];
    list($payload,$err) = jwt_decode($token, JWT_SECRET);
    if($err) respond(['error'=>'Invalid token','details'=>$err],401);
    $uid = intval($payload['uid'] ?? 0);
    $stmt = $mysqli->prepare("SELECT id, username, role FROM users WHERE id=? AND active=1");
    $stmt->bind_param("i",$uid); $stmt->execute(); $res=$stmt->get_result();
    if($res->num_rows!==1) respond(['error'=>'User not found or inactive'],401);
    return $res->fetch_assoc();
}
function role_required($user,$roles=[]){ if(!in_array($user['role'],$roles)) respond(['error'=>'Forbidden'],403); }
?>