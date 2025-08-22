<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/controllers/AuthController.php';
require_once __DIR__.'/controllers/BookController.php';
require_once __DIR__.'/controllers/ReviewController.php';
$method = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'],'?');
$script = dirname($_SERVER['SCRIPT_NAME']);
$path = '/'.trim(str_replace($script,'',$uri),'/');
if($method==='POST' && $path==='/register') register($mysqli);
if($method==='POST' && $path==='/login') login($mysqli);
if($method==='GET' && $path==='/books') books_index($mysqli);
if($method==='GET' && preg_match('#^/books/(\d+)$#',$path,$m)) books_show($mysqli,$m[1]);
if($method==='POST' && $path==='/books') books_create($mysqli);
if(($method==='PUT' || $method==='PATCH') && preg_match('#^/books/(\d+)$#',$path,$m)) books_update($mysqli,$m[1]);
if($method==='DELETE' && preg_match('#^/books/(\d+)$#',$path,$m)) books_delete($mysqli,$m[1]);
if($method==='GET' && preg_match('#^/books/(\d+)/reviews$#',$path,$m)) reviews_index($mysqli,$m[1]);
if($method==='POST' && preg_match('#^/books/(\d+)/reviews$#',$path,$m)) reviews_create($mysqli,$m[1]);
if(($method==='PUT' || $method==='PATCH') && preg_match('#^/reviews/(\d+)$#',$path,$m)) reviews_update($mysqli,$m[1]);
if($method==='DELETE' && preg_match('#^/reviews/(\d+)$#',$path,$m)) reviews_delete($mysqli,$m[1]);
respond(['error'=>'Route not found','method'=>$method,'path'=>$path],404);
?>