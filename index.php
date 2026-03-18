<?php

include "php/config.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = new DatabaseConnection();
$conn = $db->get_connection();

$userCountQuery = $conn->query("SELECT COUNT(*) as total FROM Users");
if ($row = $userCountQuery->fetch_assoc()) {
    $userCount = $row["total"];
}
$fileCountQuery = $conn->query("SELECT COUNT(*) as total FROM Files");
if ($row = $fileCountQuery->fetch_assoc()) {
    $fileCount = $row["total"];
}
$forumCountQuery = $conn->query("SELECT COUNT(*) as total FROM Forums");
if ($row = $forumCountQuery->fetch_assoc()) {
    $forumCount = $row["total"];
}

?>

<!DOCTYPE html>
<html>
    <head>  
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>House of Code</title>
        <link rel="stylesheet" href="styles/menubar.css">
        <link rel="stylesheet" href="styles/styles.css">
        <link rel="shortcut icon" type="x-icon" href="images/logo.png">
        <link rel="stylesheet" href="styles/homepage.css">
    </head>
    <body class="home">
        <ul class="menu-list">
            <li class="menu-item"><img class="banner" src="images/banner.png" alt="HoC banner"></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/home" class="menu-link" id="index">Home</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/forums" class="menu-link" id="forums">Forums</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/projects" class="menu-link" id="projects">Projects</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/uploaded-files" class="menu-link" id="scripts">Scripts</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/developers" class="menu-link" id="developers">Developers</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/dashboard" class="menu-link" id="dashboard">Dashboard</a></li>
        </ul>
        <main>
            <h1>House of Code</h1>
            <h2>Create, share, and collaborate on new projects and ideas!</h2>
            <p class="text">This website is going under a major overhaul, and not all pages are currently available. As of this time, House of Code's official website is expected to be soon *fully* back online in February of 2025.</p>
            <p class="text">Join the community!</p>
            <div class="acc-card">
                <h2>Create Account, or Login.</h2>
                <div class="buttons">
                    <button onclick="window.location.href='create-account.html'">Create Account</button>
                    <button onclick="window.location.href='login.html'">Login</button>
                </div>
                <p class="text">When you create an account with House of Code, you are agreeing and abiding by our <a href="">Terms of Service.</a></p>
            </div>
            <div class="stats">
                <h2>Users: <strong><?php echo $userCount; ?></strong></h2>
                <h2>Files: <strong><?php echo $fileCount; ?></strong></h2>
                <h2>Forums: <strong><?php echo $forumCount; ?></strong></h2>
            </div>
        </main>
    </body>
    <script src="scripts/contentoverlap.js"></script>
    <script src="scripts/menubar.js"></script>
</html>

<?php
$db->close_connection(); 
?>