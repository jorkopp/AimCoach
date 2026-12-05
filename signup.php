<?php

session_start();

require_once __DIR__ . '/models/UserDAO.php';

$error = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['user'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['pass'] ?? '';
    $confirmPassword = $_POST['confirmpass'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (strlen($username) > 50 || strlen($email) > 255) {
        $error = 'Username or email is too long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Password must be between 8 and 72 bytes.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $userDAO = new UserDAO();

            if ($userDAO->findByUsername($username)) {
                $error = 'Username already exists.';
            } elseif ($userDAO->findByEmail($email)) {
                $error = 'Email already exists.';
            } elseif ($userDAO->register($username, $email, $password)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = 'Registration failed.';
            }

        } catch (PDOException $e) {
            $error = $e->getCode() === '23000'
                ? 'Username or email already exists.'
                : 'A database error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Sign Up</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php require __DIR__ . '/includes/header.php'; ?>

        <div class="main">

            <form class="authForm" action="signup.php" method="POST">

                <div class="loginBox">

                    <p class="authLink">Already have an account? <a href="login.php">Log in!</a></p>

                    <?php if ($error !== ''): ?>
                        <p class="formMessage formError"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>

                    <div class="formField">
                        <label class="inputLabel" for="user">Username:</label>
                        <input type="text" id="user" class="inputBox" name="user" placeholder="Enter username" maxlength="50"
                               value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="formField">
                        <label class="inputLabel" for="email">Email:</label>
                        <input type="email" id="email" class="inputBox" name="email" placeholder="Enter email" maxlength="255"
                               value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="formField">
                        <label class="inputLabel" for="pass">Password:</label>
                        <input type="password" id="pass" class="inputBox" name="pass" placeholder="*******" minlength="8" maxlength="72" required>
                    </div>

                    <div class="formField">
                        <label class="inputLabel" for="confirmpass">Confirm Password:</label>
                        <input type="password" id="confirmpass" class="inputBox" name="confirmpass" placeholder="*******" required>
                    </div>

                    <button type="submit" class="submitButton">Sign Up</button>

                </div>

            </form>

        </div>
    </body>
</html>
