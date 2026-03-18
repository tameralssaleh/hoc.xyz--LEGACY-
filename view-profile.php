<?php

include "php/config.php";

$db = new DatabaseConnection();
$conn = $db->get_connection();

$displayName = trim($_GET["display_name"] ?? "");

if ($displayName) {
    $stmt = $conn->prepare("SELECT * FROM Users WHERE display_name = ?");
    $stmt->bind_param("s", $displayName);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $userId = $row["id"];
            $firstName = $row["first_name"];
            $lastName = $row["last_name"];
            $bio = $row["bio"];
            $github = $row["github"];
            $discord = $row["discord"];
            $twitter = $row["twitter"];
            $followers = $row["followers_count"];
            $following = $row["following_count"];
            $contributions = $row["contributions_count"];
            $likes = $row["likes_count"];
            $joined = db_date_format($row["join_date"]);
            if (!$bio) {
                $bio = "No bio.";
            }

            $photoSource = $row["pfp_path"];
            if (!$photoSource) {
                $photoSource = "images/no_pfp.jpg";
            }
            $isNamesPrivate = $row["show_names"];
            if ($isNamesPrivate == 0) {
                $firstName = "";
                $lastName = "";
            }
        }
        else {
            // If user does not exist, send to page not found.
            header("Location: https://houseofcode.xyz/page-not-found");
            $db->close_connection();
            exit();
        }
    }
    else {
        echo "Uh oh.. Looks like an error occurred while trying to retrieve user data.";
        $db->close_connection();
        exit();
    }
}
else {
    // If no name is present, send them to profiles/developers page.
    header("Location: https://houseofcode.xyz/developers");
    $db->close_connection();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($displayName); ?></title>
        <link rel="stylesheet" href="styles/menubar.css">
        <link rel="stylesheet" href="styles/styles.css">
        <link rel="stylesheet" href="styles/profile.css">
        <link rel="shortcut icon" type="x-icon" href="images/logo.png">
        <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>
    </head>
    <body>
        <nav>
            <ul class="menu-list">
                <li class="menu-item"><img class="banner" src="images/banner.png" alt="HoC banner"></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/home" class="menu-link" id="index">Home</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/forums" class="menu-link" id="forums">Forums</a></li>
                <li class="menu-item"><a href="https://www.houseofcdoe.xyz/projects" class="menu-link" id="projects">Projects</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/uploaded-files" class="menu-link" id="scripts">Scripts</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/developers" class="menu-link" id="developers">Developers</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/dashboard" class="menu-link" id="dashboard">Dashboard</a></li>
            </ul>
        </nav>
        <main>
            <div class="side-bar">
                <img class="profile-photo" src="<?php echo htmlspecialchars(str_replace("/home/bskoc8s5b4rj/public_html/", "", $photoSource)); ?>" alt="pfp">
                <h1><?php echo htmlspecialchars($displayName); ?></h1>
                <div class="names">
                    <h3><?php echo htmlspecialchars($firstName); ?></h3>
                    <h3><?php echo htmlspecialchars($lastName); ?></h3>
                </div>
                <p class="text"><?php echo htmlspecialchars($bio); ?></p>
                <div class="metrics">
                    <div class="metric">
                        <p class="text">Followers:</p>
                        <strong><?php echo htmlspecialchars($followers); ?></strong>
                    </div>
                    <div class="metric">
                        <p class="text">Following:</p>
                        <strong><?php echo htmlspecialchars($following); ?></strong>
                    </div>
                    <div class="metric">
                        <p class="text">Likes:</p>
                        <strong><?php echo htmlspecialchars($likes); ?></strong>
                    </div>
                    <div class="metric">
                        <p class="text">Contributions:</p>
                        <strong><?php echo htmlspecialchars($contributions); ?></strong>
                    </div>
                </div>
                <div class="connections">
                    <?php if ($twitter) {?> <img onclick="window.location.href='<?php echo htmlspecialchars($twitter); ?>'" src="styles/icons/x-white.png" alt="x-icon"> <?php } ?>
                    <?php if ($github) {?> <img onclick="window.location.href='<?php echo htmlspecialchars($github); ?>'"  src="styles/icons/github-mark-white.png" alt="github"> <?php }?>
                    <?php if ($discord) {?> <img onclick="window.location.href='<?php echo htmlspecialchars($discord); ?>'"  src="styles/icons/discord.png" alt="discord"> <?php }?>
                </div>
            </div>
            <div class="container">
                <h1>Recent Activity</h1>
                <div class="activity-list">
                    <div class="activity-items">
                        <h3>Uploaded Files</h3>
                        <?php
                        $stmt = $conn->prepare("SELECT id, title, description, extension FROM Files WHERE user_id = ? ORDER BY date DESC LIMIT 5");
                        $stmt->bind_param("s", $userId);
                        if ($stmt->execute()) {
                            $result = $stmt->get_result();
                            if ($result->num_rows === 0) { 
                                echo "<i class='fa-sharp-duotone fa-solid fa-ban' style='font-size: 400px;'></i>";
                            } else {
                                while ($row = $result->fetch_assoc()) {
                                    $title = $row["title"];
                                    $description = $row["description"];
                                    $extension = $row["extension"];
                                    $id = $row["id"];
                                    $language = extension_to_language($extension);
                                    ?>
                                    <div class="link-card" onclick="window.location.href='view-file.php?id=<?php echo htmlspecialchars($id); ?>'">
                                        <div class="header">
                                            <h2><?php echo htmlspecialchars($title); ?></h2>
                                            <h2 class="language">(<?php echo htmlspecialchars($language); ?>)</h2>
                                        </div>
                                        <p class="text"><?php echo htmlspecialchars($description); ?></p>
                                    </div>
                                <?php
                                }
                            }
                        } else {
                            echo "<p>Error executing query.</p>";
                        }
                        ?>
                    </div>
                    <div class="activity-items">
                        <h3>Forums</h3>
                        <?php
                        $stmt = $conn->prepare("SELECT title, body, extension FROM Forums WHERE user_id = ? ORDER BY date DESC LIMIT 5");
                        $stmt->bind_param("s", $userId);
                        if ($stmt->execute()) {
                            $result = $stmt->get_result();
                            if ($result->num_rows === 0) { // Corrected this line
                                echo "<i class='fa-sharp-duotone fa-solid fa-ban' style='font-size: 400px;'></i>";
                            } else {
                                while ($row = $result->fetch_assoc()) {
                                    $title = $row["title"];
                                    $description = $row["description"];
                                    $extension = $row["extension"];
                                    $language = extension_to_language($extension);
                                    ?>
                                    <div class="link-card">
                                        <div class="header">
                                            <h2><?php echo htmlspecialchars($title); ?></h2>
                                            <h2 class="language">(<?php echo htmlspecialchars($language); ?>)</h2>
                                        </div>
                                        <p class="text"><?php echo htmlspecialchars($description); ?></p>
                                    </div>
                                <?php
                                }
                            }
                        } else {
                            echo "<p>Error executing query.</p>";
                        }
                        ?>
                    </div>
                    <div class="activity-items">
                        <h3>Projects</h3>
                        <?php
                        $stmt = $conn->prepare("SELECT title, body, extension FROM Forums WHERE user_id = ? ORDER BY date DESC LIMIT 5");
                        $stmt->bind_param("s", $userId);
                        if ($stmt->execute()) {
                            $result = $stmt->get_result();
                            if ($result->num_rows === 0) { // Corrected this line
                                echo "<i class='fa-sharp-duotone fa-solid fa-ban' style='font-size: 400px;'></i>";
                            } else {
                                while ($row = $result->fetch_assoc()) {
                                    $title = $row["title"];
                                    $description = $row["description"];
                                    $extension = $row["extension"];
                                    $language = extension_to_language($extension);
                                    ?>
                                    <div class="link-card">
                                        <div class="header">
                                            <h2><?php echo htmlspecialchars($title); ?></h2>
                                            <h2 class="language">(<?php echo htmlspecialchars($language); ?>)</h2>
                                        </div>
                                        <p class="text"><?php echo htmlspecialchars($description); ?></p>
                                    </div>
                                <?php
                                }
                            }
                        } else {
                            echo "<p>Error executing query.</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </main>
    </body>    
    <script src="scripts/contentoverlap.js"></script>
    <script src="scripts/menubar.js"></script>
</html>

<?php 
$db->close_connection(); 
?>