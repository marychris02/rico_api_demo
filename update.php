<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . "/config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)) {
    http_response_code(400);
    echo json_encode(["message" => "Student ID is required."]);
    exit;
}

$query = "SELECT * FROM students WHERE id = :id LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $data->id, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(["message" => "Student not found."]);
    exit;
}

$fields = [];
$params = [":id" => $data->id];

if (!empty($data->name)) {
    $fields[] = "name = :name";
    $params[":name"] = $data->name;
}
if (!empty($data->email)) {
    $fields[] = "email = :email";
    $params[":email"] = $data->email;
}
if (!empty($data->phone)) {
    $fields[] = "phone = :phone";
    $params[":phone"] = $data->phone;
}
if (!empty($data->course)) {
    $fields[] = "course = :course";
    $params[":course"] = $data->course;
}

if (empty($fields)) {
    http_response_code(400);
    echo json_encode(["message" => "No fields to update."]);
    exit;
}

$query = "UPDATE students SET " . implode(", ", $fields) . " WHERE id = :id";
$stmt = $db->prepare($query);

foreach ($params as $key => &$val) {
    $stmt->bindParam($key, $val);
}

if ($stmt->execute()) {
    echo json_encode(["message" => "Student updated successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Unable to update student."]);
}
