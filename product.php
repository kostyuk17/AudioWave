<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/csrf.php';
$id=(int)($_GET['id']??0);
$s=db()->prepare('SELECT p.*,b.name brand_name,b.slug brand_slug FROM products p JOIN brands b ON b.id=p.brand_id WHERE p.id=:i');
$s->execute([':i'=>$id]);$p=$s->fetch();
if(!$p){header('Location: '.base_url('catalog.php'));exit;}
include __DIR__.'/inc/header.php';
$price=(float)$p['price'];
$disc=$p['discount_price']!==null?(float)$p['discount_price']:null;
$onSale=$disc!==null && $disc<$price;
$specsRaw=trim($p['specs']??'');
$specs=[];
if($specsRaw!==''){
  foreach(explode("\n",$specsRaw) as $line){
    $line=trim($line);if($line==='') continue;
    $parts=explode(':',$line,2);
    if(count($parts)===2) $specs[trim($parts[0])]=trim($parts[1]);
  }
}
if(!$specs){
  if(!empty($p['type']))         $specs['Тип']=$p['type'];
  if(!empty($p['connectivity'])) $specs['Підключення']=$p['connectivity'];
  if(!empty($p['color']))        $specs['Колір']=$p['color'];
  if(!empty($p['model']))        $specs['Модель']=$p['model'];
  $specs['Бренд']=$p['brand_name'];
}
$inStock=(int)($p['stock']??0)>0;
?>
<nav class="breadcrumbs">
  <a href="<?php echo h(base_url('index.php')); ?>">Головна</a>
  <span>/</span>
  <a href="<?php echo h(base_url('catalog.php')); ?>">Каталог</a>
  <span>/</span>
  <a href="<?php echo h(base_url('catalog.php?brand='.$p['brand_slug'])); ?>"><?php echo h($p['brand_name']); ?></a>
  <span>/</span>
  <span class="current"><?php echo h($p['name']); ?></span>
</nav>

<section class="product-page">
  <div class="product-page__gallery">
    <div class="gallery__main">
      <?php if($onSale): ?><span class="badge sale">−<?php echo (int)round((1-$disc/$price)*100); ?>%</span><?php endif; ?>
      <img src="<?php echo h(base_url('assets/img/products/'.$p['image'])); ?>" alt="<?php echo h($p['name']); ?>" id="mainImage">
    </div>
    <div class="gallery__thumbs">
      <?php for($i=0;$i<4;$i++): ?>
        <button class="thumb<?php echo $i===0?' active':''; ?>" type="button" aria-label="Фото <?php echo $i+1; ?>">
          <img src="<?php echo h(base_url('assets/img/products/'.$p['image'])); ?>" alt="">
        </button>
      <?php endfor; ?>
    </div>
  </div>

  <div class="product-page__info">
    <div class="info__brand"><?php echo h($p['brand_name']); ?> · <?php echo h($p['type']??'Навушники'); ?></div>
    <h1 class="info__title"><?php echo h($p['name']); ?></h1>

    <div class="info__rating">
      <span class="stars">★★★★★</span>
      <span class="muted">4.8 / 5 · 124 відгуки</span>
    </div>

    <div class="info__price-block">
      <?php if($onSale): ?>
        <span class="info__price"><?php echo money($disc); ?> ₴</span>
        <span class="info__price-old"><?php echo money($price); ?> ₴</span>
        <span class="info__save">економія <?php echo money($price-$disc); ?> ₴</span>
      <?php else: ?>
        <span class="info__price"><?php echo money($price); ?> ₴</span>
      <?php endif; ?>
    </div>

    <div class="info__stock <?php echo $inStock?'in':'out'; ?>">
      <?php if($inStock): ?>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        В наявності (<?php echo (int)$p['stock']; ?> шт)
      <?php else: ?>Немає в наявності<?php endif; ?>
    </div>

    <form method="post" action="<?php echo h(base_url('cart_add.php')); ?>" data-ajax-cart class="info__buy">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
      <div class="qty">
        <button type="button" class="qty__btn" data-qty="-1">−</button>
        <input type="number" name="qty" value="1" min="1" max="<?php echo (int)($p['stock']??99); ?>" id="qtyInput">
        <button type="button" class="qty__btn" data-qty="1">+</button>
      </div>
      <button class="btn primary btn-buy" type="submit" <?php echo $inStock?'':'disabled'; ?>>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
        Додати в кошик
      </button>
    </form>

    <div class="info__perks">
      <div class="perk"><strong>🚚 Доставка</strong><span class="muted">Нова Пошта · 1-2 дні</span></div>
      <div class="perk"><strong>↩ Повернення</strong><span class="muted">14 днів</span></div>
      <div class="perk"><strong>✓ Гарантія</strong><span class="muted">12 місяців</span></div>
    </div>
  </div>
</section>

<section class="product-details">
  <div class="details__col">
    <h2>Опис</h2>
    <div class="prose">
      <?php if(!empty($p['description'])): ?>
        <?php echo nl2br(h($p['description'])); ?>
      <?php elseif(!empty($p['short_desc'])): ?>
        <?php echo h($p['short_desc']); ?>
      <?php else: ?>
        <span class="muted">Опис буде додано згодом.</span>
      <?php endif; ?>
    </div>
  </div>
  <div class="details__col">
    <h2>Характеристики</h2>
    <table class="specs">
      <tbody>
        <?php foreach($specs as $k=>$v): ?>
          <tr><th><?php echo h($k); ?></th><td><?php echo h($v); ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<script>
(function(){
  var minus=document.querySelector('[data-qty="-1"]');
  var plus=document.querySelector('[data-qty="1"]');
  var inp=document.getElementById('qtyInput');
  if(minus&&plus&&inp){
    minus.addEventListener('click',function(){var v=parseInt(inp.value)||1;if(v>1)inp.value=v-1;});
    plus.addEventListener('click',function(){var v=parseInt(inp.value)||1;var m=parseInt(inp.max)||99;if(v<m)inp.value=v+1;});
  }
  document.querySelectorAll('.thumb').forEach(function(t){
    t.addEventListener('click',function(){
      document.querySelectorAll('.thumb').forEach(function(x){x.classList.remove('active');});
      t.classList.add('active');
    });
  });
})();
</script>

<?php include __DIR__.'/inc/footer.php'; ?>
