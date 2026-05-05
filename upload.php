<?php
// upload.php - File Upload Page
require_once 'php/db.php';

$success = '';
$error = '';

// This runs when the user clicks the Upload button
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get the text information the user typed
    $filename = trim($_POST['filename']);
    $annotations = trim($_POST['annotations']);
    $keywords = trim($_POST['keywords']);
    $location = trim($_POST['location']);
    $date_created = $_POST['date_created'];

    // Check if a file was actually selected
    if (!isset($_FILES['media_file']) || $_FILES['media_file']['error'] === 4) {
        $error = "Please select a file to upload!";

    } elseif (empty($filename)) {
        $error = "Please enter a filename!";

    } else {

        // Get file information
        $original_name = $_FILES['media_file']['name'];
        $file_size = $_FILES['media_file']['size'];
        $file_tmp = $_FILES['media_file']['tmp_name'];
        $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        // Determine file type based on extension
        // This is the UNIFORMITY principle in action!
        // We treat all files the same way regardless of type
        $image_types = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        $video_types = ['mp4', 'avi', 'mov', 'mkv', 'wmv', 'flv'];
        $audio_types = ['mp3', 'wav', 'aac', 'ogg', 'flac', 'm4a'];
        $document_types = ['pdf', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'ppt', 'pptx'];

        if (in_array($file_ext, $image_types)) {
            $file_type = 'image';
        } elseif (in_array($file_ext, $video_types)) {
            $file_type = 'video';
        } elseif (in_array($file_ext, $audio_types)) {
            $file_type = 'audio';
        } elseif (in_array($file_ext, $document_types)) {
            $file_type = 'document';
        } else {
            $error = "File type not supported! Please upload an image, video, audio or document.";
        }

        // Only continue if no error so far
        if (empty($error)) {

            // Create a unique filename to avoid duplicates
            // Example: 1699123456_myphoto.jpg
            $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $original_name);
            $upload_path = 'uploads/' . $new_filename;

            // Move file from temporary location to our uploads folder
            if (move_uploaded_file($file_tmp, $upload_path)) {

                // File saved! Now save metadata to database
                // This is like filling in the library catalog card
                $stmt = $pdo->prepare("
                    INSERT INTO media_files 
                    (filename, file_type, file_path, file_size, date_created, annotations, keywords, location)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $filename,
                    $file_type,
                    $upload_path,
                    $file_size,
                    $date_created,
                    $annotations,
                    $keywords,
                    $location
                ]);

                $success = "✅ File uploaded successfully! 
                            Type: " . strtoupper($file_type);

            } else {
                $error = "❌ Failed to save file. Check uploads folder permissions!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Media - Multimedia Database</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <h1>🎬 Multimedia Database</h1>
        <div>
            <a href="index.php">🏠 Home</a>
            <a href="upload.php">📤 Upload</a>
            <a href="search.php">🔍 Search</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>📤 Upload Media File</h2>

            <!-- Show success message if upload worked -->
            <?php if ($success): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- Show error message if something went wrong -->
            <?php if ($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Upload Form -->
            <form method="POST" enctype="multipart/form-data">

                <!-- File picker -->
                <label>Select Media File (Image, Video, Audio or Document)</label>
                <input type="file" name="media_file"
                    accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx">

                <div class="form-grid">
                    <!-- Filename -->
                    <div>
                        <label>File Name / Title</label>
                        <input type="text" name="filename" placeholder="e.g. Lake Langano Sunset" required>
                    </div>

                    <!-- Location -->
                    <div>
                        <label>Location</label>
                        <input type="text" name="location" placeholder="e.g. Haramaya, Ethiopia">
                    </div>
                </div>

                <div class="form-grid">
                    <!-- Date Created -->
                    <div>
                        <label>Date Created</label>
                        <input type="date" name="date_created" value="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <!-- Keywords -->
                    <div>
                        <label>Keywords (separate with commas)</label>
                        <input type="text" name="keywords" placeholder="e.g. nature, lake, Ethiopia, sunset">
                    </div>
                </div>

                <!-- Annotations -->
                <label>Annotations / Notes</label>
                <textarea name="annotations" rows="3" placeholder="Write any notes about this file..."></textarea>

                <!-- Submit Button -->
                <button type="submit" class="btn">📤 Upload File</button>

            </form>
        </div>
    </div>

</body>

</html>