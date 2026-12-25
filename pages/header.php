<?php $root = isset($path) ? $path : ''; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Altokihamba | Portfolio</title>
    <link rel="stylesheet" type="text/css" href="<?php echo $root; ?>css/theme.css?v=2">
    <link rel="stylesheet" type="text/css" href="<?php echo $root; ?>css/style1.css?v=3">
</head>
<body class="site-body">
    <nav class="nav-container">
        <ul>
            <li>
                <span>Home Page</span>
                <ul>
                     <li><a href="<?php echo $root; ?>index.php">Home</a></li>
                </ul>
            </li>
            <li>
                <span>About Me</span>
                <ul>
                     <li><a href="<?php echo $root; ?>pages/aboutme.php">Developer</a></li>

                </ul>
            </li>
            <li>
                <span>Tasks</span>
                <ul>
                     <li><a href="<?php echo $root; ?>pages/Project.php">Add Upload</a></li>
                    <li><a href="<?php echo $root; ?>pages/users.php">Registered Members</a></li>
                    <li><a href="<?php echo $root; ?>pages/logout.php">Logout</a></li>
                </ul>
            </li>
            <li>
                <span>Contact</span>
                <ul>
                    <li><a href="<?php echo $root; ?>pages/message.php">Contact Form</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- <div class="content-spacer"></div> -->
