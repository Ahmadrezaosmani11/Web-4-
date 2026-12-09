<?php
// Week 2 – Checkbox Processing (single checkbox + multiple checkboxes name="x[]")
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$skills = ['html' => 'HTML & CSS', 'php' => 'PHP', 'js' => 'JavaScript', 'sql' => 'SQL / MySQL', 'git' => 'Git'];
$selected = [];
$agree = false;
$errors = [];
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // An unchecked checkbox is NOT sent at all, so use isset()/?? and validate arrays.
    $raw = $_POST['skills'] ?? [];
    $raw = is_array($raw) ? $raw : [];
    foreach ($raw as $value) {
        if (is_string($value) && array_key_exists($value, $skills)) { $selected[] = $value; }  // whitelist
    }
    $selected = array_values(array_unique($selected));
    $agree = isset($_POST['agree']);

    if ($selected === []) { $errors[] = 'Select at least one skill.'; }
    if (!$agree) { $errors[] = 'You must accept the terms.'; }
    $done = $errors === [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkbox Processing</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Checkbox Processing</h1>
    <p class="muted">Several checkboxes with the same name <code>skills[]</code> arrive in PHP as an array. A single checkbox is either present or missing in <code>$_POST</code>.</p>

    <?php if ($errors !== []): ?>
        <div class="error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if ($done): ?>
        <div class="success">
            You selected <?= count($selected) ?> skill(s):
            <strong><?= e(implode(', ', array_map(fn(string $k): string => $skills[$k], $selected))) ?></strong>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Your skills</label>
        <div class="inline">
            <?php foreach ($skills as $key => $label): ?>
                <label><input type="checkbox" name="skills[]" value="<?= e($key) ?>" <?= in_array($key, $selected, true) ? 'checked' : '' ?>> <?= e($label) ?></label>
            <?php endforeach; ?>
        </div>
        <label><input type="checkbox" name="agree" value="1" <?= $agree ? 'checked' : '' ?>> I accept the terms and conditions</label>
        <button type="submit">Submit</button>
    </form>
</main>
</body>
</html>
