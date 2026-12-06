<?php
header('Content-Type: application/json');
$mysqli = new mysqli("localhost", "root", "", "erasmustsel");
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
parse_str($_SERVER['QUERY_STRING'] ?? '', $query);
$id = $query['id'] ?? null;

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $mysqli->prepare("SELECT * FROM universities WHERE university_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            echo json_encode($result->fetch_assoc());
        } else {
            $result = $mysqli->query("SELECT * FROM universities");
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $mysqli->prepare("INSERT INTO universities (university_name, country) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['university_name'], $data['country']);
        $stmt->execute();
        echo json_encode(["message" => "University added", "id" => $stmt->insert_id]);
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID required for update"]);
            break;
        }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $mysqli->prepare("UPDATE universities SET university_name=?, country=? WHERE university_id=?");
        $stmt->bind_param("ssi", $data['university_name'], $data['country'], $id);
        $stmt->execute();
        echo json_encode(["message" => "University updated"]);
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID required for delete"]);
            break;
        }
        $stmt = $mysqli->prepare("DELETE FROM universities WHERE university_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        echo json_encode(["message" => "University deleted"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}
?>
