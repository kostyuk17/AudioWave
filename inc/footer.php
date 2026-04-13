<?php
require_once __DIR__ . '/db.php';
$brands = db()->query('SELECT id, name, slug FROM brands ORDER BY name')->fetchAll();
?>
</main>
<footer class="footer">
  <div class="footer__grid container">
    <div>
      <h4>Каталог</h4>
      <ul>
        <li><a href="<?php echo h(base_url('catalog.php')); ?>">Всі бренди</a></li>
        <?php foreach ($brands as $b): ?>
          <li><a href="<?php echo h(base_url('catalog.php?brand=' . $b['slug'])); ?>"><?php echo h($b['name']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Контакти</h4>
      <ul>
        <li>Email: <a href="mailto:oleksandr.kostyuk@kpk-lp.com.ua">oleksandr.kostyuk@kpk-lp.com.ua</a></li>
        <li>Тел: +38 (068) 123-45-67</li>
        <li>Адреса: м. Коломия, вул. Січових Стрільців, 14</li>
      </ul>
    </div>
    <div>
      <h4>Про AudioWave</h4>
      <p>
        Підбір навушників під музику, ігри та роботу. Швидке оформлення замовлення і зручна доставка.
      </p>
    </div>
  </div>
  <div class="footer__bottom">
    <span>© <?php echo date('Y'); ?> AudioWave</span>
  </div>
</footer>
</body>
</html>
