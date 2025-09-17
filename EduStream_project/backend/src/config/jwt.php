<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function generateJWT($userId) {
    $payload = [
        "iss" => "edustream",
        "iat" => time(),
        "exp" => time() + (60*60),
        "user_id" => $userId
    ];
    return JWT::encode($payload, getenv('JWT_SECRET'), 'HS256');
}

function verifyJWT($token) {
    try {
        return JWT::decode($token, new Key(getenv('JWT_SECRET'), 'HS256'));
    } catch (Exception $e) {
        return false;
    }
}
