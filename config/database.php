<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $db = "workshop_db";

    $conn = new mysqli($host, $username, $password, $db);

    if ($conn->connect_error) {
        die(json_encode([
            "status" => 500,
            "message" => "Database connection failed"
        ]));
    }
    // ensure connection uses UTF-8 (utf8mb4) for Thai and emoji
    if (! $conn->set_charset('utf8mb4')) {
        // fallback: try to set names
        $conn->query("SET NAMES 'utf8mb4'");
    }
?>
