<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/csrf.php';
$msg='';$err='';$resetUrl='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $login=trim($_POST['login']??'');
  if($login===''){$err='Введіть email або логін.';}
  else{
    $pdo=db();
    $s=$pdo->prepare('SELECT id,email FROM users WHERE email=:e OR username=:u LIMIT 1');
    $s->execute([':e'=>$login, ':u'=>$login]);
    $u=$s->fetch();
    if(!$u){
      $msg='Якщо акаунт існує, посилання згенероване нижче.';
    }elseif(empty($u['email'])){
      $err='До цього акаунта не прив\'язана електронна пошта. Відновлення неможливе.';
    }else{
      $token=bin2hex(random_bytes(32));
      $expires=date('Y-m-d H:i:s',time()+3600);
      $pdo->prepare('INSERT INTO password_resets(user_id,token,expires_at) VALUES(:u,:t,:e)')->execute([':u'=>(int)$u['id'],':t'=>$token,':e'=>$expires]);
      $resetUrl=base_url('reset.php?token='.$token);
      $msg='Посилання згенероване (демо-режим — без реальної відправки email).';
    }
  }
}
include __DIR__.'/inc/header.php';
?>
<div class="auth-wrap"><div class="auth-card">
  <h1>Відновлення пароля</h1>
  <div class="sub">Введіть email або логін — згенеруємо посилання</div>
  <?php if($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>
  <?php if($msg): ?><div class="notice ok"><?php echo h($msg); ?></div><?php endif; ?>
  <?php if($resetUrl): ?>
    <div class="notice" style="background:var(--primary-soft);border-color:#93c5fd;color:#1e40af;word-break:break-all">
      <strong>Демо-режим:</strong> зазвичай посилання надсилається на email.<br><br>
      <a href="<?php echo h($resetUrl); ?>" style="color:#1d4ed8;font-weight:600"><?php echo h($resetUrl); ?></a>
    </div>
  <?php endif; ?>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="field"><label>Email або логін</label><input name="login" required autofocus></div>
    <div class="actions">
      <button class="btn primary" type="submit">Згенерувати посилання</button>
      <a class="btn secondary" href="<?php echo h(base_url('login.php')); ?>">← Назад до входу</a>
    </div>
  </form>
</div></div>
<?php include __DIR__.'/inc/footer.php'; ?>
