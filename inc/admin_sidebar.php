<?php $cur=basename($_SERVER['PHP_SELF']); ?>
<aside class="admin-sidebar">
  <h4>МЕНЮ</h4>
  <a href="<?php echo h(base_url('admin/dashboard.php')); ?>" class="<?php echo $cur==='dashboard.php'?'active':''; ?>">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v9H3z"/><path d="M14 3h7v5h-7z"/><path d="M14 12h7v9h-7z"/><path d="M3 16h7v5H3z"/></svg>
    Дашборд
  </a>
  <a href="<?php echo h(base_url('admin/products.php')); ?>" class="<?php echo in_array($cur,['products.php','product_form.php','product_new.php','product_edit.php','categories.php'])?'active':''; ?>">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7 12 3 4 7l8 4 8-4z"/><path d="M4 7v10l8 4 8-4V7"/><path d="m4 7 8 4 8-4"/></svg>
    Каталог
  </a>
  <a href="<?php echo h(base_url('admin/orders.php')); ?>" class="<?php echo in_array($cur,['orders.php','order_view.php'])?'active':''; ?>">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11V6a3 3 0 0 1 6 0v5"/><rect x="4" y="11" width="16" height="11" rx="2"/></svg>
    Замовлення
  </a>
  <h4 style="margin-top:16px">САЙТ</h4>
  <a href="<?php echo h(base_url('index.php')); ?>">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12 12 3l9 9"/><path d="M5 10v10h14V10"/></svg>
    На головну
  </a>
  <a href="<?php echo h(base_url('logout.php')); ?>">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    Вийти
  </a>
</aside>
