<?php $pageTitle='My Courses'; require_once 'includes/functions.php'; require_login();
$uid=$_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  // Can only drop if no result has been entered yet
  $pdo->prepare("DELETE e FROM enrollments e LEFT JOIN results r ON r.enrollment_id=e.id WHERE e.id=? AND e.user_id=? AND r.id IS NULL")
      ->execute([(int)$_POST['enrollment_id'],$uid]);
  flash('Course dropped.'); redirect('/my-courses.php');
}
$q=$pdo->prepare("SELECT e.id eid,c.* FROM enrollments e JOIN courses c ON c.id=e.course_id
 LEFT JOIN results r ON r.enrollment_id=e.id WHERE e.user_id=? AND r.id IS NULL ORDER BY c.code");
$q->execute([$uid]); $rows=$q->fetchAll();
$total=array_sum(array_column($rows,'credit'));
include 'includes/header.php'; ?>
<div class="card"><h2>My Registered Courses</h2>
<table><tr><th>Code</th><th>Title</th><th>Credit</th><th></th></tr>
<?php foreach($rows as $c): ?>
<tr><td><?= e($c['code']) ?></td><td><?= e($c['title']) ?></td><td><?= e($c['credit']) ?></td>
<td><form method="post" data-confirm="Drop this course?"><?= csrf_field() ?><input type="hidden" name="enrollment_id" value="<?= $c['eid'] ?>"><button class="btn danger">Drop</button></form></td></tr>
<?php endforeach; if(!$rows) echo "<tr><td colspan=4>No active registrations.</td></tr>"; ?>
</table><p><b>Total credits:</b> <?= $total ?></p></div>
<?php include 'includes/footer.php'; ?>
