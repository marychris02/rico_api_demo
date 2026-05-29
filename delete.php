<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . "/config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (empty($data->id) && !isset($_GET["id"])) {
    http_response_code(400);
    echo json_encode(["message" => "Student ID is required."]);
    exit;
}

$id = !empty($data->id) ? $data->id : $_GET["id"];

$query = "SELECT * FROM students WHERE id = :id LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(["message" => "Student not found."]);
    exit;
}

$query = "DELETE FROM students WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $id, PDO::PARAM_INT);

if ($stmt->execute()) {
    echo json_encode(["message" => "Student deleted successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Unable to delete student."]);
}
