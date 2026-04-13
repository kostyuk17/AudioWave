<?php
require_once __DIR__.'/inc/db.php';
header('Content-Type: application/json');
$q=trim($_GET['q']??'');
if(mb_strlen($q)<2){echo json_encode([]);exit;}
$s=db()->prepare("SELECT p.id,p.name,p.price,p.discount_price,p.image,b.name brand FROM products p JOIN brands b ON b.id=p.brand_id WHERE p.name LIKE :q OR b.name LIKE :q OR p.model LIKE :q ORDER BY p.created_at DESC LIMIT 8");
$s->execute([':q'=>'%'.$q.'%']);
$out=[];
foreach($s->fetchAll() as $r){
  $price=$r['discount_price']!==null && $r['discount_price']<$r['price']?(float)$r['discount_price']:(float)$r['price'];
  $out[]=['id'=>(int)$r['id'],'name'=>$r['brand'].' '.$r['name'],'price'=>number_format($price,2,'.',' '),'image'=>base_url('assets/img/products/'.$r['image']),'url'=>base_url('product.php?id='.(int)$r['id'])];
}
echo json_encode($out);
