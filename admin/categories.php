<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_admin();
$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $a=$_POST['action']??'';
  if($a==='add'){
    $name=trim($_POST['name']??'');
    if($name!==''){
      $slug=preg_replace('/[^a-z0-9]+/','-',strtolower($name));
      $slug=trim($slug,'-')?:'cat-'.time();
      $s=$pdo->prepare('INSERT IGNORE INTO categories(name,slug) VALUES(:n,:s)');
      $s->execute([':n'=>$name,':s'=>$slug]);
    }
  }elseif($a==='del'){
    $id=(int)($_POST['id']??0);
    if($id>0){$pdo->prepare('DELETE FROM categories WHERE id=:i')->execute([':i'=>$id]);}
  }
  safe_redirect(base_url('admin/categories.php'),base_url('admin/categories.php'));
}
include __DIR__.'/../inc/header.php';
$cats=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>
<section class="section">
<div class="section__head"><h2>Категорії</h2><a class="btn secondary" href="<?php echo h(base_url('admin/products.php')); ?>">← Назад</a></div>
<div class="card" style="padding:20px;margin-bottom:20px">
<form method="post" style="display:flex;gap:12px;align-items:end">
<?php echo csrf_field(); ?><input type="hidden" name="action" value="add">
<div style="flex:1"><label>Назва нової категорії</label><input name="name" required></div>
<button class="btn primary" type="submit">+ Додати</button>
</form></div>
<div class="tableWrap"><table class="table"><thead><tr><th>ID</th><th>Назва</th><th>Slug</th><th></th></tr></thead><tbody>
<?php foreach($cats as $c): ?>
<tr><td><?php echo (int)$c['id']; ?></td><td><?php echo h($c['name']); ?></td><td class="muted"><?php echo h($c['slug']); ?></td>
<td style="text-align:right"><form method="post" style="display:inline"><?php echo csrf_field(); ?>
<input type="hidden" name="action" value="del"><input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
<button class="btn sm danger" data-confirm="Видалити категорію?" type="submit">Видалити</button>
</form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
</section>
<?php include __DIR__.'/../inc/footer.php'; ?>
