<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) filter_input(INPUT_POST, 'username'));
    $password = (string) filter_input(INPUT_POST, 'password');

    $user = user_find($username);

    if (!$user || strlen($password) > 72 || str_contains($password, "\0") ||
        !password_verify($password, $user['password_hash'])) {
        http_response_code(401);
        exit('Invalid username or password.');
    }

    if (!session_regenerate_id(true)) {
        http_response_code(500);
        exit('Could not start a new session.');
    }

    $_SESSION = [
        'user_id' => $user['id'],
        'username' => $user['username']
    ];

    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <label>Username <input name="username" required></label><br>
        <label>Password <input type="password" name="password" required></label><br>

        <button type="submit">Login</button>
    </form>

    <a href="register.php">Register</a>
</body>
</html>