<?php
// db.php - PDO connection. Edit these values to match your MAMP settings.
$host = '127.0.0.1';
$port = '3306';       // change to 8889 if your MAMP MySQL uses 8889
$dbname = 'feedback_db';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    // Return JSON error and stop
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'DB connection failed: ' . $e->getMessage()]);
    exit;
}