<?php

require_once __DIR__ . '/../db/Database.php';

class GameStatsDAO {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Save a player's game results
    public function saveStats($userId, $difficulty, $score, $hits, $misses, $avgHitMs = null) {

        $totalShots = $hits + $misses;

        $accuracy = $totalShots > 0
            ? ($hits / $totalShots) * 100
            : 0;

        $sql = "INSERT INTO game_stats
                (user_id, difficulty, score, hits, misses, accuracy, avg_hit_ms)
                VALUES
                (:user_id, :difficulty, :score, :hits, :misses, :accuracy, :avg_hit_ms)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':difficulty' => $difficulty,
            ':score' => $score,
            ':hits' => $hits,
            ':misses' => $misses,
            ':accuracy' => $accuracy,
            ':avg_hit_ms' => $avgHitMs
        ]);
    }

    // Retrieve all game results for a player
    public function getUserStats($userId) {
        $sql = "SELECT * FROM game_stats
                WHERE user_id = :user_id
                ORDER BY played_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }

    // Retrieve a player's highest score
    public function getHighScore($userId) {
        $sql = "SELECT MAX(score) AS high_score
                FROM game_stats
                WHERE user_id = :user_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchColumn() ?? 0;
    }
}
