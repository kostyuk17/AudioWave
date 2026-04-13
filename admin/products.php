<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_admin();
$pdo=db();

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['cat_action'])){
  csrf_check();
  if($_POST['cat_action']==='add'){
    $name=trim($_POST['cat_name']??'');
    if($name!==''){
      $slug=preg_replace('/[^a-z0-9]+/','-',strtolower($name));$slug=trim($slug,'-')?:'cat-'.time();
      $pdo->prepare('INSERT IGNORE INTO categories(name,slug) VALUES(:n,:s)')->execute([':n'=>$name,':s'=>$slug]);
    }
  }elseif($_POST['cat_action']==='del'){
    $id=(int)($_POST['cat_id']??0);
    if($id>0)$pdo->prepare('DELETE FROM categories WHERE id=:i')->execute([':i'=>$id]);
  }
  safe_redirect(base_url('admin/products.php'),base_url('admin/products.php'));
}

include __DIR__.'/../inc/header.php';
$q=trim($_GET['q']??'');
$where='';$pr=[];
if($q!==''){$where=' WHERE p.name LIKE :q OR b.name LIKE :q';$pr['q']='%'.$q.'%';}
$st=$pdo->prepare('SELECT p.*,b.name brand_name FROM products p JOIN brands b ON b.id=p.brand_id'.$where.' ORDER BY p.created_at DESC');
$st->execute($pr);$products=$st->fetchAll();
$cats=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>
<div class="admin-layout">
<?php include __DIR__.'/../inc/admin_sidebar.php'; ?>
<div class="admin-content">
<div class="section__head"><h2>Каталог</h2>
<a class="btn primary" href="<?php echo h(base_url('admin/product_new.php')); ?>">+ Додати товар</a></div>

<div class="card" style="padding:20px;margin-bottom:20px">
<h3>Категорії</h3>
<form method="post" style="display:flex;gap:12px;align-items:end;margin-bottom:16px">
<?php echo csrf_field(); ?><input type="hidden" name="cat_action" value="add">
<div style="flex:1"><label>Нова категорія</label><input name="cat_name" required></div>
<button class="btn primary" type="submit">+ Додати</button>
</form>
<div style="display:flex;flex-wrap:wrap;gap:8px">
<?php foreach($cats as $c): ?>
<form method="post" style="display:inline-flex;align-items:center;gap:6px;background:var(--surface-2);padding:4px 4px 4px 12px;border-radius:var(--r-pill)">
<?php echo csrf_field(); ?><input type="hidden" name="cat_action" value="del"><input type="hidden" name="cat_id" value="<?php echo (int)$c['id']; ?>">
<span style="font-size:13px;font-weight:600"><?php echo h($c['name']); ?></span>
<button class="btn sm danger" data-confirm="Видалити категорію?" type="submit" style="padding:0 8px;height:24px;font-size:12px">×</button>
</form>
<?php endforeach; ?>
</div>
</div>

<form method="get" style="margin-bottom:12px;max-width:400px"><input type="text" name="q" value="<?php echo h($q); ?>" placeholder="Пошук товарів..."></form>

<div class="tableWrap"><table class="table">
<thead><tr><th>ID</th><th>Фото</th><th>Назва</th><th>Бренд</th><th>Ціна</th><th>Залишок</th><th></th></tr></thead><tbody>
<?php foreach($products as $p): ?>
<tr><td><?php echo (int)$p['id']; ?></td>
<td><img src="<?php echo h(base_url('assets/img/products/'.$p['image'])); ?>" style="width:56px;height:42px;object-fit:contain;background:var(--surface-3);border-radius:8px"></td>
<td><?php echo h($p['name']); ?></td>
<td><?php echo h($p['brand_name']); ?></td>
<td><?php echo money((float)$p['price']); ?> ₴</td>
<td><?php echo (int)($p['stock']??0); ?></td>
<td style="text-align:right;white-space:nowrap">
<a class="btn sm secondary" href="<?php echo h(base_url('admin/product_edit.php?id='.(int)$p['id'])); ?>">Ред.</a>
<form method="post" action="<?php echo h(base_url('admin/product_delete.php')); ?>" style="display:inline">
<?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
<button class="btn sm danger" data-confirm="Видалити товар?" type="submit">×</button>
</form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
</div></div>
<?php include __DIR__.'/../inc/footer.php'; ?>
