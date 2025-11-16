<?php
header('Content-Type: application/json');

include_once '../config/db.php';

$database = new Database();
$db = $database->getConnection();

$requestMethod = $_SERVER["REQUEST_METHOD"];

switch ($requestMethod) {
    case 'GET':
        getTournaments();
        break;
    case 'POST':
        addTournament();
        break;
    default:
        echo json_encode(["message" => "Method not allowed"]);
        break;
}

function getTournaments() {
    global $db;
    $query = "SELECT * FROM tournaments ORDER BY date ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $tournaments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($tournaments);
}

function addTournament() {
    global $db;
    $data = json_decode(file_get_contents("php://input"));

    if (isset($data->name) && isset($data->date) && isset($data->game_mode)) {
        $query = "INSERT INTO tournaments (name, date, game_mode) VALUES (:name, :date, :game_mode)";
        $stmt = $db->prepare($query);

        $stmt->bindParam(':name', $data->name);
        $stmt->bindParam(':date', $data->date);
        $stmt->bindParam(':game_mode', $data->game_mode);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Tournament added successfully"]);
        } else {
            echo json_encode(["message" => "Unable to add tournament"]);
        }
    } else {
        echo json_encode(["message" => "Invalid input"]);
    }
}
?>