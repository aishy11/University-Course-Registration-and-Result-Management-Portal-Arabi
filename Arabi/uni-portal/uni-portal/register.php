<?php $pageTitle='Register'; require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $name=trim($_POST['name']); $email=trim($_POST['email']); $sid=trim($_POST['student_id']);
  $dept=trim($_POST['department']); $sem=(int)$_POST['semester']; $pw=$_POST['password'];
  if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$sid||strlen($pw)<6){
    flash('Fill all fields correctly (password min 6 chars).','error');
  } else {
    $c=$pdo->prepare("SELECT id FROM users WHERE email=? OR student_id=?"); $c->execute([$email,$sid]);
    if($c->fetch()) flash('Email or Student ID already registered.','error');
    else {
      $pdo->prepare("INSERT INTO users(student_id,name,email,password,department,semester) VALUES(?,?,?,?,?,?)")
          ->execute([$sid,$name,$email,password_hash($pw,PASSWORD_DEFAULT),$dept,$sem]);
      flash('Account created. Please login.'); redirect('/login.php');
    }
  }
}
include 'includes/header.php'; ?>
<div class="card form-box"><h2>Student Registration</h2>
<form method="post"><?= csrf_field() ?>
<label>Full Name</label><input name="name" required>
<label>Student ID</label><input name="student_id" required>
<label>Email</label><input type="email" name="email" required>
<label>Department</label><input name="department" value="CIS" required>
<label>Current Semester</label><input type="number" name="semester" min="1" max="12" value="1" required>
<label>Password</label><input type="password" name="password" required>
<button class="btn">Register</button></form></div>
<?php include 'includes/footer.php'; ?>
