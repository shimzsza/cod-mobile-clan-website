<?php
header("Content-Type: application/json");

$request_method = $_SERVER["REQUEST_METHOD"];

switch ($request_method) {
    case 'GET':
        // Handle GET requests
        if (isset($_GET['route'])) {
            $route = $_GET['route'];
            switch ($route) {
                case 'members':
                    include_once 'api/members.php';
                    break;
                case 'tournaments':
                    include_once 'api/tournaments.php';
                    break;
                case 'leaderboard':
                    include_once 'api/leaderboard.php';
                    break;
                default:
                    echo json_encode(["message" => "Route not found"]);
                    break;
            }
        } else {
            echo json_encode(["message" => "No route specified"]);
        }
        break;

    case 'POST':
        // Handle POST requests
        if (isset($_GET['route'])) {
            $route = $_GET['route'];
            switch ($route) {
                case 'members':
                    include_once 'api/members.php';
                    break;
                case 'tournaments':
                    include_once 'api/tournaments.php';
                    break;
                case 'leaderboard':
                    include_once 'api/leaderboard.php';
                    break;
                default:
                    echo json_encode(["message" => "Route not found"]);
                    break;
            }
        } else {
            echo json_encode(["message" => "No route specified"]);
        }
        break;

    default:
        echo json_encode(["message" => "Method not allowed"]);
        break;
}
?>