<?php
header('Content-Type: application/json');

include_once '../config/db.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT player_name, kills, wins, score FROM leaderboard ORDER BY score DESC";
$stmt = $db->prepare($query);
$stmt->execute();

$leaderboard = array();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $leaderboard[] = $row;
}

echo json_encode($leaderboard);
?>