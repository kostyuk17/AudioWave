<?php
if (!function_exists('render_scroller')) {

function render_scroller(array $items, bool $forceSale=false): string {
  ob_start(); ?>
  <div class="products">
    <?php foreach ($items as $p): ?>
      <?php
        $price = (float)$p['price'];
        $disc  = ($p['discount_price'] !== null) ? (float)$p['discount_price'] : null;
        $onSale = ($forceSale || ($disc !== null && $disc < $price));
        $final = $onSale ? $disc : $price;
      ?>
      <article class="card product-tile">
        <div class="img">
          <?php if ($onSale): ?>
            <span class="badge sale">Знижка</span>
          <?php endif; ?>

          <a href="<?php echo h(base_url('product.php?id='.(int)$p['id'])); ?>">
            <img
              src="<?php echo h(base_url('assets/img/products/'.$p['image'])); ?>"
              alt="<?php echo h($p['name']); ?>"
              loading="lazy"
            >
          </a>
        </div>

        <div class="body">
          <div class="meta">
            <span><?php echo h($p['brand_name']); ?></span>
            <span><?php echo h($p['type']); ?></span>
          </div>

          <div class="name">
            <a href="<?php echo h(base_url('product.php?id='.(int)$p['id'])); ?>">
              <?php echo h($p['name']); ?>
            </a>
          </div>

          <div class="price">
            <span class="new"><?php echo money($final); ?> ₴</span>
            <?php if ($onSale): ?>
              <span class="old"><?php echo money($price); ?> ₴</span>
            <?php endif; ?>
          </div>

          <form method="post" action="<?php echo h(base_url('cart_add.php')); ?>" data-ajax-cart style="display:inline">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
            <input type="hidden" name="qty" value="1">
            <button class="btn" type="submit">В кошик</button>
          </form>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php
  return ob_get_clean();
}

} // function_exists
