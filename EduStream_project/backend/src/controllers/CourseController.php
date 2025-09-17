<?php
require_once __DIR__ . '/../config/database.php';

class CourseController {
    public static function getCourses() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM courses");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
