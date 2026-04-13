<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/csrf.php';
$pdo=db();
$token=trim($_GET['token']??$_POST['token']??'');
$err='';$ok=false;$valid=false;$row=null;
if($token!==''){
  $s=$pdo->prepare('SELECT * FROM password_resets WHERE token=:t AND used=0 AND expires_at>NOW() LIMIT 1');
  $s->execute([':t'=>$token]);
  $row=$s->fetch();
  $valid=(bool)$row;
}
if($_SERVER['REQUEST_METHOD']==='POST'&&$valid){
  csrf_check();
  $p1=$_POST['password']??'';
  $p2=$_POST['password2']??'';
  if(strlen($p1)<6){$err='Пароль має містити мінімум 6 символів.';}
  elseif($p1!==$p2){$err='Паролі не співпадають.';}
  else{
    $hash=password_hash($p1,PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE users SET password_hash=:p WHERE id=:i')->execute([':p'=>$hash,':i'=>(int)$row['user_id']]);
    $pdo->prepare('UPDATE password_resets SET used=1 WHERE id=:i')->execute([':i'=>(int)$row['id']]);
    $ok=true;
  }
}
include __DIR__.'/inc/header.php';
?>
<div class="auth-wrap"><div class="auth-card">
  <h1>Новий пароль</h1>
  <?php if(!$valid): ?>
    <div class="notice err">Посилання недійсне або застаріле.</div>
    <a class="btn primary" href="<?php echo h(base_url('forgot.php')); ?>" style="width:100%">Згенерувати нове</a>
  <?php elseif($ok): ?>
    <div class="notice ok">Пароль успішно змінено!</div>
    <a class="btn primary" href="<?php echo h(base_url('login.php')); ?>" style="width:100%">Увійти</a>
  <?php else: ?>
    <div class="sub">Придумайте новий пароль</div>
    <?php if($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>
    <form method="post">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="token" value="<?php echo h($token); ?>">
      <div class="field"><label>Новий пароль</label><input type="password" name="password" required minlength="6"></div>
      <div class="field"><label>Повторіть пароль</label><input type="password" name="password2" required minlength="6"></div>
      <div class="actions"><button class="btn primary" type="submit">Зберегти пароль</button></div>
    </form>
  <?php endif; ?>
</div></div>
<?php include __DIR__.'/inc/footer.php'; ?>
