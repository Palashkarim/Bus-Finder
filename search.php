<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from = isset($_POST['from']) ? trim($_POST['from']) : '';
    $to = isset($_POST['to']) ? trim($_POST['to']) : '';
    
    // Query to find buses that go from the starting point to destination
    $stmt = $pdo->prepare("SELECT * FROM buses");
    $stmt->execute();
    $buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $results = [];
    
    foreach ($buses as $bus) {
        $stops = json_decode($bus['stops'], true);
        $fromIndex = array_search($from, $stops);
        $toIndex = array_search($to, $stops);
        
        if ($fromIndex !== false && $toIndex !== false && $fromIndex !== $toIndex) {
            $start = min($fromIndex, $toIndex);
            $end = max($fromIndex, $toIndex);
            $segmentStops = array_slice($stops, $start, $end - $start + 1);
            if ($fromIndex > $toIndex) {
                $segmentStops = array_reverse($segmentStops);
            }
            $results[] = [
                'id' => $bus['id'],
                'name' => $bus['name'],
                'stops' => $stops,
                'firstTrip' => $bus['first_trip'],
                'lastTrip' => $bus['last_trip'],
                'fare' => $bus['fare'],
                'fromIndex' => $fromIndex,
                'toIndex' => $toIndex,
                'segmentStops' => $segmentStops
            ];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($results);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Optional: support GET for admin or debugging
    header('Content-Type: application/json');
    echo json_encode(['ok' => true]);
    exit;
}
?>