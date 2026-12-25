<?php 
session_start(); 
// Safety check: If not logged in, send them back to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: pages/login.php");
    exit();
}

 
?>


<?php 
$path = "";
include 'pages/header.php'; ?>
<link rel="stylesheet" type="text/css" href="css/index.css?v=3">

<div class="welcome-bar">
    <div class="welcome-greeting">
        <span class="welcome-eyebrow">ALTOKIHAMBA | PORTFOLIO</span>
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    </div>
    <?php if(!empty($_SESSION['profile_pic'])): ?>
            <img class="welcome-logo" src="store/<?php echo $_SESSION['profile_pic']; ?>" alt="Profile logo">
        <?php else: ?>
            <img class="welcome-logo" src="store/profile.png" alt="Profile logo">
        <?php endif; ?>
</div>

<div class="welcome-marquee">
    <marquee behavior="alternate" scrollamount="8">WARMLY WELCOME, VISIT!!!!</marquee>
</div>

<div id="image-i">
    <img src="images/my.jpg" alt="Alto Desdery Kihamba">
    <div class="hero-copy">
        <h2>Am, <i>Alto Desdery Kihamba</i>...</h2>
        <p>Welcome to my portfolio.<br>
        In this portfolio, you will be able to visit different pages.<br>
        Within those pages there are many things that will make you feel right to visit my portfolio.</p>
    </div>
</div>

<section class="MM">
    <article class="title-group">
        <small>OFFICIAL UPDATES</small>
        <h2>Announcements</h2>
        <p>Important notices, examination timetables and campus updates from the university.</p>
        <a class="brand-btn" href="pages/announcements.php?category=announcement">View All</a>
    </article>

    <article class="title-group">
        <small>WHAT'S HAPPENING</small>
        <h2>Latest News</h2>
        <p>Campus stories, student achievements and the newest happenings around the department.</p>
        <a class="brand-btn" href="pages/news.php?category=news">View All</a>
    </article>

    <article class="title-group">
        <small>STAY AHEAD</small>
        <h2>Upcoming Events</h2>
        <p>Workshops, exhibitions and important events coming up on the calendar soon.</p>
        <a class="brand-btn" href="pages/upcoming.php?category=upcoming">View All</a>
    </article>
</section>

<?php include 'pages/footer.php'; ?>
