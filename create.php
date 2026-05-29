<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once __DIR__ . "/config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (
    empty($data->name) ||
    empty($data->email) ||
    empty($data->phone) ||
    empty($data->course)
) {
    http_response_code(400);
    echo json_encode(["message" => "All fields are required."]);
    exit;
}

$query = "INSERT INTO students (name, email, phone, course) VALUES (:name, :email, :phone, :course)";
$stmt = $db->prepare($query);

$stmt->bindParam(":name", $data->name);
$stmt->bindParam(":email", $data->email);
$stmt->bindParam(":phone", $data->phone);
$stmt->bindParam(":course", $data->course);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Student created successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Unable to create student."]);
}
