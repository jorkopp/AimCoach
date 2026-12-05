<?php
session_start();

require_once __DIR__ . '/models/GameStatsDAO.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$statsDAO = new GameStatsDAO();

$userId = $_SESSION['user_id'];
$stats = $statsDAO->getUserStats($userId);
$highScore = $statsDAO->getHighScore($userId) ?? 0;

$totalGames = count($stats);

$averageAccuracy = $totalGames > 0
    ? array_sum(array_column($stats, 'accuracy')) / $totalGames
    : 0;

$hitTimes = array_filter(
    array_column($stats, 'avg_hit_ms'),
    fn($ms) => $ms !== null
);

$averageHitMs = count($hitTimes) > 0
    ? array_sum($hitTimes) / count($hitTimes)
    : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game History</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        body {
            background-color: #cce6fa;
            font-family: Arial, sans-serif;
            color: #2f4b58;
        }

        .historyContainer {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .summary {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .statCard {
            flex: 1;
            min-width: 150px;
            background-color: white;
            border: 2px solid #2f4b58;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 14px;
            border: 1px solid #a8c4cf;
            text-align: center;
        }

        th {
            background-color: #a8c4cf;
        }

        .tableContainer {
            overflow-x: auto;
        }
    </style>
</head>

<body>

    <div class="historyContainer">

        <a href="index.php">Home</a> |
        <a href="logout.php">Logout</a>

        <h1>Player History</h1>

        <p>Welcome, 
            <?php echo htmlspecialchars($_SESSION['username']); ?>
        </p>

        <div class="summary">

            <div class="statCard">
                <h3>Total Games</h3>
                <h1><?php echo $totalGames; ?></h1>
            </div>

            <div class="statCard">
                <h3>High Score</h3>
                <h1><?php echo $highScore; ?></h1>
            </div>

            <div class="statCard">
                <h3>Average Game Accuracy</h3>
                <h1>
                    <?php echo number_format($averageAccuracy, 2); ?>%
                </h1>
            </div>

            <div class="statCard">
                <h3>Average Hit Time</h3>
                <h1>
                    <?php echo $averageHitMs !== null ? round($averageHitMs) . ' ms' : '–'; ?>
                </h1>
            </div>

        </div>

        <h2>Previous Games</h2>

        <div class="tableContainer">
        <table>
            <tr>
                <th>Difficulty</th>
                <th>Score</th>
                <th>Hits</th>
                <th>Misses</th>
                <th>Accuracy</th>
                <th>Avg Hit Time</th>
                <th>Date</th>
            </tr>

            <?php foreach ($stats as $game): ?>
                <tr>
                    <td><?php echo htmlspecialchars($game['difficulty']); ?></td>
                    <td><?php echo $game['score']; ?></td>
                    <td><?php echo $game['hits']; ?></td>
                    <td><?php echo $game['misses']; ?></td>
                    <td><?php echo $game['accuracy']; ?>%</td>
                    <td><?php echo $game['avg_hit_ms'] !== null ? (int) $game['avg_hit_ms'] . ' ms' : '–'; ?></td>
                    <td><?php echo htmlspecialchars($game['played_at']); ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($stats)): ?>
                <tr>
                    <td colspan="7">No games played yet.</td>
                </tr>
            <?php endif; ?>

        </table>
        </div>

    </div>

</body>
</html>
