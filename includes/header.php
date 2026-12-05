<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
?>
<div class="header">
    <img class="logo" src="./assets/logo.png" alt="Aim Coach logo">

    <h1 class="basicText" style="margin:0px; padding:0px; text-align:center; line-height:20vh; color:rgb(47,75,88)">Aim Coach</h1>

    <p class="smallText" style="top:10px; left:15px; position:absolute">
        <a id="home" href="index.php">Home</a> |
        <?php if ($isLoggedIn): ?>
            Welcome, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?> |
            <a href="history.php">History</a> |
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a id="login" href="login.php">Login</a>
        <?php endif; ?>
    </p>
</div>
