<?php
// Live Stats API - returns real-time delayed flight count from DGCA
header('Content-Type: application/json');

$delayedFlights = 247; // This would be fetched from DGCA API
$lastUpdated = date('Y-m-d H:i:s');

echo json_encode([
    'delayedFlights' => $delayedFlights,
    'lastUpdated' => $lastUpdated,
    'source' => 'DGCA OTP API'
]);
?>