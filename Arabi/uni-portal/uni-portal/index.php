<?php $pageTitle='Home'; include 'includes/header.php';
if (is_admin()) redirect('/admin/index.php'); ?>
<div class="card">
  <h1>University Course Registration & Result Management</h1>
  <p>Register for courses each semester, track your enrollments and view published results with your GPA.</p>
  <?php if (is_logged_in()): ?>
    <a class="btn" href="/courses.php">Browse Courses</a> <a class="btn ok" href="/results.php">My Results</a>
  <?php else: ?>
    <a class="btn" href="/login.php">Login</a> <a class="btn ok" href="/register.php">Create Student Account</a>
  <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
