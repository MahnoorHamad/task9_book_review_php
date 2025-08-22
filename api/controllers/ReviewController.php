<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../helpers.php';
require_once __DIR__.'/../middleware.php';
function reviews_index($mysqli,$book_id){
    $book_id=intval($book_id);
    $stmt=$mysqli->prepare('SELECT r.id,r.user_id,u.username,r.rating,r.comment,r.created_at FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.book_id=? ORDER BY r.id DESC');
    $stmt->bind_param('i',$book_id); $stmt->execute(); $res=$stmt->get_result(); $rows=[]; while($r=$res->fetch_assoc()) $rows[]=$r; respond(['reviews'=>$rows]);
}
function reviews_create($mysqli,$book_id){
    $user = auth_required($mysqli); $book_id=intval($book_id); $d=input_json(); if(!isset($d['rating'])) respond(['error'=>'Missing rating'],400);
    $rating=intval($d['rating']); $comment=sanitize($d['comment'] ?? ''); if($rating<1||$rating>5) respond(['error'=>'Rating 1-5'],400);
    $chk=$mysqli->prepare('SELECT id FROM books WHERE id=?'); $chk->bind_param('i',$book_id); $chk->execute(); if(!$chk->get_result()->num_rows) respond(['error'=>'Book not found'],404);
    $stmt=$mysqli->prepare('INSERT INTO reviews (book_id,user_id,rating,comment,created_at,updated_at) VALUES (?,?,?,?,NOW(),NOW())');
    $uid=intval($user['id']); $stmt->bind_param('iiis',$book_id,$uid,$rating,$comment); $stmt->execute(); respond(['message'=>'Review added','id'=>$mysqli->insert_id],201);
}
function reviews_update($mysqli,$review_id){
    $user = auth_required($mysqli); $review_id=intval($review_id);
    $stmt=$mysqli->prepare('SELECT user_id FROM reviews WHERE id=?'); $stmt->bind_param('i',$review_id); $stmt->execute(); $r=$stmt->get_result()->fetch_assoc();
    if(!$r) respond(['error'=>'Review not found'],404); if($r['user_id'] != $user['id']) respond(['error'=>'Forbidden'],403);
    $d=input_json(); $rating=intval($d['rating'] ?? 0); $comment=sanitize($d['comment'] ?? ''); if($rating<1||$rating>5) respond(['error'=>'Rating 1-5'],400);
    $upd=$mysqli->prepare('UPDATE reviews SET rating=?, comment=?, updated_at=NOW() WHERE id=?'); $upd->bind_param('isi',$rating,$comment,$review_id); $upd->execute(); respond(['message'=>'Review updated']);
}
function reviews_delete($mysqli,$review_id){
    $user = auth_required($mysqli); $review_id=intval($review_id);
    $stmt=$mysqli->prepare('SELECT user_id FROM reviews WHERE id=?'); $stmt->bind_param('i',$review_id); $stmt->execute(); $r=$stmt->get_result()->fetch_assoc();
    if(!$r) respond(['error'=>'Review not found'],404); if($r['user_id'] != $user['id'] && $user['role']!=='admin') respond(['error'=>'Forbidden'],403);
    $del=$mysqli->prepare('DELETE FROM reviews WHERE id=?'); $del->bind_param('i',$review_id); $del->execute(); respond(['message'=>'Deleted']);
}
?>