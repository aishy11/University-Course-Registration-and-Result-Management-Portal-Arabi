<?php $pageTitle='Results'; require_once 'includes/functions.php'; require_login();
$q=$pdo->prepare("SELECT c.code,c.title,c.credit,c.semester,r.marks,r.grade,r.grade_point FROM results r
 JOIN enrollments e ON e.id=r.enrollment_id JOIN courses c ON c.id=e.course_id
 WHERE e.user_id=? AND r.published=1 ORDER BY c.semester,c.code");
$q->execute([$_SESSION['user']['id']]); $rows=$q->fetchAll();
$cr=0;$pts=0; foreach($rows as $r){ $cr+=$r['credit']; $pts+=$r['credit']*$r['grade_point']; }
$cgpa=$cr?round($pts/$cr,2):0;
include 'includes/header.php'; ?>
<div class="card"><h2>My Results</h2>
<table><tr><th>Sem</th><th>Code</th><th>Course</th><th>Credit</th><th>Marks</th><th>Grade</th><th>GP</th></tr>
<?php foreach($rows as $r): ?>
<tr><td><?= $r['semester'] ?></td><td><?= e($r['code']) ?></td><td><?= e($r['title']) ?></td><td><?= $r['credit'] ?></td>
<td><?= $r['marks'] ?></td><td><b><?= e($r['grade']) ?></b></td><td><?= $r['grade_point'] ?></td></tr>
<?php endforeach; if(!$rows) echo "<tr><td colspan=7>No results published yet.</td></tr>"; ?></table>
<p><b>Credits completed:</b> <?= $cr ?> &nbsp; <b>CGPA:</b> <?= number_format($cgpa,2) ?></p>
<button class="btn" onclick="window.print()">Print</button></div>
<?php include 'includes/footer.php'; ?>
