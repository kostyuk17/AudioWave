<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_admin();
$pdo=db();
$id=(int)($_GET['id']??0);
$s=$pdo->prepare('SELECT * FROM orders WHERE id=:i');
$s->execute([':i'=>$id]);
$o=$s->fetch();
if(!$o){header('Location: '.base_url('admin/orders.php'));exit;}
$it=$pdo->prepare('SELECT oi.*,p.image FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=:i');
$it->execute([':i'=>$id]);
$items=$it->fetchAll();
include __DIR__.'/../inc/header.php';
?>
<div class="admin-layout">
<?php include __DIR__.'/../inc/admin_sidebar.php'; ?>
<div class="admin-content">
<div class="section__head">
  <h2>Замовлення #<?php echo (int)$o['id']; ?></h2>
  <div style="display:flex;gap:12px;align-items:center"><?php echo status_badge($o['status']??'new'); ?>
  <a class="btn secondary" href="<?php echo h(base_url('admin/orders.php')); ?>">← Назад</a></div>
</div>

<div class="grid" style="grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
  <div class="card" style="padding:20px">
    <h3>Клієнт</h3>
    <div style="display:flex;flex-direction:column;gap:8px;font-size:14px">
      <div><span class="muted">Ім'я:</span> <strong><?php echo h($o['customer_name']); ?></strong></div>
      <div><span class="muted">Телефон:</span> <strong><?php echo h($o['phone']); ?></strong></div>
      <div><span class="muted">Email:</span> <strong><?php echo h($o['email']); ?></strong></div>
      <div><span class="muted">Дата:</span> <strong><?php echo h($o['created_at']); ?></strong></div>
    </div>
  </div>
  <div class="card" style="padding:20px">
    <h3>Доставка</h3>
    <div style="display:flex;flex-direction:column;gap:8px;font-size:14px">
      <div><span class="muted">Спосіб:</span> <strong><?php echo h($o['delivery']); ?></strong></div>
      <div><span class="muted">Місто:</span> <strong><?php echo h($o['city']); ?></strong></div>
      <div><span class="muted">Адреса:</span> <strong><?php echo h($o['address']); ?></strong></div>
      <div><span class="muted">Оплата:</span> <strong><?php echo h($o['payment']); ?></strong></div>
      <?php if($o['notes']): ?><div><span class="muted">Коментар:</span> <strong><?php echo h($o['notes']); ?></strong></div><?php endif; ?>
    </div>
  </div>
</div>

<h3>Замовлені товари</h3>
<div class="order-items">
<?php if(!$items): ?><div class="notice">Деталі позицій не збережені (старе замовлення).</div>
<?php else: foreach($items as $i): ?>
  <div class="order-item">
    <img src="<?php echo h(base_url('assets/img/products/'.($i['image']?:'placeholder.png'))); ?>" alt="">
    <div class="name"><?php echo h($i['product_name']); ?><div class="qty">Кількість: <?php echo (int)$i['qty']; ?> × <?php echo money((float)$i['unit_price']); ?> ₴</div></div>
    <div class="sum"><?php echo money((float)$i['line_total']); ?> ₴</div>
  </div>
<?php endforeach; endif; ?>
</div>

<div class="card" style="padding:20px;margin-top:20px;display:flex;justify-content:space-between;align-items:center">
  <strong style="font-size:18px">Загальна сума:</strong>
  <strong style="font-size:24px;color:var(--primary)"><?php echo money((float)($o['total']??$o['price'])); ?> ₴</strong>
</div>

<div class="card" style="padding:20px;margin-top:20px">
<h3>Змінити статус</h3>
<form method="post" action="<?php echo h(base_url('admin/order_status.php')); ?>" style="display:flex;gap:12px;align-items:end">
<?php echo csrf_field(); ?><input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
<div style="flex:1"><label>Новий статус</label>
<select name="status">
<?php foreach(['new'=>'Новий','processing'=>'В обробці','shipped'=>'Відправлено','done'=>'Виконано','cancelled'=>'Скасовано'] as $k=>$v): ?>
<option value="<?php echo $k; ?>" <?php echo ($o['status']??'new')===$k?'selected':''; ?>><?php echo $v; ?></option>
<?php endforeach; ?>
</select></div>
<button class="btn primary" type="submit">Зберегти</button>
</form></div>

</div></div>
<?php include __DIR__.'/../inc/footer.php'; ?>
