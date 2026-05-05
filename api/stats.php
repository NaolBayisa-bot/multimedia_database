<?php
// api/stats.php
// Returns count of each media type as JSON
// Flutter calls this to show the home page statistics

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once '../php/db.php';

$counts = [];
$types = ['image', 'video', 'audio', 'document'];

foreach ($types as $type) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM media_files WHERE file_type = ?");
    $stmt->execute([$type]);
    $counts[$type] = (int) $stmt->fetchColumn();
}

echo json_encode([
    "success" => true,
    "counts" => $counts
]);
?>