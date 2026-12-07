<?php $pageTitle='Manage Courses'; require_once '../includes/functions.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  if(($_POST['action']??'')==='delete'){
    $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([(int)$_POST['id']]); flash('Course deleted.');
  } else {
    $d=[trim($_POST['code']),trim($_POST['title']),(float)$_POST['credit'],trim($_POST['department']),(int)$_POST['semester'],(int)$_POST['capacity'],trim($_POST['instructor'])];
    try {
      if(!empty($_POST['id'])){ $d[]=(int)$_POST['id']; $pdo->prepare("UPDATE courses SET code=?,title=?,credit=?,department=?,semester=?,capacity=?,instructor=? WHERE id=?")->execute($d); flash('Course updated.'); }
      else { $pdo->prepare("INSERT INTO courses(code,title,credit,department,semester,capacity,instructor) VALUES(?,?,?,?,?,?,?)")->execute($d); flash('Course added.'); }
    } catch(PDOException $e){ flash('Course code already exists.','error'); }
  }
  redirect('courses.php');
}
$edit=null;
if(isset($_GET['edit'])){ $s=$pdo->prepare("SELECT * FROM courses WHERE id=?"); $s->execute([(int)$_GET['edit']]); $edit=$s->fetch(); }
$courses=$pdo->query("SELECT * FROM courses ORDER BY semester,code")->fetchAll();
$v=fn($k,$d='')=>e($edit[$k]??$d);
include '../includes/header.php'; ?>
<div class="card"><h2><?= $edit?'Edit':'Add' ?> Course</h2>
<form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $v('id') ?>">
<div class="grid">
<div><label>Code</label><input name="code" value="<?= $v('code') ?>" required></div>
<div><label>Title</label><input name="title" value="<?= $v('title') ?>" required></div>
<div><label>Credit</label><input type="number" step="0.5" name="credit" value="<?= $v('credit','3') ?>" required></div>
<div><label>Department</label><input name="department" value="<?= $v('department','CIS') ?>" required></div>
<div><label>Semester</label><input type="number" name="semester" value="<?= $v('semester','1') ?>" required></div>
<div><label>Capacity</label><input type="number" name="capacity" value="<?= $v('capacity','50') ?>" required></div>
<div><label>Instructor</label><input name="instructor" value="<?= $v('instructor') ?>"></div>
</div><button class="btn"><?= $edit?'Update':'Add' ?></button></form></div>
<div class="card"><table><tr><th>Code</th><th>Title</th><th>Cr</th><th>Sem</th><th>Cap</th><th></th></tr>
<?php foreach($courses as $c): ?>
<tr><td><?= e($c['code']) ?></td><td><?= e($c['title']) ?></td><td><?= $c['credit'] ?></td><td><?= $c['semester'] ?></td><td><?= $c['capacity'] ?></td>
<td><a class="btn" href="?edit=<?= $c['id'] ?>">Edit</a>
<form method="post" style="display:inline" data-confirm="Delete this course and its enrollments?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn danger">Delete</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php include '../includes/footer.php'; ?>
