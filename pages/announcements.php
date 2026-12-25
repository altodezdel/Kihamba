<?php
$conn = mysqli_connect("localhost", "root", "", "alto");

// SQL: Filter by 'announcement' and show newest first
$sql = "SELECT * FROM updates WHERE category = 'announcement' ORDER BY date_posted DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements</title>
    <link rel="stylesheet" type="text/css" href="../css/theme.css?v=3">
    <link rel="stylesheet" type="text/css" href="../css/updates.css?v=3">
</head>
<body class="updates-page">
    <div class="page-top">
        <h1>📢 University Announcements</h1>
        <a class="brand-btn" href="../index.php">← Back to Home</a>
    </div>

    <div class="updates-list">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <span class="tag">ANNOUNCEMENT</span>
                <h2><?php echo $row['title']; ?></h2>
                <p><?php echo $row['description']; ?></p>
                <span class="date">Posted: <?php echo date('d M Y', strtotime($row['date_posted'])); ?></span>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
