<?php
header("Content-Type: application/json");
date_default_timezone_set("Asia/Karachi");
define("DB_HOST","localhost");
define("DB_USER","root");
define("DB_PASS","");
define("DB_NAME","task9_books");
define("JWT_SECRET","change_me_secret");
define("JWT_EXP", 60*60*3);

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error"=>"DB connection failed","details"=>$mysqli->connect_error]);
    exit;
}
function input_json(){ $raw = file_get_contents("php://input"); $d = json_decode($raw,true); return is_array($d)?$d:[]; }
function respond($data,$code=200){ http_response_code($code); echo json_encode($data); exit; }
?>