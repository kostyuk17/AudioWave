<?php
require_once __DIR__ . '/inc/db.php';
include __DIR__ . '/inc/header.php';

$pdo = db();
$new  = $pdo->query('SELECT p.*, b.name AS brand_name, b.slug AS brand_slug FROM products p JOIN brands b ON b.id=p.brand_id ORDER BY p.id DESC LIMIT 8')->fetchAll();
$sale = $pdo->query('SELECT p.*, b.name AS brand_name, b.slug AS brand_slug FROM products p JOIN brands b ON b.id=p.brand_id WHERE p.discount_price IS NOT NULL AND p.discount_price < p.price ORDER BY p.id DESC LIMIT 8')->fetchAll();
?>

<section class="hero">
  <div class="hero__inner">
    <div class="hero__badge">AudioWave — магазин навушників</div>
    <h1>Звук, який хочеться слухати</h1>
    <p>Підбір навушників за брендом, ціною та призначенням. Новинки, знижки та швидке оформлення замовлення.</p>
    <div class="hero__actions">
      <a class="btn primary" href="<?php echo h(base_url('catalog.php')); ?>">Перейти в каталог</a>
      <a class="btn secondary" href="<?php echo h(base_url('about.php')); ?>">Дізнатися більше</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2>Новинки</h2>
    <div class="home-nav">
      <button type="button" class="slider-arrow" data-target="slider-new" data-dir="-1" aria-label="Назад">‹</button>
      <button type="button" class="slider-arrow" data-target="slider-new" data-dir="1" aria-label="Вперед">›</button>
      <a class="link" href="<?php echo h(base_url('catalog.php?sort=new')); ?>">Всі новинки →</a>
    </div>
  </div>
  <div class="home-slider" id="slider-new">
    <?php require_once __DIR__ . '/inc/scroller.php'; echo render_scroller($new); ?>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2>Розпродаж</h2>
    <div class="home-nav">
      <button type="button" class="slider-arrow" data-target="slider-sale" data-dir="-1" aria-label="Назад">‹</button>
      <button type="button" class="slider-arrow" data-target="slider-sale" data-dir="1" aria-label="Вперед">›</button>
      <a class="link" href="<?php echo h(base_url('catalog.php?sale=1')); ?>">Див. всі знижки →</a>
    </div>
  </div>
  <?php if ($sale): ?>
  <div class="home-slider" id="slider-sale">
    <?php echo render_scroller($sale, true); ?>
  </div>
  <?php else: ?>
    <div class="notice">Зараз товарів зі знижкою немає.</div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
