<?php
// Week 2 – Redirect (Post/Redirect/Get). After success the user is sent to 04_redirect_success.php
session_start();
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function post(string $key): string { $v = $_POST[$key] ?? ''; return is_string($v) ? trim($v) : ''; }

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = post('name');
    $email = post('email');
    if ($name === '') { $errors['name'] = 'Name is required.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'A valid email is required.'; }

    if ($errors === []) {
        $_SESSION['flash'] = ['name' => $name, 'email' => $email];  // one-time message for the next page
        header('Location: 04_redirect_success.php');                  // redirect BEFORE any output
        exit;                                                         // always stop after redirecting
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redirect After Submit</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Redirect After Successful Submission</h1>
    <p class="muted">Post/Redirect/Get: after valid data, <code>header('Location: ...')</code> + <code>exit</code> prevents duplicate submissions when the user refreshes the page.</p>

    <?php if ($errors !== []): ?><div class="error">Please correct the form.</div><?php endif; ?>
    <form method="post" action="" novalidate>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>">
        <?php if (isset($errors['name'])): ?><div class="field-error"><?= e($errors['name']) ?></div><?php endif; ?>
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= e($email) ?>">
        <?php if (isset($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
        <button type="submit">Subscribe</button>
    </form>
</main>
</body>
</html>
