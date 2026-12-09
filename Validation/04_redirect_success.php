<?php
// Week 2 – Redirect target page. Reads the one-time (flash) data and removes it.
session_start();
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);   // show only once; refreshing this page shows the empty state
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submission Successful</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Submission Result</h1>
    <?php if (is_array($flash)): ?>
        <div class="success">Thank you, <strong><?= e((string) $flash['name']) ?></strong>! A confirmation will be sent to <?= e((string) $flash['email']) ?>.</div>
        <p class="muted">Press refresh (F5): nothing is re-submitted and the message disappears.</p>
    <?php else: ?>
        <div class="note">No recent submission found.</div>
    <?php endif; ?>
    <a class="btn" href="04_redirect_form.php">Back to the form</a>
</main>
</body>
</html>
