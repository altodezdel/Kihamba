<?php
// Database connection (update with your InfinityFree details later)
$conn = mysqli_connect("localhost", "root", "", "alto");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM updates ORDER BY date_posted DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latest Updates</title>
    <link rel="stylesheet" type="text/css" href="../css/theme.css?v=3">
    <link rel="stylesheet" type="text/css" href="../css/updates.css?v=3">
</head>
<body class="updates-page">

<div class="page-top">
    <h1>Dashboard Updates</h1>
    <a class="brand-btn" href="../index.php">← Back to Home</a>
</div>

<div class="updates-list">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="news-card">
            <div class="content">
                <span class="badge <?php echo $row['category']; ?> tag"><?php echo $row['category']; ?></span>
                <h2><?php echo $row['title']; ?></h2>
                <p><?php echo $row['description']; ?></p>

                <?php if($row['category'] == 'event' || $row['category'] == 'upcoming'): ?>
                    <p><strong>🗓 Event Date:</strong> <?php echo $row['event_date']; ?></p>
                <?php endif; ?>
                
                <span class="date">Posted on: <?php echo date('M d, Y', strtotime($row['date_posted'])); ?></span>
            </div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
