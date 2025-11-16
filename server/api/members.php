<?php
header('Content-Type: application/json');

include_once '../config/db.php';

$database = new Database();
$db = $database->getConnection();

$request_method = $_SERVER['REQUEST_METHOD'];

switch ($request_method) {
    case 'GET':
        getMembers();
        break;
    case 'POST':
        addMember();
        break;
    case 'PUT':
        updateMember();
        break;
    case 'DELETE':
        deleteMember();
        break;
    default:
        header("HTTP/1.0 405 Method Not Allowed");
        break;
}

function getMembers() {
    global $db;
    $query = "SELECT * FROM members";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($members);
}

function addMember() {
    global $db;
    $data = json_decode(file_get_contents("php://input"));
    $query = "INSERT INTO members (name, rank, score) VALUES (:name, :rank, :score)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $data->name);
    $stmt->bindParam(':rank', $data->rank);
    $stmt->bindParam(':score', $data->score);
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "Member added successfully."]);
    } else {
        echo json_encode(["message" => "Unable to add member."]);
    }
}

function updateMember() {
    global $db;
    $data = json_decode(file_get_contents("php://input"));
    $query = "UPDATE members SET name = :name, rank = :rank, score = :score WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $data->id);
    $stmt->bindParam(':name', $data->name);
    $stmt->bindParam(':rank', $data->rank);
    $stmt->bindParam(':score', $data->score);
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "Member updated successfully."]);
    } else {
        echo json_encode(["message" => "Unable to update member."]);
    }
}

function deleteMember() {
    global $db;
    $data = json_decode(file_get_contents("php://input"));
    $query = "DELETE FROM members WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $data->id);
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "Member deleted successfully."]);
    } else {
        echo json_encode(["message" => "Unable to delete member."]);
    }
}
?>