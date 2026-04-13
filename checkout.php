<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/cart.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/csrf.php';
include __DIR__ . '/inc/header.php';

$pdo  = db();
$cart = cart_items();
if (!$cart) {
  echo '<div class="notice">Кошик порожній.</div>';
  echo '<a class="btn primary" href="'.h(base_url('catalog.php')).'">Перейти в каталог</a>';
  include __DIR__ . '/inc/footer.php';
  exit;
}

// Завантажуємо товари
$ids = array_keys($cart);
$in  = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT p.*, b.name AS brand_name FROM products p JOIN brands b ON b.id=p.brand_id WHERE p.id IN ($in)");
$stmt->execute($ids);
$byId = [];
foreach ($stmt->fetchAll() as $r) $byId[(int)$r['id']] = $r;

$items = [];
$total = 0.0;
foreach ($cart as $pid => $qty) {
  $p = $byId[(int)$pid] ?? null;
  if (!$p) continue;
  $price = (float)$p['price'];
  $disc  = $p['discount_price'] !== null ? (float)$p['discount_price'] : null;
  $unit  = ($disc !== null && $disc < $price) ? $disc : $price;
  $line  = $unit * (int)$qty;
  $total += $line;
  $items[] = ['p'=>$p, 'qty'=>(int)$qty, 'unit'=>$unit, 'line'=>$line];
}

$err = ''; $ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $name     = trim($_POST['customer_name'] ?? '');
  $phone    = trim($_POST['phone'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $city     = trim($_POST['city'] ?? '');
  $address  = trim($_POST['address'] ?? '');
  $notes    = trim($_POST['notes'] ?? '');
  $payment  = trim($_POST['payment'] ?? '');
  $delivery = trim($_POST['delivery'] ?? '');

  // Серверна валідація
  if ($name === '' || $phone === '' || $email === '' || $city === '' || $address === '') {
    $err = 'Будь ласка, заповніть обов`язкові поля.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = 'Невірний формат email.';
  } elseif (!preg_match('/^[\d\+\-\(\)\s]{7,20}$/', $phone)) {
    $err = 'Невірний формат телефону.';
  } else {
    try {
      $pdo->beginTransaction();

      // 1) Створюємо одне замовлення
      $insOrder = $pdo->prepare(
        'INSERT INTO orders
          (product_id, product_name, price, total, customer_name, phone, email, city, address, delivery, payment, notes, status, created_at)
         VALUES (NULL, :pn, :p, :total, :cn, :ph, :em, :ci, :ad, :dl, :py, :nt, "new", NOW())'
      );
      $insOrder->execute([
        ':pn'=> 'Замовлення (' . count($items) . ' поз.)',
        ':p' => $total,
        ':total' => $total,
        ':cn'=> $name, ':ph'=> $phone, ':em'=> $email,
        ':ci'=> $city, ':ad'=> $address,
        ':dl'=> $delivery, ':py'=> $payment, ':nt'=> $notes,
      ]);
      $orderId = (int)$pdo->lastInsertId();

      // 2) Позиції замовлення
      $insItem = $pdo->prepare(
        'INSERT INTO order_items (order_id, product_id, product_name, unit_price, qty, line_total)
         VALUES (:oid, :pid, :pn, :u, :q, :lt)'
      );
      foreach ($items as $it) {
        $p = $it['p'];
        $insItem->execute([
          ':oid'=> $orderId,
          ':pid'=> (int)$p['id'],
          ':pn' => $p['brand_name'].' '.$p['name'],
          ':u'  => $it['unit'],
          ':q'  => $it['qty'],
          ':lt' => $it['line'],
        ]);
      }

      $pdo->commit();
      if (is_customer() && empty($_SESSION['user']['email']) && filter_var($email,FILTER_VALIDATE_EMAIL)) {
        try {
          $upd = $pdo->prepare('UPDATE users SET email=:e WHERE id=:i AND (email IS NULL OR email="")');
          $upd->execute([':e'=>$email, ':i'=>(int)$_SESSION['user']['id']]);
          $_SESSION['user']['email'] = $email;
        } catch (Throwable $e) { error_log('email autosave: '.$e->getMessage()); }
      }
      cart_clear();
      $ok = true;
    } catch (Throwable $e) {
      $pdo->rollBack();
      error_log('[checkout] ' . $e->getMessage());
      $err = 'Не вдалося оформити замовлення. Спробуйте пізніше.';
    }
  }
}

$prefillEmail = is_customer() ? ($_SESSION['user']['email'] ?? '') : '';
?>
<section class="section">
  <div class="section__head">
    <h2>Оформлення замовлення</h2>
    <div class="muted">Товарів: <?php echo count($items); ?> • Разом: <?php echo money($total); ?> ₴</div>
  </div>
  <?php if ($ok): ?>
    <div class="notice ok">Дякуємо! Замовлення оформлено. Ми зв'яжемося з вами найближчим часом.</div>
    <a class="btn primary" href="<?php echo h(base_url(is_customer()?'account.php':'index.php')); ?>">Продовжити</a>
  <?php else: ?>
    <?php if ($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>
    <div class="grid">
      <div class="card form">
        <form method="post">
          <?php echo csrf_field(); ?>
          <div class="row">
            <div><label>Ім'я та прізвище *</label><input name="customer_name" required value="<?php echo h($_POST['customer_name'] ?? ''); ?>"/></div>
            <div><label>Телефон *</label><input name="phone" required value="<?php echo h($_POST['phone'] ?? ''); ?>"/></div>
          </div>
          <div style="margin-top:12px"><label>Email *</label><input type="email" name="email" required value="<?php echo h($_POST['email'] ?? $prefillEmail); ?>"/></div>
          <div class="row" style="margin-top:12px">
            <div><label>Місто *</label><input name="city" required value="<?php echo h($_POST['city'] ?? ''); ?>"/></div>
            <div><label>Спосіб доставки</label>
              <select name="delivery">
                <option>Нова Пошта</option><option>Укрпошта</option><option>Самовивіз</option>
              </select>
            </div>
          </div>
          <div style="margin-top:12px"><label>Адреса *</label><input name="address" required value="<?php echo h($_POST['address'] ?? ''); ?>"/></div>
          <div class="row" style="margin-top:12px">
            <div><label>Оплата</label>
              <select name="payment"><option>Картою онлайн</option><option>Накладений платіж</option></select>
            </div>
            <div><label>Коментар</label><input name="notes" value="<?php echo h($_POST['notes'] ?? ''); ?>"/></div>
          </div>
          <div style="margin-top:16px"><button class="btn primary" type="submit">Підтвердити замовлення</button></div>
        </form>
      </div>
    </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/inc/footer.php'; ?>
