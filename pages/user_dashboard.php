<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<link rel="stylesheet" type="text/css" href="../css/theme.css?v=2">
<h1>Hello, <?php echo $_SESSION['username']; ?></h1>
<p style="text-align:center;">Here is the latest from the University:</p>

<div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
    <a href="announcements.php" class="brand-btn">Announcements</a>
    <a href="news.php" class="brand-btn accent">Latest News</a>
    <a href="upcoming.php" class="brand-btn">Upcoming Events</a>
</div>

<br><br>
<a href="logout.php">Logout</a>