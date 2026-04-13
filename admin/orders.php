<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_admin();
include __DIR__.'/../inc/header.php';
$pdo=db();
$qo=trim($_GET['qo']??'');
$wo='';$po=[];
if($qo!==''){$wo=' WHERE customer_name LIKE :q OR phone LIKE :q OR email LIKE :q';$po['q']='%'.$qo.'%';}
$st=$pdo->prepare('SELECT * FROM orders'.$wo.' ORDER BY created_at DESC LIMIT 100');
$st->execute($po);$orders=$st->fetchAll();
?>
<div class="admin-layout">
<?php include __DIR__.'/../inc/admin_sidebar.php'; ?>
<div class="admin-content">
<div class="section__head"><h2>Замовлення</h2><div class="muted">Всього: <?php echo count($orders); ?></div></div>

<form method="get" style="margin-bottom:16px;max-width:400px">
<input type="text" name="qo" value="<?php echo h($qo); ?>" placeholder="Пошук за клієнтом, телефоном, email...">
</form>

<div class="tableWrap"><table class="table">
<thead><tr><th>Дата</th><th>#</th><th>Клієнт</th><th>Контакти</th><th>Сума</th><th>Статус</th><th>Змінити</th><th></th></tr></thead><tbody>
<?php foreach($orders as $o): ?>
<tr><td><?php echo h($o['created_at']); ?></td>
<td><strong>#<?php echo (int)$o['id']; ?></strong></td>
<td><?php echo h($o['customer_name']); ?></td>
<td><?php echo h($o['phone']); ?><br><span class="muted"><?php echo h($o['email']); ?></span></td>
<td><strong><?php echo money((float)($o['total']??$o['price'])); ?> ₴</strong></td>
<td><?php echo status_badge($o['status']??'new'); ?></td>
<td><form method="post" action="<?php echo h(base_url('admin/order_status.php')); ?>" style="display:flex;gap:4px">
<?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
<select name="status" style="height:32px;font-size:13px;padding:0 8px">
<?php foreach(['new'=>'Новий','processing'=>'В обробці','shipped'=>'Відправлено','done'=>'Виконано','cancelled'=>'Скасовано'] as $k=>$v): ?>
<option value="<?php echo $k; ?>" <?php echo ($o['status']??'new')===$k?'selected':''; ?>><?php echo $v; ?></option>
<?php endforeach; ?>
</select>
<button class="btn sm primary" type="submit">OK</button>
</form></td>
<td><a class="btn sm secondary" href="<?php echo h(base_url('admin/order_view.php?id='.(int)$o['id'])); ?>">Деталі</a></td>
</tr>
<?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="8" class="muted">Замовлень не знайдено</td></tr><?php endif; ?>
</tbody></table></div>
</div></div>
<?php include __DIR__.'/../inc/footer.php'; ?>
