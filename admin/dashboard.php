<?php
require_once __DIR__.'/../inc/db.php';
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/csrf.php';
require_admin();
include __DIR__.'/../inc/header.php';
$pdo=db();
$today=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$week=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)")->fetchColumn();
$month=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE created_at>=DATE_SUB(NOW(),INTERVAL 30 DAY)")->fetchColumn();
$ordersCount=(int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$byStatus=$pdo->query("SELECT status,COUNT(*) c FROM orders GROUP BY status")->fetchAll();
$top=$pdo->query("SELECT product_name,SUM(qty) q,SUM(line_total) s FROM order_items GROUP BY product_name ORDER BY q DESC LIMIT 5")->fetchAll();
$recent=$pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<div class="admin-layout">
<?php include __DIR__.'/../inc/admin_sidebar.php'; ?>
<div class="admin-content">
<div class="section__head"><h2>Дашборд</h2></div>

<div class="stat-grid">
  <div class="stat-card"><div class="label">Виторг сьогодні</div><div class="value"><?php echo money($today); ?> ₴</div></div>
  <div class="stat-card"><div class="label">За 7 днів</div><div class="value"><?php echo money($week); ?> ₴</div></div>
  <div class="stat-card"><div class="label">За 30 днів</div><div class="value"><?php echo money($month); ?> ₴</div></div>
  <div class="stat-card"><div class="label">Всього замовлень</div><div class="value"><?php echo $ordersCount; ?></div></div>
</div>

<div class="grid" style="grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px">
  <div class="card" style="padding:20px"><h3>Замовлення за статусами</h3>
  <?php foreach($byStatus as $s): ?>
    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border-soft)"><?php echo status_badge($s['status']); ?><strong><?php echo (int)$s['c']; ?></strong></div>
  <?php endforeach; ?>
  <?php if(!$byStatus): ?><div class="muted">Немає даних</div><?php endif; ?>
  </div>

  <div class="card" style="padding:20px"><h3>Топ-5 товарів</h3>
  <?php foreach($top as $t): ?>
    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft);font-size:14px">
      <span style="flex:1;padding-right:8px"><?php echo h($t['product_name']); ?></span>
      <span class="muted" style="white-space:nowrap"><?php echo (int)$t['q']; ?> шт · <?php echo money((float)$t['s']); ?> ₴</span>
    </div>
  <?php endforeach; ?>
  <?php if(!$top): ?><div class="muted">Поки що порожньо</div><?php endif; ?>
  </div>
</div>

<div class="card" style="padding:20px">
<h3>Останні замовлення</h3>
<div class="tableWrap" style="border:none;box-shadow:none"><table class="table">
<thead><tr><th>#</th><th>Дата</th><th>Клієнт</th><th>Сума</th><th>Статус</th><th></th></tr></thead><tbody>
<?php foreach($recent as $o): ?>
<tr><td><strong>#<?php echo (int)$o['id']; ?></strong></td><td><?php echo h($o['created_at']); ?></td>
<td><?php echo h($o['customer_name']); ?></td><td><strong><?php echo money((float)($o['total']??$o['price'])); ?> ₴</strong></td>
<td><?php echo status_badge($o['status']??'new'); ?></td>
<td><a class="btn sm primary" href="<?php echo h(base_url('admin/order_view.php?id='.(int)$o['id'])); ?>">Деталі</a></td></tr>
<?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="6" class="muted">Немає замовлень</td></tr><?php endif; ?>
</tbody></table></div>
</div>

</div></div>
<?php include __DIR__.'/../inc/footer.php'; ?>
