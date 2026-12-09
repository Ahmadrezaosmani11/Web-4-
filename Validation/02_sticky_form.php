<?php
// Week 2 – Sticky Form (keeps entered values when validation fails)
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function post(string $key): string { $v = $_POST[$key] ?? ''; return is_string($v) ? trim($v) : ''; }

$departments = ['Computer Science', 'Software Engineering', 'Information Systems', 'Networks'];
$old = ['name' => '', 'email' => '', 'department' => '', 'comment' => ''];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) { $old[$key] = post($key); }   // remember what the user typed

    if ($old['name'] === '') { $errors['name'] = 'Name is required.'; }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'Enter a valid email address.'; }
    if (!in_array($old['department'], $departments, true)) { $errors['department'] = 'Choose a department.'; }
    if (mb_strlen($old['comment']) < 10) { $errors['comment'] = 'Comment must contain at least 10 characters.'; }

    $success = $errors === [];
    if ($success) { $old = array_fill_keys(array_keys($old), ''); }  // clear the form after success
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sticky Form</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Sticky Form</h1>
    <p class="muted">When validation fails, the previous input is placed back into each field with <code>value="&lt;?= e($old['x']) ?&gt;"</code>.</p>

    <?php if ($success): ?><div class="success">Feedback received. The form has been cleared.</div><?php endif; ?>
    <?php if ($errors !== []): ?><div class="error">Some fields need attention.</div><?php endif; ?>

    <form method="post" action="" novalidate>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= e($old['name']) ?>">
        <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= e($old['email']) ?>">
        <?php if (isset($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>

        <label for="department">Department</label>
        <select id="department" name="department">
            <option value="">-- choose --</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?= e($d) ?>" <?= $old['department'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['department'])): ?><div class="field-error"><?= e($errors['department']) ?></div><?php endif; ?>

        <label for="comment">Comment</label>
        <textarea id="comment" name="comment" rows="4"><?= e($old['comment']) ?></textarea>
        <?php if (isset($errors['comment'])): ?><div class="field-error"><?= e($errors['comment']) ?></div><?php endif; ?>

        <button type="submit">Send feedback</button>
    </form>
</main>
</body>
</html>
