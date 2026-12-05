(function () {
    'use strict';

    const DIFFICULTIES = ['Beginner', 'Elite', 'Challenge'];

    function loadResult() {
        try {
            const result = JSON.parse(sessionStorage.getItem('aimcoach:lastResult'));

            if (result && DIFFICULTIES.includes(result.difficulty)) {
                return result;
            }
        } catch (err) {
        }

        return null;
    }

    const result = loadResult();

    if (!result) {
        window.location.replace('index.php');
        return;
    }

    const shots = result.hits + result.misses;
    const accuracy = shots > 0 ? ((result.hits / shots) * 100).toFixed(1) + '%' : 'N/A';
    const hitTime = result.avgHitMs !== null ? result.avgHitMs + ' ms' : '–';

    function setText(id, text) {
        document.getElementById(id).textContent = text;
    }

    setText('hitsText', 'Hits: ' + result.hits);
    setText('accuracyText', 'Accuracy: ' + accuracy);
    setText('summaryText', 'Difficulty: ' + result.difficulty + ' · Score: ' + result.score);
    setText('hitsValue', result.hits);
    setText('missesValue', result.misses);
    setText('accuracyValue', accuracy);
    setText('hitTimeValue', hitTime);

    const status = document.getElementById('saveStatus');

    if (result.saveStatus === 'saved') {
        status.innerHTML = 'Saved to your <a href="history.php">history</a>.';
    } else if (result.saveStatus === 'guest') {
        status.innerHTML = 'Not saved. <a href="login.php">Log in</a> or <a href="signup.php">sign up</a> to keep your scores.';
    } else {
        status.textContent = 'Something went wrong and this game could not be saved.';
    }

    document.getElementById('playAgain').addEventListener('click', function () {
        window.location.href = 'game.php?difficulty=' + encodeURIComponent(result.difficulty);
    });

    document.getElementById('returnButton').addEventListener('click', function () {
        window.location.href = 'index.php';
    });
})();
