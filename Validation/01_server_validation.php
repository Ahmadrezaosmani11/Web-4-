<?php
// Week 2 – Server-Side Validation (required fields, email, numeric values)
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function post(string $key): string { $v = $_POST[$key] ?? ''; return is_string($v) ? trim($v) : ''; }

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = post('name');
    $email = post('email');
    $age   = post('age');
    $score = post('score');

    if ($name === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($name) < 3) {
        $errors['name'] = 'Name must contain at least 3 characters.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email address is not valid.';
    }

    if ($age === '') {
        $errors['age'] = 'Age is required.';
    } elseif (filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 15, 'max_range' => 80]]) === false) {
        $errors['age'] = 'Age must be a whole number between 15 and 80.';
    }

    if ($score !== '' && (!is_numeric($score) || (float) $score < 0 || (float) $score > 100)) {
        $errors['score'] = 'Score must be a number between 0 and 100.';
    }

    $success = $errors === [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Server-Side Validation</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Server-Side Validation</h1>
    <p class="muted">The browser never replaces server checks. Fields are validated in PHP: required, email format, numeric range. (The form uses <code>novalidate</code> so you can test the PHP rules.)</p>

    <?php if ($success): ?>
        <div class="success">All data is valid. Thank you, <?= e($name) ?>!</div>
    <?php elseif ($errors !== []): ?>
        <div class="error">Please fix the <?= count($errors) ?> error(s) below.</div>
    <?php endif; ?>

    <form method="post" action="" novalidate>
        <label for="name">Name *</label>
        <input type="text" id="name" name="name">
        <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>

        <label for="email">Email *</label>
        <input type="text" id="email" name="email">
        <?php if (isset($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>

        <label for="age">Age (15–80) *</label>
        <input type="text" id="age" name="age">
        <?php if (isset($errors['age'])): ?><div class="field-error"><?= e($errors['age']) ?></div><?php endif; ?>

        <label for="score">Entrance score (0–100, optional)</label>
        <input type="text" id="score" name="score">
        <?php if (isset($errors['score'])): ?><div class="field-error"><?= e($errors['score']) ?></div><?php endif; ?>

        <button type="submit">Validate</button>
    </form>
    <p class="muted">Note: inputs here are intentionally not sticky – see the next lab for preserving values.</p>
</main>
</body>
</html>
