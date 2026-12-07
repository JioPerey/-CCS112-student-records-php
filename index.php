<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/student_repository.php';

$students = [];
$loadError = '';

try {
    $students = fetchAllStudents(getDatabaseConnection());
} catch (PDOException $exception) {
    error_log('Fetch failed. ' . $exception->getMessage());
    $loadError = 'The records could not be loaded. Make sure the students table exists.';
}

$studentCount = count($students);

$pageTitle = 'All Students';
$activePage = 'records';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h1 class="h3 mb-0">Student Records</h1>
    <small class="text-muted"><?= escapeOutput($studentCount) ?> student(s) saved</small>
  </div>
  <a href="create.php" class="btn btn-primary">Add Student</a>
</div>

<?php if ($loadError !== '') : ?>
  <div class="alert alert-danger" role="alert">
    <?= escapeOutput($loadError) ?>
  </div>
<?php endif; ?>

<?php if ($loadError === '' && $studentCount === 0) : ?>
  <div class="card shadow-sm">
    <div class="card-body text-center py-5">
      <p class="mb-3 fs-5">No records found.</p>
      <a href="create.php" class="btn btn-primary">Add the first student</a>
    </div>
  </div>
<?php endif; ?>

<?php if ($studentCount > 0) : ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Student Number</th>
            <th scope="col">Full Name</th>
            <th scope="col">Email</th>
            <th scope="col">Birth Date</th>
            <th scope="col">Gender</th>
            <th scope="col">Course</th>
            <th scope="col">Year Level</th>
            <th scope="col">Contact Number</th>
            <th scope="col">Date Added</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $student) : ?>
            <tr>
              <td><?= escapeOutput($student['id']) ?></td>
              <td><?= escapeOutput($student['student_number']) ?></td>
              <td><?= escapeOutput($student['last_name'] . ', ' . $student['first_name']) ?></td>
              <td><?= escapeOutput($student['email']) ?></td>
              <td><?= escapeOutput(formatDisplayDate($student['birth_date'], 'M d, Y')) ?></td>
              <td><?= escapeOutput($student['gender']) ?></td>
              <td><?= escapeOutput($student['course']) ?></td>
              <td><?= escapeOutput(getYearLevelLabel($student['year_level'])) ?></td>
              <td><?= escapeOutput($student['contact_number']) ?></td>
              <td><?= escapeOutput(formatDisplayDate($student['created_at'], 'M d, Y g:i A')) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
