<?php

session_start();

$validDifficulties = ['Beginner', 'Elite', 'Challenge'];

$difficulty = $_GET['difficulty'] ?? '';

if (!in_array($difficulty, $validDifficulties, true)) {
    header("Location: index.php");
    exit;
}

$safeDifficulty = htmlspecialchars($difficulty, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Game - <?php echo $safeDifficulty; ?></title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php require __DIR__ . '/includes/header.php'; ?>

        <div id="game" class="main" data-difficulty="<?php echo $safeDifficulty; ?>">

            <h1 id="timeText" class="descriptionText" style="font-size:12pt; left:10%; top:0%;">Time: 30 seconds</h1>
            <h1 id="hitsText" class="descriptionText" style="font-size:12pt; left:50%; top:0%;">Hits: 0</h1>
            <h1 id="accuracyText" class="descriptionText" style="font-size:12pt; left:90%; top:0%;">Accuracy: N/A%</h1>

            <img id="target" class="easyTarget" src="./assets/target.png" alt="Target" style="top:50%; left:50%">
            <h1 id="hintText" class="descriptionText" style="font-size:12pt; left:50%; top:80%;">Difficulty: <?php echo $safeDifficulty; ?> - click the target to begin!</h1>

        </div>

        <script src="js/game.js"></script>
    </body>
</html>
