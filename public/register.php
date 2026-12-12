<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) filter_input(INPUT_POST, 'username'));
    $password = (string) filter_input(INPUT_POST, 'password');

    if ($username === '' || strlen($username) > 50 || $password === '' ||
        strlen($password) > 72 || str_contains($password, "\0")) {
        http_response_code(400);
        exit('Invalid username or password.');
    }

    // user_create() hashes the password before storing it.
    if (!user_create($username, $password)) {
        http_response_code(409);
        exit('Could not register this username.');
    }

    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    <form method="post" action="register.php">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <label>Username <input name="username" maxlength="50" required></label><br>
        <label>Password <input type="password" name="password" required></label><br>

        <button type="submit">Register</button>
    </form>

    <a href="login.php">Login</a>
</body>
</html>