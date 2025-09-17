<?php
require_once __DIR__ . '/../config/database.php';

class OrderController {
    public static function createOrder($userId, $courseId) {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, course_id, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$userId, $courseId]);

        return ["message" => "Order created successfully"];
    }
}
