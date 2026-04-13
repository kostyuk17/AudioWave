<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_admin();
$id=(int)($_GET['id']??0);
$s=db()->prepare('SELECT * FROM products WHERE id=:i');$s->execute([':i'=>$id]);
$product=$s->fetch();
if(!$product){header('Location: '.base_url('admin/panel.php'));exit;}
require __DIR__.'/product_form.php';
