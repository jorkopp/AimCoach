(function () {
    'use strict';

    const GAME_LENGTH_MS = 30000;

    const DIFFICULTIES = {
        Beginner:  { targetSize: 140, pointsPerHit: 1 },
        Elite:     { targetSize: 90,  pointsPerHit: 2 },
        Challenge: { targetSize: 55,  pointsPerHit: 3 }
    };

    const TOP_MARGIN_PX = 40;

    const gameArea = document.getElementById('game');
    const target = document.getElementById('target');
    const timeText = document.getElementById('timeText');
    const hitsText = document.getElementById('hitsText');
    const accuracyText = document.getElementById('accuracyText');
    const hintText = document.getElementById('hintText');

    const difficulty = gameArea.dataset.difficulty;
    const settings = DIFFICULTIES[difficulty];

    if (!settings) {
        window.location.href = 'index.php';
        return;
    }

    let running = false;
    let finished = false;
    let hits = 0;
    let misses = 0;
    let hitTimes = [];
    let roundEndsAt = 0;
    let targetShownAt = 0;
    let timerId = null;

    target.style.width = settings.targetSize + 'px';
    target.style.height = settings.targetSize + 'px';
    target.draggable = false;

    function calculateScore() {
        return Math.max(0, hits * settings.pointsPerHit - misses);
    }

    function accuracyPercent() {
        const shots = hits + misses;
        return shots > 0 ? (hits / shots) * 100 : null;
    }

    function updateDisplay(now) {
        const secondsLeft = running
            ? Math.max(0, Math.ceil((roundEndsAt - now) / 1000))
            : GAME_LENGTH_MS / 1000;
        const accuracy = accuracyPercent();

        timeText.textContent = 'Time: ' + secondsLeft + ' seconds';
        hitsText.textContent = 'Hits: ' + hits;
        accuracyText.textContent = 'Accuracy: ' + (accuracy === null ? 'N/A' : accuracy.toFixed(1)) + '%';
    }

    function moveTarget() {
        const half = settings.targetSize / 2;
        const width = gameArea.clientWidth;
        const height = gameArea.clientHeight;

        const x = half + Math.random() * Math.max(0, width - settings.targetSize);
        const y = TOP_MARGIN_PX + half + Math.random() * Math.max(0, height - TOP_MARGIN_PX - settings.targetSize);

        target.style.left = x + 'px';
        target.style.top = y + 'px';
        targetShownAt = performance.now();
    }

    function startRound() {
        running = true;
        roundEndsAt = performance.now() + GAME_LENGTH_MS;

        if (hintText) {
            hintText.style.display = 'none';
        }

        moveTarget();
        timerId = setInterval(tick, 100);
        tick();
    }

    function tick() {
        const now = performance.now();

        if (now >= roundEndsAt) {
            endRound();
            return;
        }

        updateDisplay(now);
    }

    function endRound() {
        if (finished) {
            return;
        }

        finished = true;
        running = false;
        clearInterval(timerId);
        target.style.display = 'none';
        timeText.textContent = "Time: Time's Up!";

        const avgHitMs = hitTimes.length > 0
            ? Math.round(hitTimes.reduce((sum, ms) => sum + ms, 0) / hitTimes.length)
            : null;

        const result = {
            difficulty: difficulty,
            score: calculateScore(),
            hits: hits,
            misses: misses,
            avgHitMs: avgHitMs
        };

        saveResult(result);
    }

    async function saveResult(result) {
        let saveStatus = 'error';

        try {
            const response = await fetch('save_stats.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                body: JSON.stringify(result)
            });

            if (response.ok) {
                saveStatus = 'saved';
            } else if (response.status === 401) {
                saveStatus = 'guest';
            }
        } catch (err) {
        }

        sessionStorage.setItem('aimcoach:lastResult', JSON.stringify({
            ...result,
            saveStatus: saveStatus
        }));

        window.location.href = 'results.php';
    }

    gameArea.addEventListener('mousedown', function (event) {
        if (event.button !== 0 || finished) {
            return;
        }

        if (event.target.closest('a')) {
            return;
        }

        const now = performance.now();

        if (event.target === target) {
            event.preventDefault();

            if (!running) {
                startRound();
                return;
            }

            hits++;
            hitTimes.push(now - targetShownAt);
            moveTarget();
        } else if (running) {
            misses++;
        }

        updateDisplay(now);
    });

    updateDisplay(performance.now());
})();
