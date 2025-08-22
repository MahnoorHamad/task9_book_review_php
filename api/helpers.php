<?php
function base64url_encode($data){ return rtrim(strtr(base64_encode($data), '+/', '-_'), '='); }
function base64url_decode($data){ return base64_decode(strtr($data, '-_', '+/')); }
function jwt_encode($payload,$secret){
    $header = ['alg'=>'HS256','typ'=>'JWT'];
    $segments = [base64url_encode(json_encode($header)), base64url_encode(json_encode($payload))];
    $signing = implode('.', $segments);
    $sig = hash_hmac('sha256',$signing,$secret,true);
    $segments[] = base64url_encode($sig);
    return implode('.', $segments);
}
function jwt_decode($token,$secret){
    $parts = explode('.',$token); if(count($parts)!==3) return [null,'bad format'];
    list($h,$p,$s) = $parts;
    $header = json_decode(base64url_decode($h),true);
    $payload = json_decode(base64url_decode($p),true);
    $sig = base64url_decode($s);
    $valid = hash_hmac('sha256', "$h.$p", $secret, true);
    if(!hash_equals($valid,$sig)) return [null,'signature mismatch'];
    if(isset($payload['exp']) && time()>$payload['exp']) return [null,'expired'];
    return [$payload,null];
}
function sanitize($s){ return htmlspecialchars(trim($s ?? ''), ENT_QUOTES, 'UTF-8'); }
?>