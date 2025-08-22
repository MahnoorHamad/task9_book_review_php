<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../helpers.php';
require_once __DIR__.'/../middleware.php';
function books_index($mysqli){
    $q = $_GET['q'] ?? ''; $genre = $_GET['genre'] ?? ''; $author = $_GET['author'] ?? '';
    $sql = "SELECT b.*, COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count FROM books b LEFT JOIN reviews r ON r.book_id=b.id";
    $conds=[]; $params=[]; $types='';
    if($q){ $conds[]="(b.title LIKE ? OR b.author LIKE ? )"; $params[]= "%$q%"; $params[]="%$q%"; $types.='ss'; }
    if($genre){ $conds[]="b.genre LIKE ?"; $params[]= "%$genre%"; $types.='s'; }
    if($author){ $conds[]="b.author LIKE ?"; $params[]= "%$author%"; $types.='s'; }
    if($conds) $sql .= " WHERE ".implode(' AND ',$conds);
    $sql .= " GROUP BY b.id ORDER BY b.id DESC";
    $stmt = $mysqli->prepare($sql);
    if($params) $stmt->bind_param($types, *$params);
    $stmt->execute(); $res=$stmt->get_result(); $rows=[]; while($r=$res->fetch_assoc()) $rows[]=$r; respond(['books'=>$rows]);
}
function books_show($mysqli,$id){
    $id=intval($id);
    $stmt=$mysqli->prepare("SELECT b.*, COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count FROM books b LEFT JOIN reviews r ON r.book_id=b.id WHERE b.id=? GROUP BY b.id");
    $stmt->bind_param('i',$id); $stmt->execute(); $res=$stmt->get_result(); if($res->num_rows!==1) respond(['error'=>'Book not found'],404); respond($res->fetch_assoc());
}
function books_create($mysqli){
    $user = auth_required($mysqli); role_required($user,['admin','editor']);
    $d = input_json(); foreach(['title','author','genre','description','isbn'] as $r) if(empty($d[$r])) respond(['error'=>"Missing $r"],400);
    $stmt = $mysqli->prepare("INSERT INTO books (title,author,genre,description,isbn,created_at,updated_at) VALUES (?,?,?,?,?,NOW(),NOW())");
    $stmt->bind_param('sssss', sanitize($d['title']), sanitize($d['author']), sanitize($d['genre']), sanitize($d['description']), sanitize($d['isbn']));
    $stmt->execute(); respond(['message'=>'Book added','id'=>$mysqli->insert_id],201);
}
function books_update($mysqli,$id){
    $user = auth_required($mysqli); role_required($user,['admin','editor']);
    $d = input_json(); $id=intval($id);
    $stmt = $mysqli->prepare("UPDATE books SET title=?, author=?, genre=?, description=?, isbn=?, updated_at=NOW() WHERE id=?");
    $stmt->bind_param('sssssi', sanitize($d['title']), sanitize($d['author']), sanitize($d['genre']), sanitize($d['description']), sanitize($d['isbn']), $id);
    $stmt->execute(); respond(['message'=>'Updated']);
}
function books_delete($mysqli,$id){
    $user = auth_required($mysqli); role_required($user,['admin']);
    $id=intval($id); $stmt=$mysqli->prepare('DELETE FROM books WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); respond(['message'=>'Deleted']);
}
?>