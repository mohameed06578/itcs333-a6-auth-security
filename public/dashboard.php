<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/csrf.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>

    <p>Welcome, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>!</p>

    <form method="post" action="logout.php">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <button type="submit">Logout</button>
    </form>
</body>
</html>
