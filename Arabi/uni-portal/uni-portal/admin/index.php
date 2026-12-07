<?php $pageTitle='Admin Dashboard'; require_once '../includes/functions.php'; require_admin();
$n=fn($sql)=>$pdo->query($sql)->fetchColumn();
include '../includes/header.php'; ?>
<h1>Admin Dashboard</h1>
<div class="grid">
<div class="card stat"><b><?= $n("SELECT COUNT(*) FROM users WHERE role='student'") ?></b>Students</div>
<div class="card stat"><b><?= $n("SELECT COUNT(*) FROM courses") ?></b>Courses</div>
<div class="card stat"><b><?= $n("SELECT COUNT(*) FROM enrollments") ?></b>Enrollments</div>
<div class="card stat"><b><?= $n("SELECT COUNT(*) FROM results") ?></b>Results Entered</div>
</div>
<?php include '../includes/footer.php'; ?>
