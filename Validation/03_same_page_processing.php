<?php
// Week 2 – Same-Page Processing (form display and processing in one PHP file)
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
function post(string $key): string { $v = $_POST[$key] ?? ''; return is_string($v) ? trim($v) : ''; }

$result = null;
$errors = [];
$a = $b = '';
$operation = 'add';
$operations = ['add' => '+', 'sub' => '−', 'mul' => '×', 'div' => '÷'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // 1) Is this a form submission?
    $a = post('a');
    $b = post('b');
    $operation = post('operation');

    if (!is_numeric($a)) { $errors[] = 'First number must be numeric.'; }
    if (!is_numeric($b)) { $errors[] = 'Second number must be numeric.'; }
    if (!array_key_exists($operation, $operations)) { $errors[] = 'Choose a valid operation.'; }
    if ($operation === 'div' && is_numeric($b) && (float) $b === 0.0) { $errors[] = 'Division by zero is not allowed.'; }

    if ($errors === []) {                              // 2) Process only valid data
        $x = (float) $a;
        $y = (float) $b;
        $result = match ($operation) {
            'add' => $x + $y,
            'sub' => $x - $y,
            'mul' => $x * $y,
            'div' => $x / $y,
        };
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Same-Page Processing</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Same-Page Processing – Calculator</h1>
    <p class="muted">One file shows the form <em>and</em> processes it: <code>if ($_SERVER['REQUEST_METHOD'] === 'POST')</code>, and the form's <code>action=""</code> posts back to the same page.</p>

    <?php if ($errors !== []): ?>
        <div class="error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if ($result !== null): ?>
        <div class="success"><?= e($a) ?> <?= e($operations[$operation]) ?> <?= e($b) ?> = <strong><?= e((string) round($result, 6)) ?></strong></div>
    <?php endif; ?>

    <form method="post" action="" novalidate>
        <div class="row">
            <div><label for="a">First number</label><input type="text" id="a" name="a" value="<?= e($a) ?>"></div>
            <div>
                <label for="operation">Operation</label>
                <select id="operation" name="operation">
                    <?php foreach ($operations as $key => $symbol): ?>
                        <option value="<?= e($key) ?>" <?= $operation === $key ? 'selected' : '' ?>><?= e($symbol) ?> (<?= e($key) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div><label for="b">Second number</label><input type="text" id="b" name="b" value="<?= e($b) ?>"></div>
        </div>
        <button type="submit">Calculate</button>
    </form>
</main>
</body>
</html>
