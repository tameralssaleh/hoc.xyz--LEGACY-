<?php

include "php/database.php";

$searchTerm = $_GET["search_term"];
$searchCategory = $_GET["search_category"];

if (!isset($searchTerm) || !isset($searchCategory)) {
    $stmt = $conn->prepare("SELECT * FROM Forums ORDER BY db_date DESC LIMIT 50");
    $stmt->execute();
    $result = $stmt->get_result();
}
else {
    $stmt = $conn->prepare("SELECT * FROM Forums WHERE $searchCategory LIKE ?");
    $searchTermQuery = "%" . $searchTerm . "%";
    $stmt->bind_param("s", $searchTermQuery);
    $stmt->execute();
    $result = $stmt->get_result();
}


$fileExtensionToLanguage = array(
    "py" => "Python",
    "java" => "Java",
    "class" => "Java Class File",
    "json" => "JSON",
    "txt" => "Text",
    "env" => "Environment Table",
    "c" => "C",
    "cpp" => "C++",
    "cs" => "C#",
    "js" => "JavaScript",
    "html" => "HTML",
    "css" => "CSS",
    "rb" => "Ruby",
    "php" => "PHP",
    "swift" => "Swift",
    "go" => "Go",
    "ts" => "TypeScript",
    "rs" => "Rust",
    "kt" => "Kotlin",
    "r" => "R",
    "pl" => "Perl",
    "sh" => "Shell",
    "sql" => "SQL",
    "dart" => "Dart",
    "scala" => "Scala",
    "lua" => "Lua"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="styles/menubar.css">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/filesforums.css">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>
    <title>Script Files</title>
</head>
<body class="any">
    <nav>
        <ul class="menu-list">
            <li class="menu-item"><img class="banner" src="images/banner.png" alt="HoC banner"></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/home" class="menu-link" id="index">Home</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/forums" class="menu-link" id="forums">Forums</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/projects" class="menu-link" id="projects">Projects</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/script-files" class="menu-link" id="scripts">Scripts</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/dashboard" class="menu-link" id="dashboard">Dashboard</a></li>
        </ul>
    </nav>
    <main>
        <div class="side-bar">
            <h1>Welcome to The House of Code Forums</h1>
            <i class="fa-solid fa-file"></i>
            <p class="text">On this page, you will find numerous forums all uploaded by users on the House of Code community.</p>
            <p class="text">Have a question related to code? Stuck on a problem? Or just want to converse with the House of Code community in general? Create a forum and receive replies from other community members!</p>
            <p class="text">Note: Creating forums require you to have an <a href="https://houseofcode.xyz/signup">account</a> with House of Code. Your forum must also comply with House of Code's <a href="https://houseofcode.xyz/terms">Terms of Service</a>.</p>
            <button onclick="window.location.href='https://houseofcode.xyz/upload-forum'">Upload</button>
        </div>
        <div class="container">
            <div class="search-area">
                <p class="text">Search for uploaded forums!</p>
                <div class="search-bar">
                    <input type="search" placeholder="Search..." id="searchTermQuery">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <select id="searchCategorySelector">
                    <option value="null">Select Category</option>
                    <option value="author">By Author</option>
                    <option value="title">By Title</option>
                    <option value="language">By Language</option>
                </select>
            </div>
            
            <!-- Forum Link Cards -->

            <?php 
            while ($row = $result->fetch_assoc()) {
                $title = $row["title"];
                $body = $row["body"];
                $extension = $row["extension"];
                $author = $row["author"];
                $authorId = $row["user_id"];
                $authorDisplayName = $row["author"];
                $forumId = $row["id"];

                // Determine language based on file extension
                $language = isset($extension) ? $fileExtensionToLanguage[$extension] : "No File";
            ?>
            <div class="link-card">
                <div class="header">
                    <h3><?php echo htmlspecialchars($title); ?></h3>
                    <h3><?php echo $language; ?></h3>
                </div>
                <p class="text"><?php echo htmlspecialchars($body); ?></p>
                <p class="text">By <a href="#"><?php echo htmlspecialchars($author); ?></a></p>
            </div>
            <?php
            }
            ?>
        </div>
    </main>
</body> 
<script src="scripts/contentoverlap.js"></script>
<script src="scripts/menubar.js"></script>
</html>
