<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->prepare('SELECT id, name, stops, first_trip, last_trip, fare FROM buses ORDER BY id DESC');
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as &$row) {
        $row['stops'] = json_decode($row['stops'], true) ?: [];
    }
    echo json_encode($rows);
} catch (Throwable $t) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $t->getMessage()]);
}
?>


