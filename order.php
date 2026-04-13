<?php
require_once __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';
$pdo = db();
$productId = (int)($_GET['product_id'] ?? $_POST['product_id'] ?? 0);

// Load product
$stmt = $pdo->prepare('SELECT p.*, b.name AS brand_name FROM products p JOIN brands b ON b.id=p.brand_id WHERE p.id=:id');
$stmt->execute([':id' => $productId]);
$p = $stmt->fetch();
if (!$p) {
  echo '<div class="notice err">Товар не знайдено.</div>';
  include __DIR__ . '/inc/footer.php';
  exit;
}

$ok = false; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['customer_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $city = trim($_POST['city'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $notes = trim($_POST['notes'] ?? '');
  $payment = trim($_POST['payment'] ?? '');
  $delivery = trim($_POST['delivery'] ?? '');

  if ($name === '' || $phone === '' || $city === '' || $address === '') {
    $err = 'Будь ласка, заповніть обов\'язкові поля.';
  } else {
    $price = (float)$p['price'];
    $disc = $p['discount_price'] !== null ? (float)$p['discount_price'] : null;
    $final = ($disc !== null && $disc < $price) ? $disc : $price;

    $ins = $pdo->prepare('INSERT INTO orders (product_id, product_name, price, customer_name, phone, email, city, address, delivery, payment, notes, created_at) VALUES (:product_id,:product_name,:price,:customer_name,:phone,:email,:city,:address,:delivery,:payment,:notes,NOW())');
    $ins->execute([
      ':product_id' => $productId,
      ':product_name' => $p['brand_name'] . ' ' . $p['name'],
      ':price' => $final,
      ':customer_name' => $name,
      ':phone' => $phone,
      ':email' => $email,
      ':city' => $city,
      ':address' => $address,
      ':delivery' => $delivery,
      ':payment' => $payment,
      ':notes' => $notes,
    ]);
    $ok = true;
  }
}

$price = (float)$p['price'];
$disc = $p['discount_price'] !== null ? (float)$p['discount_price'] : null;
$final = ($disc !== null && $disc < $price) ? $disc : $price;
?>

<section class="section">
  <a class="link" href="<?php echo h(base_url('product.php?id=' . (int)$p['id'])); ?>">← Назад до товару</a>
  <div class="section__head">
    <h2>Оформлення замовлення</h2>
    <div class="muted">Товар: <?php echo h($p['brand_name'] . ' ' . $p['name']); ?> — <strong><?php echo money($final); ?> ₴</strong></div>
  </div>

  <?php if ($ok): ?>
    <div class="notice ok">
      Замовлення прийнято! Менеджер зв\'яжеться з вами найближчим часом.
      <div style="margin-top:10px"><a class="btn" href="<?php echo h(base_url('catalog.php')); ?>">Повернутися в каталог</a></div>
    </div>
  <?php else: ?>
    <?php if ($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>

    <form class="form" method="post" action="<?php echo h(base_url('order.php')); ?>">
      <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>"/>

      <div class="row">
        <div>
          <label>ПІБ *</label>
          <input name="customer_name" required value="<?php echo h($_POST['customer_name'] ?? ''); ?>"/>
        </div>
        <div>
          <label>Телефон *</label>
          <input name="phone" required placeholder="+380..." value="<?php echo h($_POST['phone'] ?? ''); ?>"/>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Email</label>
          <input type="email" name="email" value="<?php echo h($_POST['email'] ?? ''); ?>"/>
        </div>
        <div>
          <label>Спосіб доставки</label>
          <select name="delivery">
            <?php $v = $_POST['delivery'] ?? 'Нова Пошта'; ?>
            <option <?php echo ($v==='Нова Пошта'?'selected':''); ?>>Нова Пошта</option>
            <option <?php echo ($v==='Укрпошта'?'selected':''); ?>>Укрпошта</option>
            <option <?php echo ($v==='Самовивіз'?'selected':''); ?>>Самовивіз</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Місто *</label>
          <input name="city" required value="<?php echo h($_POST['city'] ?? ''); ?>"/>
        </div>
        <div>
          <label>Оплата</label>
          <?php $pmt = $_POST['payment'] ?? 'Післяплата'; ?>
          <select name="payment">
            <option <?php echo ($pmt==='Післяплата'?'selected':''); ?>>Післяплата</option>
            <option <?php echo ($pmt==='Карта'?'selected':''); ?>>Карта</option>
            <option <?php echo ($pmt==='Оплата частинами'?'selected':''); ?>>Оплата частинами</option>
          </select>
        </div>
      </div>

      <div>
        <label>Адреса/відділення *</label>
        <input name="address" required placeholder="Напр. НП №12, або вулиця, будинок" value="<?php echo h($_POST['address'] ?? ''); ?>"/>
      </div>

      <div>
        <label>Коментар</label>
        <textarea name="notes"><?php echo h($_POST['notes'] ?? ''); ?></textarea>
      </div>

      <div class="actions">
        <button class="btn" type="submit">Підтвердити замовлення</button>
        <a class="btn secondary" href="<?php echo h(base_url('catalog.php')); ?>">Відмінити</a>
      </div>
    </form>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
