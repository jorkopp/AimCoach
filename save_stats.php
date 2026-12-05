<?php

session_start();

header('Content-Type: application/json');

require_once __DIR__ . '/models/GameStatsDAO.php';

function respond($status, $message, $code = 200) {
    http_response_code($code);

    echo json_encode([
        'success' => $status,
        'message' => $message
    ]);

    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', 405);
}

if (!isset($_SESSION['user_id'])) {
    respond(false, 'Please log in first.', 401);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    respond(false, 'Invalid game data.', 400);
}

$difficulty = $data['difficulty'] ?? '';
$score = $data['score'] ?? null;
$hits = $data['hits'] ?? null;
$misses = $data['misses'] ?? null;

// Validate difficulty
$validDifficulties = ['Beginner', 'Elite', 'Challenge'];

if (!in_array($difficulty, $validDifficulties, true)) {
    respond(false, 'Invalid difficulty.', 400);
}

foreach ([$score, $hits, $misses] as $value) {
    if (!is_int($value) || $value < 0 || $value > 2147483647) {
        respond(false, 'Invalid game statistics.', 400);
    }
}

$avgHitMs = $data['avgHitMs'] ?? null;

if ($hits === 0) {
    $avgHitMs = null;
} elseif (!is_int($avgHitMs) || $avgHitMs < 0 || $avgHitMs > 30000) {
    respond(false, 'Invalid average hit time.', 400);
}

try {
    $statsDAO = new GameStatsDAO();

    $saved = $statsDAO->saveStats(
        $_SESSION['user_id'],
        $difficulty,
        $score,
        $hits,
        $misses,
        $avgHitMs
    );

    if ($saved) {
        respond(true, 'Game statistics saved successfully!');
    }

    respond(false, 'Failed to save statistics.', 500);

} catch (PDOException $e) {
    respond(false, 'Database error.', 500);
}
