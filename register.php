<?php
require_once __DIR__.'/inc/db.php';
require_once __DIR__.'/inc/csrf.php';
if(session_status()===PHP_SESSION_NONE)session_start();
$err='';$ok=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $username=trim($_POST['username']??'');
  $email=trim($_POST['email']??'');
  $password=$_POST['password']??'';
  $password2=$_POST['password2']??'';
  if($username===''||$password===''){$err='Логін та пароль обов`язкові.';}
  elseif(strlen($username)<3){$err='Логін мінімум 3 символи.';}
  elseif(strlen($password)<6){$err='Пароль мінімум 6 символів.';}
  elseif($password!==$password2){$err='Паролі не співпадають.';}
  elseif($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL)){$err='Невірний формат email.';}
  else{
    $pdo=db();
    $c=$pdo->prepare('SELECT id FROM users WHERE username=:u'.($email!==''?' OR email=:e':''));
    $params=[':u'=>$username];
    if($email!=='')$params[':e']=$email;
    $c->execute($params);
    if($c->fetch()){$err='Користувач з таким логіном або email вже існує.';}
    else{
      $hash=password_hash($password,PASSWORD_DEFAULT);
      $ins=$pdo->prepare("INSERT INTO users(username,email,password_hash,role) VALUES(:u,:e,:h,'customer')");
      $ins->execute([':u'=>$username,':e'=>$email!==''?$email:null,':h'=>$hash]);
      $_SESSION['user']=['id'=>(int)$pdo->lastInsertId(),'username'=>$username,'email'=>$email,'role'=>'customer'];
      header('Location: '.base_url('account.php'));exit;
    }
  }
}
include __DIR__.'/inc/header.php';
?>
<div class="auth-wrap"><div class="auth-card">
  <h1>Реєстрація</h1>
  <div class="sub">Створіть акаунт, щоб переглядати свої замовлення</div>
  <?php if($err): ?><div class="notice err"><?php echo h($err); ?></div><?php endif; ?>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="field"><label>Логін *</label><input name="username" required autofocus value="<?php echo h($_POST['username']??''); ?>"></div>
    <div class="field"><label>Email (необов'язково)</label><input type="email" name="email" placeholder="name@email.com" value="<?php echo h($_POST['email']??''); ?>"></div>
    <div class="field"><label>Пароль *</label><input type="password" name="password" required minlength="6"></div>
    <div class="field"><label>Повторіть пароль *</label><input type="password" name="password2" required minlength="6"></div>
    <div class="actions">
      <button class="btn primary" type="submit">Створити акаунт</button>
      <a class="btn secondary" href="<?php echo h(base_url('login.php')); ?>">Вже маю акаунт</a>
    </div>
  </form>
</div></div>
<?php include __DIR__.'/inc/footer.php'; ?>
