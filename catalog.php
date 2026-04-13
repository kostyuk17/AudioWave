<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/csrf.php';
include __DIR__.'/inc/header.php';
$pdo=db();
$q=trim($_GET['q']??'');
$brandSlug=trim($_GET['brand']??'');
$sale=(int)($_GET['sale']??0);
$min=trim($_GET['min']??'');
$max=trim($_GET['max']??'');
$sort=trim($_GET['sort']??'');
$brandsSel=(array)($_GET['brands']??[]);
$catsSel=array_map('intval',(array)($_GET['cats']??[]));
$page=max(1,(int)($_GET['page']??1));
$perPage=12;
$offset=($page-1)*$perPage;

$brands=$pdo->query('SELECT id,name,slug FROM brands ORDER BY name')->fetchAll();
$cats=$pdo->query('SELECT id,name,slug FROM categories ORDER BY name')->fetchAll();

$where=[];$params=[];
if($q!==''){$where[]='(p.name LIKE :q1 OR p.model LIKE :q2)';$params['q1']='%'.$q.'%';$params['q2']='%'.$q.'%';}
if($brandSlug!==''){$where[]='b.slug=:brand';$params['brand']=$brandSlug;}
if($brandsSel){$ph=[];foreach($brandsSel as $i=>$v){$k='bs'.$i;$ph[]=':'.$k;$params[$k]=$v;}$where[]='b.slug IN ('.implode(',',$ph).')';}
if($catsSel){$ph=[];foreach($catsSel as $i=>$v){$k='cs'.$i;$ph[]=':'.$k;$params[$k]=$v;}$where[]='p.category_id IN ('.implode(',',$ph).')';}
if($sale===1){$where[]='(p.discount_price IS NOT NULL AND p.discount_price<p.price)';}
if($min!==''&&is_numeric($min)){$where[]='(COALESCE(p.discount_price,p.price)>=:min)';$params['min']=(float)$min;}
if($max!==''&&is_numeric($max)){$where[]='(COALESCE(p.discount_price,p.price)<=:max)';$params['max']=(float)$max;}

$orderBy='p.created_at DESC';
if($sort==='price_asc')$orderBy='COALESCE(p.discount_price,p.price) ASC';
if($sort==='price_desc')$orderBy='COALESCE(p.discount_price,p.price) DESC';
if($sort==='name')$orderBy='p.name ASC';

$base='FROM products p JOIN brands b ON b.id=p.brand_id';
$ws=$where?(' WHERE '.implode(' AND ',$where)):'';

$cnt=$pdo->prepare('SELECT COUNT(*) '.$base.$ws);$cnt->execute($params);
$total=(int)$cnt->fetchColumn();
$pages=max(1,(int)ceil($total/$perPage));
if($page>$pages){$page=$pages;$offset=($page-1)*$perPage;}

$sql='SELECT p.*,b.name brand_name,b.slug brand_slug '.$base.$ws.' ORDER BY '.$orderBy.' LIMIT :lim OFFSET :off';
$st=$pdo->prepare($sql);
foreach($params as $k=>$v)$st->bindValue($k,$v);
$st->bindValue(':lim',$perPage,PDO::PARAM_INT);
$st->bindValue(':off',$offset,PDO::PARAM_INT);
$st->execute();
$products=$st->fetchAll();

function pagelink(int $p):string{$qs=$_GET;$qs['page']=$p;return '?'.http_build_query($qs);}
?>
<section class="section">
<div class="section__head"><h2>Каталог навушників</h2></div>

<div class="catalog-layout">
  <aside class="catalog-sidebar">
    <form id="filters" method="get" action="<?php echo h(base_url('catalog.php')); ?>" class="filters" style="all:unset">
      <?php if($q!==''): ?><input type="hidden" name="q" value="<?php echo h($q); ?>"><?php endif; ?>
      <input type="hidden" name="sort" value="<?php echo h($sort); ?>" id="sortField">

      <div class="group">
        <h3>Бренди</h3>
        <div class="checks">
        <?php foreach($brands as $b): ?>
          <label class="chk"><input type="checkbox" name="brands[]" value="<?php echo h($b['slug']); ?>" <?php echo in_array($b['slug'],$brandsSel,true)?'checked':''; ?>><?php echo h($b['name']); ?></label>
        <?php endforeach; ?>
        </div>
      </div>

      <div class="group">
        <h3>Категорії</h3>
        <div class="checks">
        <?php foreach($cats as $c): ?>
          <label class="chk"><input type="checkbox" name="cats[]" value="<?php echo (int)$c['id']; ?>" <?php echo in_array((int)$c['id'],$catsSel,true)?'checked':''; ?>><?php echo h($c['name']); ?></label>
        <?php endforeach; ?>
        </div>
      </div>

      <div class="group">
        <h3>Ціна, ₴</h3>
        <div class="price-row">
          <input type="number" name="min" value="<?php echo h($min); ?>" placeholder="від">
          <input type="number" name="max" value="<?php echo h($max); ?>" placeholder="до">
        </div>
      </div>

      <div class="group">
        <h3>Знижки</h3>
        <label class="chk"><input type="checkbox" name="sale" value="1" <?php echo $sale===1?'checked':''; ?>>Тільки зі знижкою</label>
      </div>

      <a class="btn secondary reset-btn" href="<?php echo h(base_url('catalog.php')); ?>">Скинути фільтри</a>
    </form>
  </aside>

  <div class="catalog-main">
    <div class="catalog-toolbar">
      <div class="count">Знайдено: <strong><?php echo $total; ?></strong> · Сторінка <?php echo $page; ?> з <?php echo $pages; ?></div>
      <select class="sort-select" id="sortSelect">
        <option value="new" <?php echo($sort===''||$sort==='new')?'selected':''; ?>>Спочатку нові</option>
        <option value="price_asc" <?php echo $sort==='price_asc'?'selected':''; ?>>Спочатку дешевші</option>
        <option value="price_desc" <?php echo $sort==='price_desc'?'selected':''; ?>>Спочатку дорожчі</option>
        <option value="name" <?php echo $sort==='name'?'selected':''; ?>>За назвою А→Я</option>
      </select>
    </div>

    <div class="products">
    <?php if(!$products): ?><div class="notice">Нічого не знайдено.</div><?php endif; ?>
    <?php foreach($products as $p):
      $price=(float)$p['price'];
      $disc=$p['discount_price']!==null?(float)$p['discount_price']:null;
      $onSale=$disc!==null && $disc<$price; ?>
      <article class="card product-tile">
        <div class="img">
          <?php if($onSale): ?><span class="badge sale">Знижка</span><?php endif; ?>
          <a href="<?php echo h(base_url('product.php?id='.(int)$p['id'])); ?>"><img src="<?php echo h(base_url('assets/img/products/'.$p['image'])); ?>" alt="<?php echo h($p['name']); ?>"></a>
        </div>
        <div class="body">
          <div class="meta"><span><?php echo h($p['brand_name']); ?></span><span><?php echo h($p['type']); ?></span></div>
          <div class="name"><a href="<?php echo h(base_url('product.php?id='.(int)$p['id'])); ?>"><?php echo h($p['name']); ?></a></div>
          <div class="price">
            <?php if($onSale): ?><span class="new"><?php echo money($disc); ?> ₴</span><span class="old"><?php echo money($price); ?> ₴</span>
            <?php else: ?><span class="new"><?php echo money($price); ?> ₴</span><?php endif; ?>
          </div>
          <div class="actions">
            <form method="post" action="<?php echo h(base_url('cart_add.php')); ?>" data-ajax-cart style="display:inline;flex:1">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
              <input type="hidden" name="qty" value="1">
              <button class="btn" type="submit">В кошик</button>
            </form>
            <a class="btn primary" href="<?php echo h(base_url('product.php?id='.(int)$p['id'])); ?>">Деталі</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    </div>

    <?php if($pages>1): ?>
    <nav class="pagination">
      <?php if($page>1): ?><a class="btn secondary" href="<?php echo h(pagelink($page-1)); ?>">←</a><?php endif; ?>
      <?php for($i=1;$i<=$pages;$i++): ?><a class="btn <?php echo $i===$page?'primary':'secondary'; ?>" href="<?php echo h(pagelink($i)); ?>"><?php echo $i; ?></a><?php endfor; ?>
      <?php if($page<$pages): ?><a class="btn secondary" href="<?php echo h(pagelink($page+1)); ?>">→</a><?php endif; ?>
    </nav>
    <?php endif; ?>
  </div>
</div>
</section>

<script>
(function(){
  var sel=document.getElementById('sortSelect');
  var f=document.getElementById('filters');
  if(sel&&f){
    sel.addEventListener('change',function(){
      document.getElementById('sortField').value=sel.value;
      f.submit();
    });
  }
})();
</script>
<?php include __DIR__.'/inc/footer.php'; ?>
