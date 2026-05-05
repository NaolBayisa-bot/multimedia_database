<?php
// search.php - Search & Query Page
// This is the HEART of our Multimedia Database
// It demonstrates the PRINCIPLE OF UNIFORMITY
// One search system works for ALL file types!

require_once 'php/db.php';

$results = [];
$searched = false;
$total = 0;

// This runs when user clicks the Search button
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searched = true;

    // Get what the user typed in each filter
    $filter_type = trim($_POST['file_type']);
    $filter_date = trim($_POST['date_created']);
    $filter_location = trim($_POST['location']);
    $filter_keywords = trim($_POST['keywords']);
    $filter_filename = trim($_POST['filename']);

    // Start building our SQL query
    // We start with a base query and ADD filters as needed
    // This is how flexible search works!
    $sql = "SELECT * FROM media_files WHERE 1=1";
    $params = [];

    // Add file type filter if user selected one
    if (!empty($filter_type)) {
        $sql .= " AND file_type = ?";
        $params[] = $filter_type;
    }

    // Add date filter if user picked a date
    if (!empty($filter_date)) {
        $sql .= " AND DATE(date_created) = ?";
        $params[] = $filter_date;
    }

    // Add location filter if user typed a location
    // LIKE means "contains" - so "Haramaya" finds "Near Haramaya"
    if (!empty($filter_location)) {
        $sql .= " AND location LIKE ?";
        $params[] = "%" . $filter_location . "%";
    }

    // Add keywords filter
    if (!empty($filter_keywords)) {
        $sql .= " AND keywords LIKE ?";
        $params[] = "%" . $filter_keywords . "%";
    }

    // Add filename filter
    if (!empty($filter_filename)) {
        $sql .= " AND filename LIKE ?";
        $params[] = "%" . $filter_filename . "%";
    }

    // Add ordering - newest files first
    $sql .= " ORDER BY date_created DESC";

    // Run the query!
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
    $total = count($results);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - Multimedia Database</title>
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

        <!-- Search Form Card -->
        <div class="card">
            <h2>🔍 Search Media Files</h2>
            <p style="color:#777; margin-bottom:20px;">
                Use any combination of filters below to find your files.
                Leave filters empty to search everything.
            </p>

            <form method="POST">

                <div class="form-grid">

                    <!-- File Type Filter -->
                    <div>
                        <label>📁 File Type</label>
                        <select name="file_type">
                            <option value="">-- All Types --</option>
                            <option value="image" <?php echo (isset($_POST['file_type']) && $_POST['file_type'] === 'image') ? 'selected' : ''; ?>>🖼️ Image</option>
                            <option value="video" <?php echo (isset($_POST['file_type']) && $_POST['file_type'] === 'video') ? 'selected' : ''; ?>>🎥 Video</option>
                            <option value="audio" <?php echo (isset($_POST['file_type']) && $_POST['file_type'] === 'audio') ? 'selected' : ''; ?>>🎵 Audio</option>
                            <option value="document" <?php echo (isset($_POST['file_type']) && $_POST['file_type'] === 'document') ? 'selected' : ''; ?>>📄 Document</option>
                        </select>
                    </div>

                    <!-- Date Filter -->
                    <div>
                        <label>📅 Date Created</label>
                        <input type="date" name="date_created"
                            value="<?php echo isset($_POST['date_created']) ? htmlspecialchars($_POST['date_created']) : ''; ?>">
                    </div>

                    <!-- Location Filter -->
                    <div>
                        <label>📍 Location</label>
                        <input type="text" name="location" placeholder="e.g. Haramaya"
                            value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
                    </div>

                    <!-- Keywords Filter -->
                    <div>
                        <label>🔑 Keywords</label>
                        <input type="text" name="keywords" placeholder="e.g. nature, lake"
                            value="<?php echo isset($_POST['keywords']) ? htmlspecialchars($_POST['keywords']) : ''; ?>">
                    </div>

                </div>

                <!-- Filename Filter -->
                <label>📝 Filename / Title</label>
                <input type="text" name="filename" placeholder="e.g. Lake Langano"
                    value="<?php echo isset($_POST['filename']) ? htmlspecialchars($_POST['filename']) : ''; ?>">

                <!-- Search Button -->
                <button type="submit" class="btn">🔍 Search Database</button>

            </form>
        </div>

        <!-- Search Results -->
        <?php if ($searched): ?>
            <div class="card">
                <h2>📊 Search Results</h2>

                <!-- Show how many results found -->
                <?php if ($total === 0): ?>
                    <div style="text-align:center; padding:40px; color:#aaa;">
                        <div style="font-size:50px;">🔎</div>
                        <p style="margin-top:10px;">No files found matching your search.</p>
                        <p style="font-size:13px;">Try different keywords or clear some filters.</p>
                    </div>

                <?php else: ?>
                    <p class="results-count">
                        Found <?php echo $total; ?> file(s) matching your search
                    </p>

                    <!-- Results Grid -->
                    <div class="media-grid">
                        <?php foreach ($results as $file): ?>
                            <div class="media-card">

                                <!-- Preview based on file type -->
                                <!-- UNIFORMITY: same card layout for ALL file types! -->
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

                                    <!-- Filename -->
                                    <h3 title="<?php echo htmlspecialchars($file['filename']); ?>">
                                        <?php echo htmlspecialchars($file['filename']); ?>
                                    </h3>

                                    <!-- Location -->
                                    <?php if ($file['location']): ?>
                                        <p>📍 <?php echo htmlspecialchars($file['location']); ?></p>
                                    <?php endif; ?>

                                    <!-- Date -->
                                    <p>📅 <?php echo date('d M Y', strtotime($file['date_created'])); ?></p>

                                    <!-- Keywords -->
                                    <?php if ($file['keywords']): ?>
                                        <p>🔑 <?php echo htmlspecialchars($file['keywords']); ?></p>
                                    <?php endif; ?>

                                    <!-- Annotations -->
                                    <?php if ($file['annotations']): ?>
                                        <p style="font-size:11px; color:#999; margin-top:5px;">
                                            📝 <?php echo htmlspecialchars(substr($file['annotations'], 0, 80)); ?>...
                                        </p>
                                    <?php endif; ?>

                                    <!-- File size -->
                                    <p style="font-size:11px; color:#bbb;">
                                        💾 <?php echo round($file['file_size'] / 1024, 1); ?> KB
                                    </p>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>