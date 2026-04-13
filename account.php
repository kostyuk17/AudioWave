<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/auth.php';
require_customer();
include __DIR__.'/inc/header.php';
$pdo=db();
$email=$_SESSION['user']['email']??$_SESSION['user']['username']??'';
$s=$pdo->prepare('SELECT * FROM orders WHERE email=:e ORDER BY created_at DESC');
$s->execute([':e'=>$email]);$orders=$s->fetchAll();
?>
<section class="section">
<div class="section__head"><h2>Особистий кабінет</h2><div class="muted"><?php echo h($email); ?></div></div>
<h3>Історія замовлень</h3>
<?php if(!$orders): ?><div class="notice">У вас ще немає замовлень.</div>
<?php else: ?>
<div class="tableWrap"><table class="table">
<thead><tr><th>#</th><th>Дата</th><th>Сума</th><th>Статус</th><th>Доставка</th><th></th></tr></thead><tbody>
<?php foreach($orders as $o): ?>
<tr>
<td><strong>#<?php echo (int)$o['id']; ?></strong></td>
<td><?php echo h($o['created_at']); ?></td>
<td><strong><?php echo money((float)($o['total']??$o['price'])); ?> ₴</strong></td>
<td><?php echo status_badge($o['status']??'new'); ?></td>
<td class="muted"><?php echo h($o['delivery']); ?>, <?php echo h($o['city']); ?></td>
<td><a class="btn sm primary" href="<?php echo h(base_url('order_details.php?id='.(int)$o['id'])); ?>">Деталі →</a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</section>
<?php include __DIR__.'/inc/footer.php'; ?>
