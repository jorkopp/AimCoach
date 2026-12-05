<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Results</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php require __DIR__ . '/includes/header.php'; ?>

        <div class="main">

            <h1 class="descriptionText" style="font-size:12pt; left:10%; top:0%;">Time: Time's Up!</h1>
            <h1 id="hitsText" class="descriptionText" style="font-size:12pt; left:50%; top:0%;">Hits: –</h1>
            <h1 id="accuracyText" class="descriptionText" style="font-size:12pt; left:90%; top:0%;">Accuracy: –</h1>

            <h1 class="descriptionText" style="font-size:clamp(24pt, 5vh, 36pt); left:50%; top:10%;">Game Over</h1>
            <h1 id="summaryText" class="descriptionText" style="font-size:12pt; left:50%; top:20%;">Difficulty: – · Score: –</h1>

            <div class="resultsLayout">

                <div class="resultRow">
                    <div id="hits" class="resultBox">
                        <p class="boxDesc">Hits</p>
                        <p id="hitsValue" class="boxText">–</p>
                    </div>
                    <div id="misses" class="resultBox">
                        <p class="boxDesc">Misses</p>
                        <p id="missesValue" class="boxText">–</p>
                    </div>
                    <div id="accuracy" class="resultBox">
                        <p class="boxDesc">Accuracy</p>
                        <p id="accuracyValue" class="boxText">–</p>
                    </div>
                    <div id="hitTime" class="resultBox">
                        <p class="boxDesc">Avg Hit Time</p>
                        <p id="hitTimeValue" class="boxText">–</p>
                    </div>
                </div>

                <div class="buttonRow">
                    <button id="playAgain" class="smallButton"><div class="buttonText">Play Again</div></button>
                    <button id="returnButton" class="smallButton"><div class="buttonText">Return</div></button>
                </div>

                <p id="saveStatus" class="saveStatus"></p>

            </div>

        </div>

        <script src="js/results.js"></script>
    </body>
</html>
