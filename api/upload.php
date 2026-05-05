<?php
// api/upload.php
// Accepts file upload from Flutter and saves to database

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once '../php/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "POST method required"]);
    exit;
}

$filename = $_POST['filename'] ?? '';
$annotations = $_POST['annotations'] ?? '';
$keywords = $_POST['keywords'] ?? '';
$location = $_POST['location'] ?? '';
$date = $_POST['date_created'] ?? date('Y-m-d');

if (empty($filename) || !isset($_FILES['media_file'])) {
    echo json_encode(["success" => false, "message" => "Missing filename or file"]);
    exit;
}

$original = $_FILES['media_file']['name'];
$tmp = $_FILES['media_file']['tmp_name'];
$size = $_FILES['media_file']['size'];
$ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));

// Detect file type
$image_types = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
$video_types = ['mp4', 'avi', 'mov', 'mkv', 'wmv'];
$audio_types = ['mp3', 'wav', 'aac', 'ogg', 'flac'];
$document_types = ['pdf', 'doc', 'docx', 'txt', 'xlsx', 'pptx'];

if (in_array($ext, $image_types))
    $file_type = 'image';
elseif (in_array($ext, $video_types))
    $file_type = 'video';
elseif (in_array($ext, $audio_types))
    $file_type = 'audio';
elseif (in_array($ext, $document_types))
    $file_type = 'document';
else {
    echo json_encode(["success" => false, "message" => "Unsupported file type"]);
    exit;
}

$new_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $original);
$upload_path = '../uploads/' . $new_name;
$db_path = 'uploads/' . $new_name;

if (move_uploaded_file($tmp, $upload_path)) {
    $stmt = $pdo->prepare("
        INSERT INTO media_files
        (filename, file_type, file_path, file_size, date_created, annotations, keywords, location)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$filename, $file_type, $db_path, $size, $date, $annotations, $keywords, $location]);

    echo json_encode([
        "success" => true,
        "message" => "File uploaded successfully",
        "file_type" => $file_type,
        "file_id" => $pdo->lastInsertId()
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to save file"]);
}
?>