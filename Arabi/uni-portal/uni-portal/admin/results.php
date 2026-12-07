<?php $pageTitle='Manage Results'; require_once '../includes/functions.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  foreach (($_POST['marks'] ?? []) as $eid => $m) {
    if ($m === '' ) continue;
    $m = max(0, min(100, (float)$m)); [$g,$gp] = grade_from_marks($m);
    $pdo->prepare("INSERT INTO results(enrollment_id,marks,grade,grade_point) VALUES(?,?,?,?)
      ON DUPLICATE KEY UPDATE marks=VALUES(marks),grade=VALUES(grade),grade_point=VALUES(grade_point)")->execute([(int)$eid,$m,$g,$gp]);
  }
  flash('Results saved.'); redirect('results.php?course='.(int)$_POST['course']);
}
$courses=$pdo->query("SELECT id,code,title FROM courses ORDER BY code")->fetchAll();
$cid=(int)($_GET['course']??0); $rows=[];
if($cid){ $s=$pdo->prepare("SELECT e.id eid,u.student_id,u.name,r.marks,r.grade FROM enrollments e JOIN users u ON u.id=e.user_id
  LEFT JOIN results r ON r.enrollment_id=e.id WHERE e.course_id=? ORDER BY u.student_id"); $s->execute([$cid]); $rows=$s->fetchAll(); }
include '../includes/header.php'; ?>
<div class="card"><h2>Enter Results</h2>
<form method="get"><label>Select course</label>
<select name="course" onchange="this.form.submit()"><option value="">-- choose --</option>
<?php foreach($courses as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id']==$cid?'selected':'' ?>><?= e($c['code'].' - '.$c['title']) ?></option><?php endforeach; ?></select></form></div>
<?php if($cid): ?>
<div class="card"><form method="post"><?= csrf_field() ?><input type="hidden" name="course" value="<?= $cid ?>">
<table><tr><th>Student ID</th><th>Name</th><th>Marks (0-100)</th><th>Grade</th></tr>
<?php foreach($rows as $r): ?>
<tr><td><?= e($r['student_id']) ?></td><td><?= e($r['name']) ?></td>
<td><input type="number" step="0.01" min="0" max="100" name="marks[<?= $r['eid'] ?>]" value="<?= e($r['marks']) ?>"></td><td><?= e($r['grade']??'-') ?></td></tr>
<?php endforeach; if(!$rows) echo "<tr><td colspan=4>No students enrolled.</td></tr>"; ?></table>
<button class="btn ok">Save Results</button></form></div>
<?php endif; include '../includes/footer.php'; ?>
