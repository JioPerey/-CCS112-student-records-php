<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/student_repository.php';

$formValues = getEmptyFormValues();
$fieldErrors = [];
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formValues = collectFormValues($_POST);
    $fieldErrors = validateStudentInput($formValues);
    $databaseConnection = getDatabaseConnection();

    if (empty($fieldErrors)) {
        $fieldErrors = findDuplicateErrors($databaseConnection, $formValues);
    }

    if (empty($fieldErrors)) {
        try {
            insertStudent($databaseConnection, $formValues);
            setFlashMessage('success', 'Student record was saved successfully.');
            header('Location: index.php');
            exit;
        } catch (PDOException $exception) {
            error_log('Insert failed. ' . $exception->getMessage());
            $formError = 'The record could not be saved. Please try again.';
        }
    }

    if (!empty($fieldErrors)) {
        $formError = 'Please fix the highlighted fields and submit again.';
    }
}

function getFieldClass(array $fieldErrors, $fieldName)
{
    if (isset($fieldErrors[$fieldName])) {
        return ' is-invalid';
    }

    return '';
}

function renderFieldError(array $fieldErrors, $fieldName)
{
    if (!isset($fieldErrors[$fieldName])) {
        return;
    }

    echo '<div class="invalid-feedback">' . escapeOutput($fieldErrors[$fieldName]) . '</div>';
}

function renderSelectOptions(array $options, $selectedValue)
{
    foreach ($options as $optionValue => $optionLabel) {
        $isSelected = (string) $optionValue === (string) $selectedValue;
        $selectedAttribute = $isSelected ? ' selected' : '';

        echo '<option value="' . escapeOutput($optionValue) . '"' . $selectedAttribute . '>'
            . escapeOutput($optionLabel)
            . '</option>';
    }
}

$courseOptions = array_combine(getCourseOptions(), getCourseOptions());
$genderOptions = array_combine(getGenderOptions(), getGenderOptions());
$yearLevelOptions = getYearLevelOptions();
$todayDate = date('Y-m-d');

$pageTitle = 'Add Student';
$activePage = 'create';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h3 mb-0">Add New Student</h1>
  <a href="index.php" class="btn btn-outline-secondary">Back to Records</a>
</div>

<?php if ($formError !== '') : ?>
  <div class="alert alert-danger" role="alert">
    <?= escapeOutput($formError) ?>
  </div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body p-4">
    <p class="text-muted">Fields marked with <span class="required-mark">*</span> are required.</p>

    <form action="create.php" method="post" novalidate>
      <div class="row g-3">
        <div class="col-md-4">
          <label for="student_number" class="form-label">Student Number <span class="required-mark">*</span></label>
          <input type="text" class="form-control<?= getFieldClass($fieldErrors, 'student_number') ?>" id="student_number" name="student_number" value="<?= escapeOutput($formValues['student_number']) ?>" placeholder="2026-00001" maxlength="10">
          <?php renderFieldError($fieldErrors, 'student_number'); ?>
        </div>

        <div class="col-md-4">
          <label for="first_name" class="form-label">First Name <span class="required-mark">*</span></label>
          <input type="text" class="form-control<?= getFieldClass($fieldErrors, 'first_name') ?>" id="first_name" name="first_name" value="<?= escapeOutput($formValues['first_name']) ?>" maxlength="50">
          <?php renderFieldError($fieldErrors, 'first_name'); ?>
        </div>

        <div class="col-md-4">
          <label for="last_name" class="form-label">Last Name <span class="required-mark">*</span></label>
          <input type="text" class="form-control<?= getFieldClass($fieldErrors, 'last_name') ?>" id="last_name" name="last_name" value="<?= escapeOutput($formValues['last_name']) ?>" maxlength="50">
          <?php renderFieldError($fieldErrors, 'last_name'); ?>
        </div>

        <div class="col-md-6">
          <label for="email" class="form-label">Email Address <span class="required-mark">*</span></label>
          <input type="email" class="form-control<?= getFieldClass($fieldErrors, 'email') ?>" id="email" name="email" value="<?= escapeOutput($formValues['email']) ?>" placeholder="name@example.com" maxlength="100">
          <?php renderFieldError($fieldErrors, 'email'); ?>
        </div>

        <div class="col-md-6">
          <label for="contact_number" class="form-label">Contact Number <span class="required-mark">*</span></label>
          <input type="tel" class="form-control<?= getFieldClass($fieldErrors, 'contact_number') ?>" id="contact_number" name="contact_number" value="<?= escapeOutput($formValues['contact_number']) ?>" placeholder="09123456789" maxlength="13">
          <?php renderFieldError($fieldErrors, 'contact_number'); ?>
        </div>

        <div class="col-md-6">
          <label for="birth_date" class="form-label">Birth Date <span class="required-mark">*</span></label>
          <input type="date" class="form-control<?= getFieldClass($fieldErrors, 'birth_date') ?>" id="birth_date" name="birth_date" value="<?= escapeOutput($formValues['birth_date']) ?>" max="<?= escapeOutput($todayDate) ?>">
          <?php renderFieldError($fieldErrors, 'birth_date'); ?>
        </div>

        <div class="col-md-6">
          <label for="gender" class="form-label">Gender <span class="required-mark">*</span></label>
          <select class="form-select<?= getFieldClass($fieldErrors, 'gender') ?>" id="gender" name="gender">
            <option value="">Select gender</option>
            <?php renderSelectOptions($genderOptions, $formValues['gender']); ?>
          </select>
          <?php renderFieldError($fieldErrors, 'gender'); ?>
        </div>

        <div class="col-md-8">
          <label for="course" class="form-label">Course <span class="required-mark">*</span></label>
          <select class="form-select<?= getFieldClass($fieldErrors, 'course') ?>" id="course" name="course">
            <option value="">Select course</option>
            <?php renderSelectOptions($courseOptions, $formValues['course']); ?>
          </select>
          <?php renderFieldError($fieldErrors, 'course'); ?>
        </div>

        <div class="col-md-4">
          <label for="year_level" class="form-label">Year Level <span class="required-mark">*</span></label>
          <select class="form-select<?= getFieldClass($fieldErrors, 'year_level') ?>" id="year_level" name="year_level">
            <option value="">Select year level</option>
            <?php renderSelectOptions($yearLevelOptions, $formValues['year_level']); ?>
          </select>
          <?php renderFieldError($fieldErrors, 'year_level'); ?>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-primary">Save Student</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
