<?php $pageTitle='Profile'; require_once 'includes/functions.php'; require_login();
$id=$_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $pdo->prepare("UPDATE users SET name=?,department=?,semester=? WHERE id=?")->execute([trim($_POST['name']),trim($_POST['department']),(int)$_POST['semester'],$id]);
  if(strlen($_POST['password'])>=6) $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($_POST['password'],PASSWORD_DEFAULT),$id]);
  $s=$pdo->prepare("SELECT * FROM users WHERE id=?"); $s->execute([$id]); $u=$s->fetch(); unset($u['password']); $_SESSION['user']=$u;
  flash('Profile updated.'); redirect('/profile.php');
}
$u=$_SESSION['user'];
include 'includes/header.php'; ?>
<div class="card form-box"><h2>My Profile</h2>
<p>Student ID: <b><?= e($u['student_id']) ?></b><br>Email: <?= e($u['email']) ?></p>
<form method="post"><?= csrf_field() ?>
<label>Name</label><input name="name" value="<?= e($u['name']) ?>" required>
<label>Department</label><input name="department" value="<?= e($u['department']) ?>" required>
<label>Semester</label><input type="number" name="semester" value="<?= e($u['semester']) ?>" min="1" max="12">
<label>New Password (optional)</label><input type="password" name="password">
<button class="btn">Save</button></form></div>
<?php include 'includes/footer.php'; ?>
