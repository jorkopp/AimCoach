<?php

session_start();

require_once __DIR__ . '/models/UserDAO.php';

$error = '';
$username = '';

$notice = isset($_GET['registered']) ? 'Account created. Please log in.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['user'] ?? '');
    $password = $_POST['pass'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        try {
            $userDAO = new UserDAO();
            $user = $userDAO->login($username, $password);

            if ($user) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];

                header("Location: index.php");
                exit;
            }

            $error = 'Invalid username or password.';

        } catch (PDOException $e) {
            $error = 'A database error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php require __DIR__ . '/includes/header.php'; ?>

        <div class="main">

            <form class="authForm" action="login.php" method="POST">

                <div class="loginBox">

                    <p class="authLink">Don't have an account? <a href="signup.php">Sign up!</a></p>

                    <?php if ($notice !== ''): ?>
                        <p class="formMessage"><?php echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>

                    <?php if ($error !== ''): ?>
                        <p class="formMessage formError"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endif; ?>

                    <div class="formField">
                        <label class="inputLabel" for="user">Username:</label>
                        <input type="text" id="user" class="inputBox" name="user" placeholder="Enter username"
                               value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="formField">
                        <label class="inputLabel" for="pass">Password:</label>
                        <input type="password" id="pass" class="inputBox" name="pass" placeholder="*******" required>
                    </div>

                    <button type="submit" class="submitButton">Log In</button>

                </div>

            </form>

        </div>
    </body>
</html>
