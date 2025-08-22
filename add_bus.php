<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['busName']) ? trim($_POST['busName']) : '';
    $rawStops = isset($_POST['busStops']) ? $_POST['busStops'] : '';
    $stops = preg_split('/[\n,]+/', $rawStops);
    $stops = array_values(array_filter(array_map('trim', $stops), function($s) { return $s !== ''; }));
    $stopsJson = json_encode($stops);
    
    // Set default values
    $firstTrip = '6:00 AM';
    $lastTrip = '10:00 PM';
    $fare = '৳20-৳40';
    
    header('Content-Type: application/json');
    if ($name === '' || count($stops) < 2) {
        echo json_encode(['success' => false, 'message' => 'Please provide a bus name and at least two stops.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO buses (name, stops, first_trip, last_trip, fare) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $stopsJson, $firstTrip, $lastTrip, $fare]);
        echo json_encode(['success' => true, 'message' => 'Bus added successfully!']);
    } catch (Throwable $t) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Server error: ' . $t->getMessage()]);
    }
    exit;
}
?>