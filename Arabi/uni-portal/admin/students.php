<?php $pageTitle='Students'; require_once '../includes/functions.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $pdo->prepare("DELETE FROM users WHERE id=? AND role='student'")->execute([(int)$_POST['id']]);
  flash('Student removed.'); redirect('students.php');
}
$rows=$pdo->query("SELECT u.*,(SELECT COUNT(*) FROM enrollments WHERE user_id=u.id) regs FROM users u WHERE role='student' ORDER BY student_id")->fetchAll();
include '../includes/header.php'; ?>
<div class="card"><h2>Students</h2>
<table><tr><th>ID</th><th>Name</th><th>Email</th><th>Dept</th><th>Sem</th><th>Courses</th><th></th></tr>
<?php foreach($rows as $s): ?>
<tr><td><?= e($s['student_id']) ?></td><td><?= e($s['name']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['department']) ?></td><td><?= $s['semester'] ?></td><td><?= $s['regs'] ?></td>
<td><form method="post" data-confirm="Remove this student?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn danger">Remove</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php include '../includes/footer.php'; ?>
