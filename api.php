<?php
// api.php
header('Content-Type: application/json');
require_once 'db.php';

// Read raw JSON body (frontend sends JSON)
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    // fallback to POST form data
    $data = $_POST;
}

$action = $data['action'] ?? $_GET['action'] ?? null;

if (!$action) {
    echo json_encode(['success' => false, 'error' => 'No action provided']);
    exit;
}

try {
    if ($action === 'create') {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $rating = (int)($data['rating'] ?? 0);
        $comment = trim($data['comment'] ?? '');

        if ($name === '' || $email === '' || $rating < 1 || $rating > 5) {
            echo json_encode(['success' => false, 'error' => 'Invalid input']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO feedbacks (name, email, rating, comment) VALUES (:name, :email, :rating, :comment)");
        $stmt->execute([':name'=>$name, ':email'=>$email, ':rating'=>$rating, ':comment'=>$comment]);
        $id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("SELECT * FROM feedbacks WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        $row = $stmt->fetch();

        echo json_encode(['success' => true, 'data' => $row]);
        exit;
    }

    if ($action === 'read') {
        // optional server-side sorting parameters
        $order_by = $data['order_by'] ?? null; // 'rating' or 'date'
        $order = strtoupper($data['order'] ?? 'DESC');
        $allowed_order_by = ['rating' => 'rating', 'date' => 'created_at'];

        $sql = "SELECT * FROM feedbacks";
        if ($order_by && array_key_exists($order_by, $allowed_order_by)) {
            $col = $allowed_order_by[$order_by];
            $order = ($order === 'ASC') ? 'ASC' : 'DESC';
            $sql .= " ORDER BY {$col} {$order}";
        } else {
            $sql .= " ORDER BY created_at DESC";
        }

        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $rows]);
        exit;
    }

    if ($action === 'update') {
        $id = (int)($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $rating = (int)($data['rating'] ?? 0);
        $comment = trim($data['comment'] ?? '');

        if ($id <= 0 || $name === '' || $email === '' || $rating < 1 || $rating > 5) {
            echo json_encode(['success' => false, 'error' => 'Invalid input for update']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE feedbacks SET name = :name, email = :email, rating = :rating, comment = :comment WHERE id = :id");
        $stmt->execute([':name'=>$name, ':email'=>$email, ':rating'=>$rating, ':comment'=>$comment, ':id'=>$id]);

        $stmt = $pdo->prepare("SELECT * FROM feedbacks WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        $row = $stmt->fetch();
        echo json_encode(['success' => true, 'data' => $row]);
        exit;
    }

    if ($action === 'delete') {
        $id = (int)($data['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid id']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        echo json_encode(['success' => true, 'deleted_id' => $id]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}