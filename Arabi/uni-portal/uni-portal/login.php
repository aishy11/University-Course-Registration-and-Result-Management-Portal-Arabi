<?php $pageTitle='Login'; require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $s=$pdo->prepare("SELECT * FROM users WHERE email=?"); $s->execute([trim($_POST['email'])]);
  $u=$s->fetch();
  if($u && password_verify($_POST['password'],$u['password'])){
    session_regenerate_id(true);
    unset($u['password']); $_SESSION['user']=$u;
    redirect($u['role']==='admin' ? '/admin/index.php' : '/courses.php');
  }
  flash('Invalid email or password.','error');
}
include 'includes/header.php'; ?>
<div class="card form-box"><h2>Login</h2>
<form method="post"><?= csrf_field() ?>
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<button class="btn">Login</button></form></div>
<?php include 'includes/footer.php'; ?>
