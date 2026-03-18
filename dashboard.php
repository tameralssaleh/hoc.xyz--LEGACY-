<?php

include "php/config.php";

session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    // If not, redirect to the login page
    header("Location: https://www.houseofcode.xyz/login");
    exit();
}
$display_name = htmlspecialchars($_SESSION["display_name"]);
$first_name = htmlspecialchars($_SESSION["first_name"]);
$last_name = htmlspecialchars($_SESSION["last_name"]);
$email = $_SESSION["email"];

// Retrieve other profile information for logged in user.

$db = new DatabaseConnection();
$conn = $db->get_connection();

$stmt = $conn->prepare("SELECT * FROM Users WHERE email_address = ?");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $user_id = $row["id"];
        $following_count = $row["following_count"];
        $followers_count = $row["followers_count"];
        $likes_count = $row["likes_count"];
        $replies_count = $row["replies_count"];
        $files_count = $row["files_count"];
        $forums_count = $row["forums_count"];
        $projects_count = $row["projects_count"];
        $contributions_count = $row["contributions_count"];
        $pfp_img_path = $row["pfp_path"];

        $stmt->close();
    }
    else {
        echo "User data does not exist.";
    }
}
else {
    echo "Error retrieving user data. (Cannot execute SQL query)";
}

$file_stmt = $conn->prepare("SELECT * FROM Files WHERE user_id = ? ORDER BY date DESC LIMIT 1");
$file_stmt->bind_param("s", $user_id);

if ($file_stmt->execute()) {
    $file_result = $file_stmt->get_result();
}

$forum_stmt = $conn->prepare("SELECT * FROM Forums WHERE user_id = ? ORDER BY date DESC LIMIT 1");
$forum_stmt->bind_param("s", $user_id);

if ($forum_stmt->execute()) {
    $forum_result = $forum_stmt->get_result();
}

$pfp_stmt = $conn->prepare("SELECT pfp_path FROM Users WHERE email_address = ?");
$pfp_stmt->bind_param("s", $email);
$pfp_stmt->execute();
$pfp_stmt->bind_result($photoSource);
$pfp_stmt->fetch();
$pfp_stmt->close();

if (!$photoSource) {
    $photoSource = "images/no_pfp.jpg";
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard</title>
        <link rel="stylesheet" href="styles/styles.css">
        <link rel="stylesheet" href="styles/dashboard.css">
        <link rel="shortcut icon" type="x-icon" href="images/logo.png">
        <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>
        <title>Dashboard</title>
    </head>
    <body class="dashboard">
        <main>
            <div class="side-bar">
                <div class="profile">
                    <img class="profile-photo" src="<?php echo htmlspecialchars(str_replace("/home/bskoc8s5b4rj/public_html/", "", $photoSource)); ?>" alt="pfp">
                    <p class="text"><?php echo $first_name . " " . $last_name; ?></p>
                </div>
                <div class="menu">
                    <div class="menu-item">
                        <a href="https://houseofcode.xyz/<?php echo $display_name; ?>">View Profile</a>
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="menu-item">
                        <a href="#">Your Files</a>
                        <i class="fas fa-folder"></i>
                    </div>
                    <div class="menu-item">
                        <a href="#">Your Forums</a>
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="menu-item">
                        <a href="#">Your Projects</a>
                    <i class="fa-duotone fa-solid fa-diagram-project"></i>
                    </div>
                    <div class="menu-item">
                        <a href="settings.php">Settings</a>
                        <i class="fas fa-cog"></i>
                    </div>
                    <div class="menu-item">
                        <a href="index.php">Home</a>
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="menu-item">
                        <a href="php/logout.php">Logout</a>
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                </div>
            </div>
            <div class="dash">
                <div class="header">
                    <div class="welcome">
                        <h2>Welcome, <?php echo $display_name; ?>!</h2>
                        <p class="text">Enjoy our new updated UI!</p>
                    </div>
                    <div class="search">
                        <div class="search-bar">
                            <input id="searchBar" type="search" placeholder="Search...">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <div class="search-menu" id="searchMenu">
                            <div class="search-item" onclick="window.location.href='people.php?search-term=' + document.getElementById('searchBar').value;">
                                <p class="text">... in People</p>
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div class="search-item" onclick="window.location.href='files.php?search-term=' + document.getElementById('searchBar').value;">
                                <p class="text">... in Uploaded Files</p>
                                <i class="fa-solid fa-file"></i>
                            </div>
                            <div class="search-item">
                                <p class="text">... in Forums</p>
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="search-item">
                                <p class="text">... in Projects</p>
                                <i class="fa-duotone fa-solid fa-diagram-project"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="upper">
                    <div class="recent-activity">
                        <h2>Recent Activity</h2>
                        <div class="rec-act-cards">
                            <?php 
                            while ($row = $file_result->fetch_assoc()) {
                                $title = $row["title"];
                                $date = $row["date"];
                                $id = $row["id"];
                            ?>
                            <div class="link-card" onclick="window.location.href='https://www.houseofcode.xyz/view-file.php?id=<?php echo htmlspecialchars($id); ?>';">
                                <div class="top">
                                    <p class="text">File</p>
                                    <i class="fa-solid fa-file"></i>
                                </div>
                                <p class="text"><?php echo htmlspecialchars($title);?></p>
                                <p class="text-date"><?php echo db_date_format($date);?></p>
                            </div>
                            <?php                                
                            }
                            ?>

                            <!-- <div class="link-card">
                                <div class="top">
                                    <p class="text">Forum</p>
                                    <i class="fa-solid fa-comments"></i>
                                </div>
                                <p class="text">"How to create..."</p>
                                <p class="text-date">Uploaded 10/20/2024</p>
                            </div>
                            <div class="link-card">
                                <div class="top">
                                    <p class="text">Project</p>
                                    <i class="fa-solid fa-diagram-project"></i>
                                </div>
                                <p class="text">"Paramath"</p>
                                <p class="text-date">Uploaded 10/20/2024</p>
                            </div> -->
                        </div>
                    </div>
                    <div class="action">
                        <h2>What would you like to do?</h2>
                        <div class="link-card" onclick="window.location.href='upload-file.php';">
                            <p class="text card-text">Upload a File</p>
                            <i class="fa-solid fa-file"></i>
                        </div>
                        <div class="link-card">
                            <p class="text card-text">Create a Forum (N/A)</p>
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="link-card">
                            <p class="text card-text">Create a New Project (N/A)</p>
                            <i class="fa-solid fa-diagram-project"></i>
                        </div>
                    </div>
                </div>
                <div class="lower">
                    <div class="profile-metrics">
                        <h2>Your Profile Metrics</h2>
                        <div class="metrics">
                            <div class="metric">
                                <p class="text">Files</p>
                                <p class="value"><?php echo $files_count; ?></p>
                            </div>
                            <div class="metric">
                                <p class="text">Forums (N/A)</p>
                                <p class="value"><?php echo $forums_count; ?></p>
                            </div>
                            <div class="metric">
                                <p class="text">Projects (N/A)</p>
                                <p class="value"><?php echo $projects_count; ?></p>
                            </div>
                            <div class="metric">
                                <p class="text">Followers (N/A)</p>
                                <p class="value"><?php echo $followers_count; ?></p>
                            </div>
                            <div class="metric">
                                <p class="text">Following (N/A)</p>
                                <p class="value"><?php echo $following_count; ?></p>
                            </div>
                            <div class="metric">
                                <p class="text">Likes (N/A)</p>
                                <p class="value"><?php echo $likes_count; ?></p>
                            </div>
                            <div class="metric">
                                <p class="text">Contributions</p>
                                <p class="value"><?php echo $contributions_count; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>  
<script src="scripts/dashboard.js"></script>
</html>

<?php 
$db->close_connection(); 
?>