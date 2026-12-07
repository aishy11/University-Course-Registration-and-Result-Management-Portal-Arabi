<?php $pageTitle='Courses'; require_once 'includes/functions.php'; require_login();
$uid=$_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check(); $cid=(int)$_POST['course_id'];
  $c=$pdo->prepare("SELECT c.*,(SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) taken FROM courses c WHERE id=?");
  $c->execute([$cid]); $course=$c->fetch();
  if(!$course) flash('Course not found.','error');
  elseif($course['taken']>=$course['capacity']) flash('Course is full.','error');
  else {
    try { $pdo->prepare("INSERT INTO enrollments(user_id,course_id) VALUES(?,?)")->execute([$uid,$cid]); flash('Registered for '.$course['code']); }
    catch(PDOException $e){ flash('Already registered.','error'); }
  }
  redirect('/courses.php');
}
$q=$pdo->prepare("SELECT c.*,(SELECT COUNT(*) FROM enrollments WHERE course_id=c.id) taken,
 (SELECT COUNT(*) FROM enrollments WHERE course_id=c.id AND user_id=?) mine FROM courses c ORDER BY semester,code");
$q->execute([$uid]); $courses=$q->fetchAll();
include 'includes/header.php'; ?>
<div class="card"><h2>Available Courses</h2>
<table><tr><th>Code</th><th>Title</th><th>Credit</th><th>Sem</th><th>Instructor</th><th>Seats</th><th></th></tr>
<?php foreach($courses as $c): ?>
<tr><td><?= e($c['code']) ?></td><td><?= e($c['title']) ?></td><td><?= e($c['credit']) ?></td><td><?= e($c['semester']) ?></td>
<td><?= e($c['instructor']) ?></td><td><?= $c['taken'] ?>/<?= $c['capacity'] ?></td>
<td><?php if($c['mine']): ?><span class="badge">Registered</span>
<?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="course_id" value="<?= $c['id'] ?>"><button class="btn" <?= $c['taken']>=$c['capacity']?'disabled':'' ?>>Register</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table></div>
<?php include 'includes/footer.php'; ?>
