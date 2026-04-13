<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/cart.php';
require_once __DIR__ . '/inc/csrf.php';
include __DIR__ . '/inc/header.php';

$pdo = db();
$cart = cart_items();
$items = []; $total = 0.0;
if ($cart) {
  $ids = array_keys($cart);
  $in = implode(',', array_fill(0, count($ids), '?'));
  $stmt = $pdo->prepare("SELECT p.*, b.name AS brand_name FROM products p JOIN brands b ON b.id=p.brand_id WHERE p.id IN ($in)");
  $stmt->execute($ids);
  $byId = [];
  foreach ($stmt->fetchAll() as $r) $byId[(int)$r['id']] = $r;
  foreach ($cart as $pid=>$qty) {
    $p = $byId[(int)$pid] ?? null;
    if (!$p) continue;
    $price=(float)$p['price'];
    $disc=$p['discount_price']!==null?(float)$p['discount_price']:null;
    $unit=($disc!==null && $disc<$price)?$disc:$price;
    $line=$unit*(int)$qty;
    $total+=$line;
    $items[]=['p'=>$p,'qty'=>(int)$qty,'unit'=>$unit,'line'=>$line];
  }
}
?>
<section class="section">
  <div class="section__head"><h2>Кошик</h2><div class="muted">Разом: <?php echo money($total); ?> ₴</div></div>
  <?php if (!$items): ?>
    <div class="notice">Кошик порожній.</div>
    <a class="btn primary" href="<?php echo h(base_url('catalog.php')); ?>">Перейти в каталог</a>
  <?php else: ?>
    <div class="tableWrap"><table class="table">
      <thead><tr><th>Товар</th><th>Ціна</th><th>К-сть</th><th>Сума</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): $p=$it['p']; ?>
          <tr>
            <td><?php echo h($p['brand_name'].' '.$p['name']); ?></td>
            <td><?php echo money($it['unit']); ?> ₴</td>
            <td><?php echo (int)$it['qty']; ?></td>
            <td><?php echo money($it['line']); ?> ₴</td>
            <td>
              <form method="post" action="<?php echo h(base_url('cart_remove.php')); ?>" style="display:inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                <button class="btn secondary" type="submit">Видалити</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <div style="display:flex;gap:12px;margin-top:16px">
      <form method="post" action="<?php echo h(base_url('cart_clear.php')); ?>">
        <?php echo csrf_field(); ?>
        <button class="btn secondary" type="submit">Очистити кошик</button>
      </form>
      <a class="btn primary" href="<?php echo h(base_url('checkout.php')); ?>">Оформити замовлення</a>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
