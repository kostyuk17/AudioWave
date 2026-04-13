<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_admin();
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
csrf_check();
$id=(int)($_POST['id']??0);
$st=$_POST['status']??'';
$allowed=['new','processing','shipped','done','cancelled'];
if($id>0 && in_array($st,$allowed,true)){
  db()->prepare('UPDATE orders SET status=:s WHERE id=:i')->execute([':s'=>$st,':i'=>$id]);
}
$ref=$_SERVER['HTTP_REFERER']??base_url('admin/orders.php');
safe_redirect($ref,base_url('admin/orders.php'));
