<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/csrf.php';
if(session_status()===PHP_SESSION_NONE)session_start();
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $u=trim($_POST['username']??'');
  $p=$_POST['password']??'';
  if($u===''||$p===''){$err='Заповніть всі поля.';}
  else{
    $s=db()->prepare('SELECT * FROM users WHERE username=:u OR email=:e LIMIT 1');
    $s->execute([':u'=>$u, ':e'=>$u]);
    $user=$s->fetch();
    if($user && password_verify($p,$user['password_hash'])){
      $_SESSION['user']=['id'=>(int)$user['id'],'username'=>$user['username'],'email'=>$user['email']??'','role'=>$user['role']];
      header('Location: '.base_url($user['role']==='admin'?'admin/dashboard.php':'account.php'));exit;
    }
    $err='Невірний логін або пароль.';
  }
}
include __DIR__.'/inc/header.php';
?>
<div class="auth-wrap"><div class="auth-card">
  <h1>Вхід в AudioWave</h1>
  <div class="sub">Увійдіть до свого акаунту</div>
  <?php if($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="field"><label>Логін або email</label><input name="username" required autofocus></div>
    <div class="field"><label>Пароль</label><input type="password" name="password" required></div>
    <div class="actions">
      <button class="btn primary" type="submit">Увійти</button>
      <a class="btn secondary" href="<?php echo h(base_url('register.php')); ?>">Створити акаунт</a>
    </div>
    <div class="links">
      <a href="<?php echo h(base_url('forgot.php')); ?>">Забули пароль?</a>
      <a href="<?php echo h(base_url('index.php')); ?>">На головну</a>
    </div>
  </form>
</div></div>
<?php include __DIR__.'/inc/footer.php'; ?>
