<?php
// index.php - Home Page
// This is the first page users see

// Connect to our database
require_once 'php/db.php';

// Count how many files of each type we have
// This is like asking "how many images are in the filing cabinet?"

$counts = [];
$types = ['image', 'video', 'audio', 'document'];

foreach ($types as $type) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM media_files WHERE file_type = ?");
    $stmt->execute([$type]);
    $counts[$type] = $stmt->fetchColumn();
}

// Get the 6 most recently added files
$stmt = $pdo->query("SELECT * FROM media_files ORDER BY date_created DESC LIMIT 6");
$recent_files = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multimedia Database</title>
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

<!-- Main Content -->
<div class="container">

    <!-- Welcome Card -->
    <div class="card" style="text-align:center; padding: 40px;">
        <h2 style="font-size:26px; color:#333;">
            Welcome to Multimedia Database 🎉
        </h2>
        <p style="color:#777; margin-top:10px;">
            Store, manage and search all your media files in one place
        </p>
    </div>

    <!-- Statistics Cards -->
    <div style="display:grid; grid-template-columns: repeat(4,1fr); gap:20px; margin-bottom:25px;">

        <!-- Images Count -->
        <div class="card" style="text-align:center; padding:20px;">
            <div style="font-size:40px;">🖼️</div>
            <h3 style="font-size:28px; color:#667eea;">
                <?php echo $counts['image']; ?>
            </h3>
            <p style="color:#777;">Images</p>
        </div>

        <!-- Videos Count -->
        <div class="card" style="text-align:center; padding:20px;">
            <div style="font-size:40px;">🎥</div>
            <h3 style="font-size:28px; color:#667eea;">
                <?php echo $counts['video']; ?>
            </h3>
            <p style="color:#777;">Videos</p>
        </div>

        <!-- Audio Count -->
        <div class="card" style="text-align:center; padding:20px;">
            <div style="font-size:40px;">🎵</div>
            <h3 style="font-size:28px; color:#667eea;">
                <?php echo $counts['audio']; ?>
            </h3>
            <p style="color:#777;">Audio</p>
        </div>

        <!-- Documents Count -->
        <div class="card" style="text-align:center; padding:20px;">
            <div style="font-size:40px;">📄</div>
            <h3 style="font-size:28px; color:#667eea;">
                <?php echo $counts['document']; ?>
            </h3>
            <p style="color:#777;">Documents</p>
        </div>

    </div>

    <!-- Recently Added Files -->
    <div class="card">
        <h2>📂 Recently Added Files</h2>

        <?php if (empty($recent_files)): ?>
            <!-- Show this if no files uploaded yet -->
            <div style="text-align:center; padding:40px; color:#aaa;">
                <div style="font-size:50px;">📭</div>
                <p style="margin-top:10px;">No files uploaded yet.</p>
                <a href="upload.php" class="btn" style="margin-top:15px; display:inline-block;">
                    Upload Your First File
                </a>
            </div>

        <?php else: ?>
            <!-- Show files in a grid if they exist -->
            <div class="media-grid">
                <?php foreach ($recent_files as $file): ?>
                    <div class="media-card">

                        <!-- Show preview based on file type -->
                        <?php if ($file['file_type'] === 'image'): ?>
                            <img src="<?php echo htmlspecialchars($file['file_path']); ?>"
                                 alt="<?php echo htmlspecialchars($file['filename']); ?>">
                        <?php elseif ($file['file_type'] === 'video'): ?>
                            <div class="media-card-icon">🎥</div>
                        <?php elseif ($file['file_type'] === 'audio'): ?>
                            <div class="media-card-icon">🎵</div>
                        <?php else: ?>
                            <div class="media-card-icon">📄</div>
                        <?php endif; ?>

                        <div class="media-card-body">
                            <!-- File type badge -->
                            <span class="badge badge-<?php echo $file['file_type']; ?>">
                                <?php echo strtoupper($file['file_type']); ?>
                            </span>

                            <!-- File name -->
                            <h3><?php echo htmlspecialchars($file['filename']); ?></h3>

                            <!-- Location -->
                            <?php if ($file['location']): ?>
                                <p>📍 <?php echo htmlspecialchars($file['location']); ?></p>
                            <?php endif; ?>

                            <!-- Date -->
                            <p>📅 <?php echo date('d M Y', strtotime($file['date_created'])); ?></p>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div><!-- end container -->

</body>
</html>