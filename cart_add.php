<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/cart.php';
require_once __DIR__.'/inc/csrf.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);header('Allow: POST');exit;}
csrf_check();
$id=(int)($_POST['id']??0);$qty=(int)($_POST['qty']??1);
cart_add($id,$qty);
if(!empty($_POST['ajax'])||(($_SERVER['HTTP_X_REQUESTED_WITH']??'')==='XMLHttpRequest')){
  header('Content-Type: application/json');
  echo json_encode(['ok'=>true,'count'=>cart_count()]);exit;
}
$back=$_POST['back']??($_SERVER['HTTP_REFERER']??base_url('cart.php'));
$sep=strpos($back,'?')===false?'?':'&';
safe_redirect($back.$sep.'toast=Товар+додано&type=success',base_url('cart.php'));
