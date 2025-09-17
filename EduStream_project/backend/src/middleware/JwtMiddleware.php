<?php
require_once __DIR__ . '/../config/jwt.php';

function authMiddleware($token) {
    $decoded = verifyJWT($token);
    if ($decoded) {
        return $decoded->user_id;
    } else {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }
}
