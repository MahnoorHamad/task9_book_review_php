<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../helpers.php';
function register($mysqli){
    $d = input_json();
    foreach(['username','email','password'] as $r) if(empty($d[$r])) respond(['error'=>"Missing $r"],400);
    $username = sanitize($d['username']); $email = sanitize($d['email']); $password = $d['password'];
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) respond(['error'=>'Invalid email'],400);
    if(strlen($password)<6) respond(['error'=>'Password too short'],400);
    $hash = password_hash($password,PASSWORD_BCRYPT);
    $role = in_array($d['role'] ?? 'viewer',['admin','editor','viewer']) ? $d['role'] : 'viewer';
    $stmt = $mysqli->prepare("INSERT INTO users (username,email,password_hash,role,active,created_at) VALUES (?,?,?,?,1,NOW())");
    $stmt->bind_param("ssss",$username,$email,$hash,$role);
    if(!$stmt->execute()) respond(['error'=>'DB error','details'=>$mysqli->error],500);
    respond(['message'=>'Registered','user_id'=>$mysqli->insert_id],201);
}
function login($mysqli){
    $d = input_json(); foreach(['username','password'] as $r) if(empty($d[$r])) respond(['error'=>"Missing $r"],400);
    $username = sanitize($d['username']); $password = $d['password'];
    $stmt = $mysqli->prepare("SELECT id,username,password_hash,role FROM users WHERE username=? AND active=1"); $stmt->bind_param('s',$username); $stmt->execute(); $res=$stmt->get_result();
    if($res->num_rows!==1) respond(['error'=>'Invalid credentials'],401);
    $u=$res->fetch_assoc(); if(!password_verify($password,$u['password_hash'])) respond(['error'=>'Invalid credentials'],401);
    $payload = ['uid'=>$u['id'],'usr'=>$u['username'],'role'=>$u['role'],'iat'=>time(),'exp'=>time()+JWT_EXP];
    $token = jwt_encode($payload, JWT_SECRET);
    respond(['token'=>$token,'role'=>$u['role'],'username'=>$u['username']]);
}
?>