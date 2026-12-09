<?php
// Week 2 – Mini Project: Student Admission Form
// Combines: validation, sticky form, same-page processing, checkboxes and a confirmation summary.
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function post(string $key): string { $v = $_POST[$key] ?? ''; return is_string($v) ? trim($v) : ''; }

date_default_timezone_set('Asia/Kabul');

$departments = ['Computer Science', 'Software Engineering', 'Information Systems', 'Networks'];
$shifts      = ['Morning', 'Afternoon'];
$interests   = ['Programming', 'Databases', 'Networking', 'Artificial Intelligence', 'Web Design'];

$old = ['full_name' => '', 'father_name' => '', 'email' => '', 'phone' => '', 'birth_year' => '',
        'gender' => '', 'department' => '', 'shift' => '', 'gpa' => ''];
$selectedInterests = [];
$agree = false;
$errors = [];
$admission = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) { $old[$key] = post($key); }
    $rawInterests = is_array($_POST['interests'] ?? null) ? $_POST['interests'] : [];
    foreach ($rawInterests as $i) {
        if (is_string($i) && in_array($i, $interests, true)) { $selectedInterests[] = $i; }
    }
    $selectedInterests = array_values(array_unique($selectedInterests));
    $agree = isset($_POST['agree']);

    if (mb_strlen($old['full_name']) < 3) { $errors['full_name'] = 'Full name is required (at least 3 characters).'; }
    if ($old['father_name'] === '') { $errors['father_name'] = "Father's name is required."; }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'Enter a valid email address.'; }
    if (!preg_match('/^(\+93|0)7\d{8}$/', $old['phone'])) { $errors['phone'] = 'Phone must look like 0700123456 or +93700123456.'; }

    $year = filter_var($old['birth_year'], FILTER_VALIDATE_INT);
    $currentYear = (int) date('Y');
    if ($year === false || $year < $currentYear - 60 || $year > $currentYear - 15) {
        $errors['birth_year'] = 'Birth year must be a number between ' . ($currentYear - 60) . ' and ' . ($currentYear - 15) . '.';
    }
    if (!in_array($old['gender'], ['Male', 'Female'], true)) { $errors['gender'] = 'Select gender.'; }
    if (!in_array($old['department'], $departments, true)) { $errors['department'] = 'Select a department.'; }
    if (!in_array($old['shift'], $shifts, true)) { $errors['shift'] = 'Select a shift.'; }
    if (!is_numeric($old['gpa']) || (float) $old['gpa'] < 0 || (float) $old['gpa'] > 100) {
        $errors['gpa'] = 'High-school score must be a number from 0 to 100.';
    }
    if ($selectedInterests === []) { $errors['interests'] = 'Choose at least one area of interest.'; }
    if (!$agree) { $errors['agree'] = 'You must confirm that the information is correct.'; }

    if ($errors === []) {
        $admission = $old + [
            'interests'    => $selectedInterests,
            'submitted_at' => date('Y-m-d H:i:s'),
            'reference'    => 'ADM-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
        ];
    }
}

function fieldError(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<div class="field-error">' . e($errors[$key]) . '</div>' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Admission Form</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Student Admission Form</h1>

<?php if ($admission !== null): ?>
    <div class="success">Application submitted successfully. Reference: <strong><?= e($admission['reference']) ?></strong></div>
    <h2>Confirmation summary</h2>
    <table>
        <tr><th>Full name</th><td><?= e($admission['full_name']) ?></td></tr>
        <tr><th>Father's name</th><td><?= e($admission['father_name']) ?></td></tr>
        <tr><th>Email</th><td><?= e($admission['email']) ?></td></tr>
        <tr><th>Phone</th><td><?= e($admission['phone']) ?></td></tr>
        <tr><th>Birth year</th><td><?= e($admission['birth_year']) ?></td></tr>
        <tr><th>Gender</th><td><?= e($admission['gender']) ?></td></tr>
        <tr><th>Department</th><td><?= e($admission['department']) ?></td></tr>
        <tr><th>Shift</th><td><?= e($admission['shift']) ?></td></tr>
        <tr><th>High-school score</th><td><?= e((string) $admission['gpa']) ?></td></tr>
        <tr><th>Interests</th><td><?= e(implode(', ', $admission['interests'])) ?></td></tr>
        <tr><th>Submitted at (Asia/Kabul)</th><td><?= e($admission['submitted_at']) ?></td></tr>
    </table>
    <a class="btn" href="">New application</a>
<?php else: ?>
    <p class="muted">All fields are validated on the server. Previously entered values are kept if something is wrong.</p>
    <?php if ($errors !== []): ?><div class="error">Please fix <?= count($errors) ?> problem(s) and submit again.</div><?php endif; ?>

    <form method="post" action="" novalidate>
        <div class="row">
            <div>
                <label for="full_name">Full name *</label>
                <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name']) ?>">
                <?= fieldError($errors, 'full_name') ?>
            </div>
            <div>
                <label for="father_name">Father's name *</label>
                <input type="text" id="father_name" name="father_name" value="<?= e($old['father_name']) ?>">
                <?= fieldError($errors, 'father_name') ?>
            </div>
        </div>
        <div class="row">
            <div>
                <label for="email">Email *</label>
                <input type="text" id="email" name="email" value="<?= e($old['email']) ?>">
                <?= fieldError($errors, 'email') ?>
            </div>
            <div>
                <label for="phone">Phone *</label>
                <input type="text" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="0700123456">
                <?= fieldError($errors, 'phone') ?>
            </div>
        </div>
        <div class="row">
            <div>
                <label for="birth_year">Birth year *</label>
                <input type="text" id="birth_year" name="birth_year" value="<?= e($old['birth_year']) ?>">
                <?= fieldError($errors, 'birth_year') ?>
            </div>
            <div>
                <label for="gpa">High-school score (0–100) *</label>
                <input type="text" id="gpa" name="gpa" value="<?= e($old['gpa']) ?>">
                <?= fieldError($errors, 'gpa') ?>
            </div>
        </div>

        <label>Gender *</label>
        <div class="inline">
            <?php foreach (['Male', 'Female'] as $g): ?>
                <label><input type="radio" name="gender" value="<?= e($g) ?>" <?= $old['gender'] === $g ? 'checked' : '' ?>> <?= e($g) ?></label>
            <?php endforeach; ?>
        </div>
        <?= fieldError($errors, 'gender') ?>

        <div class="row">
            <div>
                <label for="department">Department *</label>
                <select id="department" name="department">
                    <option value="">-- choose --</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= e($d) ?>" <?= $old['department'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= fieldError($errors, 'department') ?>
            </div>
            <div>
                <label for="shift">Shift *</label>
                <select id="shift" name="shift">
                    <option value="">-- choose --</option>
                    <?php foreach ($shifts as $s): ?>
                        <option value="<?= e($s) ?>" <?= $old['shift'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= fieldError($errors, 'shift') ?>
            </div>
        </div>

        <label>Areas of interest *</label>
        <div class="inline">
            <?php foreach ($interests as $i): ?>
                <label><input type="checkbox" name="interests[]" value="<?= e($i) ?>" <?= in_array($i, $selectedInterests, true) ? 'checked' : '' ?>> <?= e($i) ?></label>
            <?php endforeach; ?>
        </div>
        <?= fieldError($errors, 'interests') ?>

        <label><input type="checkbox" name="agree" value="1" <?= $agree ? 'checked' : '' ?>> I confirm that the information is correct</label>
        <?= fieldError($errors, 'agree') ?>

        <button type="submit">Submit application</button>
    </form>
<?php endif; ?>
</main>
</body>
</html>
