<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_once __DIR__.'/../inc/upload.php';
require_admin();
$pdo=db();
$brands=$pdo->query('SELECT id,name FROM brands ORDER BY name')->fetchAll();
$cats=$pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$isEdit=isset($product);
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  try{
    $name=trim($_POST['name']??'');
    $model=trim($_POST['model']??'');
    $brand_id=(int)($_POST['brand_id']??0);
    $category_id=(int)($_POST['category_id']??0)?:null;
    $type=trim($_POST['type']??'');
    $price=(float)($_POST['price']??0);
    $disc=$_POST['discount_price']??'';
    $disc=$disc===''?null:(float)$disc;
    $stock=(int)($_POST['stock']??0);
    $description=trim($_POST['description']??'');
    $specs=trim($_POST['specs']??'');
    if($name===''||$brand_id<=0||$price<=0) throw new RuntimeException('Заповніть назву, бренд та ціну.');
    $imageName=$isEdit?$product['image']:'placeholder.png';
    if(!empty($_FILES['image']['name'])){
      $up=upload_product_image($_FILES['image']);
      if($up) $imageName=$up;
    }
    if($isEdit){
      $s=$pdo->prepare('UPDATE products SET name=:n,model=:m,brand_id=:b,category_id=:c,type=:t,price=:p,discount_price=:d,stock=:st,image=:i,description=:de,specs=:sp WHERE id=:id');
      $s->execute([':n'=>$name,':m'=>$model,':b'=>$brand_id,':c'=>$category_id,':t'=>$type,':p'=>$price,':d'=>$disc,':st'=>$stock,':i'=>$imageName,':de'=>$description,':sp'=>$specs,':id'=>(int)$product['id']]);
    }else{
      $s=$pdo->prepare('INSERT INTO products(name,model,brand_id,category_id,type,price,discount_price,stock,image,description,specs,created_at) VALUES(:n,:m,:b,:c,:t,:p,:d,:st,:i,:de,:sp,NOW())');
      $s->execute([':n'=>$name,':m'=>$model,':b'=>$brand_id,':c'=>$category_id,':t'=>$type,':p'=>$price,':d'=>$disc,':st'=>$stock,':i'=>$imageName,':de'=>$description,':sp'=>$specs]);
    }
    safe_redirect(base_url('admin/products.php?toast=Збережено&type=success'),base_url('admin/products.php'));
  }catch(Throwable $e){$err=$e->getMessage();}
}
include __DIR__.'/../inc/header.php';
$p=$isEdit?$product:['name'=>'','model'=>'','brand_id'=>0,'category_id'=>0,'type'=>'','price'=>'','discount_price'=>'','stock'=>10,'image'=>'','description'=>'','specs'=>''];
?>
<section class="section">
<div class="section__head"><h2><?php echo $isEdit?'Редагувати товар':'Новий товар'; ?></h2>
<a class="btn secondary" href="<?php echo h(base_url('admin/products.php')); ?>">← Назад</a></div>
<?php if($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>
<div class="card form" style="max-width:760px"><form method="post" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<div class="row"><div><label>Назва *</label><input name="name" required value="<?php echo h($p['name']); ?>"></div>
<div><label>Модель</label><input name="model" value="<?php echo h($p['model']); ?>"></div></div>
<div class="row" style="margin-top:12px"><div><label>Бренд *</label><select name="brand_id" required>
<option value="">—</option>
<?php foreach($brands as $b): ?><option value="<?php echo (int)$b['id']; ?>" <?php echo (int)$p['brand_id']===(int)$b['id']?'selected':''; ?>><?php echo h($b['name']); ?></option><?php endforeach; ?>
</select></div>
<div><label>Категорія</label><select name="category_id"><option value="">—</option>
<?php foreach($cats as $c): ?><option value="<?php echo (int)$c['id']; ?>" <?php echo (int)($p['category_id']??0)===(int)$c['id']?'selected':''; ?>><?php echo h($c['name']); ?></option><?php endforeach; ?>
</select></div></div>
<div class="row" style="margin-top:12px"><div><label>Тип</label><input name="type" value="<?php echo h($p['type']); ?>" placeholder="over-ear / in-ear / tws"></div>
<div><label>Залишок</label><input type="number" name="stock" value="<?php echo h((string)$p['stock']); ?>"></div></div>
<div class="row" style="margin-top:12px"><div><label>Ціна *</label><input type="number" step="0.01" name="price" required value="<?php echo h((string)$p['price']); ?>"></div>
<div><label>Знижкова ціна</label><input type="number" step="0.01" name="discount_price" value="<?php echo h((string)($p['discount_price']??'')); ?>"></div></div>
<div style="margin-top:12px"><label>Зображення (JPG/PNG/WEBP, до 4 МБ)</label><input type="file" name="image" accept="image/*">
<?php if($isEdit && $p['image']): ?><div class="muted" style="margin-top:6px">Поточне: <?php echo h($p['image']); ?></div><?php endif; ?></div>
<div style="margin-top:12px"><label>Опис</label><textarea name="description"><?php echo h($p['description']??''); ?></textarea></div>
<div style="margin-top:12px"><label>Характеристики (рядки "ключ: значення")</label><textarea name="specs" placeholder="Тип: бездротові&#10;Час роботи: 30 год"><?php echo h($p['specs']??''); ?></textarea></div>
<div style="margin-top:16px"><button class="btn primary" type="submit">Зберегти</button></div>
</form></div></section>
<?php include __DIR__.'/../inc/footer.php'; ?>
