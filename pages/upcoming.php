<?php
$conn = mysqli_connect("localhost", "root", "", "alto");

// SQL: Show all saved upcoming events in date order
$sql = "SELECT * FROM updates WHERE category IN ('upcoming', 'event') ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Events</title>
    <link rel="stylesheet" type="text/css" href="../css/theme.css?v=3">
    <link rel="stylesheet" type="text/css" href="../css/updates.css?v=3">
</head>
<body class="updates-page">
    <div class="page-top">
        <h1>🗓 Upcoming Events</h1>
        <a class="brand-btn" href="../index.php">← Back to Home</a>
    </div>

    <div class="updates-list">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="news-card">
                <div class="content">
                    <span class="tag">UPCOMING EVENT</span>
                    <h2><?php echo $row['title']; ?></h2>
                    <p><?php echo $row['description']; ?></p>
                    <span class="date">Event Date: <?php echo date('F j, Y', strtotime($row['event_date'])); ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
