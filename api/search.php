<?php
// api/search.php
// Accepts search filters from Flutter and returns matching files

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../php/db.php';

// Get filters from Flutter request
$file_type = $_GET['file_type'] ?? '';
$location = $_GET['location'] ?? '';
$keywords = $_GET['keywords'] ?? '';
$filename = $_GET['filename'] ?? '';
$date = $_GET['date'] ?? '';

// Build dynamic query (same as our web search!)
$sql = "SELECT * FROM media_files WHERE 1=1";
$params = [];

if (!empty($file_type)) {
    $sql .= " AND file_type = ?";
    $params[] = $file_type;
}
if (!empty($date)) {
    $sql .= " AND DATE(date_created) = ?";
    $params[] = $date;
}
if (!empty($location)) {
    $sql .= " AND location LIKE ?";
    $params[] = "%" . $location . "%";
}
if (!empty($keywords)) {
    $sql .= " AND keywords LIKE ?";
    $params[] = "%" . $keywords . "%";
}
if (!empty($filename)) {
    $sql .= " AND filename LIKE ?";
    $params[] = "%" . $filename . "%";
}

$sql .= " ORDER BY date_created DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

echo json_encode([
    "success" => true,
    "total" => count($results),
    "files" => $results
]);
?>