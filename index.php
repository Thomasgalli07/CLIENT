<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
include_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Recupera tutte le misurazioni
        $stmt = $conn->prepare("SELECT * FROM measurements ORDER BY created_at DESC");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;

    case 'POST':
        // Riceve dati JSON dal client
        $data = json_decode(file_get_contents("php://input"));

        if(!empty($data->user_id) && !empty($data->type) && !empty($data->value)) {
            $query = "INSERT INTO measurements (user_id, type, value, unit) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            
            if($stmt->execute([$data->user_id, $data->type, $data->value, $data->unit])) {
                http_response_code(201);
                echo json_encode(["message" => "Misurazione salvata con successo."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Impossibile salvare i dati."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Dati incompleti."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Metodo non consentito."]);
        break;
}
?>