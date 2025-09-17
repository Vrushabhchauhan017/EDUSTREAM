<?php
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/CourseController.php';
require_once __DIR__ . '/../controllers/OrderController.php';

header("Content-Type: application/json");

$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

if ($request == "/api/login" && $method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode(AuthController::login($data['email'], $data['password']));
}

elseif ($request == "/api/register" && $method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode(AuthController::register($data['name'], $data['email'], $data['password']));
}

elseif ($request == "/api/courses" && $method == "GET") {
    echo json_encode(CourseController::getCourses());
}

elseif ($request == "/api/order" && $method == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    echo json_encode(OrderController::createOrder($data['user_id'], $data['course_id']));
}

else {
    http_response_code(404);
    echo json_encode(["error" => "Route not found"]);
}
