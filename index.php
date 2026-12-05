<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Home</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php require __DIR__ . '/includes/header.php'; ?>

        <div class="main">

            <h1 class="descriptionText" style="font-size:clamp(24pt, 4.5vw, 36pt); white-space:nowrap; left:50%; top:10%;">Hone Your Precision</h1>

            <h2 class="basicText" style="position:absolute; margin:0px; padding:0px; text-align:center; left:50%; top:30%; color:rgb(47,75,88); transform:translate(-50%, -50%)">Choose Difficulty:</h2>

            <div class="difficultyRow">
                <a id="easy" class="largeButton" href="game.php?difficulty=Beginner">
                    <span class="buttonText">Beginner</span>
                </a>

                <a id="med" class="largeButton" href="game.php?difficulty=Elite">
                    <span class="buttonText">Elite</span>
                </a>

                <a id="hard" class="largeButton" href="game.php?difficulty=Challenge">
                    <span class="buttonText">Challenge</span>
                </a>
            </div>

            <?php if (!isset($_SESSION['user_id'])): ?>
                <h1 class="descriptionText" style="font-size:12pt; left:50%; top:80%;"><a href="signup.php">Create an account</a> or <a href="login.php">log in</a> to save your progress</h1>
            <?php endif; ?>

        </div>
    </body>
</html>
