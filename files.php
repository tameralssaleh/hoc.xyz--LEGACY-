<?php

include "php/config.php";

$db = new DatabaseConnection();
$conn = $db->get_connection();

$searchTerm = "%" . trim($_GET['search-term'] ?? "") . "%";

if (!isset($searchTerm)) {
    $stmt = $conn->prepare("SELECT * FROM Files ORDER BY date DESC LIMIT 50");
    $stmt->execute();
    $result = $stmt->get_result();
}
else {
    $stmt = $conn->prepare("SELECT * FROM Files WHERE title LIKE ?");
    $stmt->bind_param("s", $searchTerm);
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
    <title>Script & Files</title>
</head>
<body class="any">
    <nav>
        <ul class="menu-list">
            <li class="menu-item"><img class="banner" src="images/banner.png" alt="HoC banner"></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/home" class="menu-link" id="index">Home</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/forums" class="menu-link" id="forums">Forums</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/projects" class="menu-link" id="projects">Projects</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/script-files" class="menu-link" id="scripts">Scripts</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/developers" class="menu-link" id="developers">Developers</a></li>
            <li class="menu-item"><a href="https://www.houseofcode.xyz/dashboard" class="menu-link" id="dashboard">Dashboard</a></li>
        </ul>
    </nav>
    <main>
        <div class="side-bar">
            <h1>Welcome to House of Code's Files & Scripts Catalog</h1>
            <i class="fa-solid fa-file"></i>
            <p class="text">On this page, you will find numerous files and scripts all uploaded by users on the House of Code community.</p>
            <p class="text">Interested in uploading and sharing your own code file or script to the House of Code community? Click the link down below!</p>
            <p class="text">Note: Uploading code files and scripts require you to have an <a href="https://houseofcode.xyz/signup">account</a> with House of Code. Your upload must also comply with House of Code's <a href="https://houseofcode.xyz/terms">Terms of Service</a>.</p>
            <button onclick="window.location.href='https://houseofcode.xyz/upload-file'">Upload</button>
        </div>
        <div class="container">
            <div class="search-area">
                <p class="text">Search for uploaded code files & scripts!</p>
                <div class="search-bar">
                    <input type="search" placeholder="Search..." id="searchTermQuery">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <button onclick="window.location.href = 'files.php?search-term=' + document.getElementById('searchTermQuery').value;">Search</button>
            </div>
            <!-- File Link Cards -->
            <?php
            if ($result->num_rows === 0) {
                echo "<h3>No results found.</h3>";
            } else {
                while ($row = $result->fetch_assoc()) {
                    $title = $row["title"];
                    $description = $row["description"];
                    $extension = $row["extension"];
                    $author = $row["author"];
                    $authorId = $row["user_id"];
                    $authorDisplayName = $row["author"];
                    $fileId = $row["id"];
                ?>
                <div class="link-card" onclick="window.location.href='view-file.php?id=<?php echo htmlspecialchars($fileId); ?>'">
                    <div class="header">
                        <h3><?php echo htmlspecialchars($title); ?></h3>
                        <h3><?php echo $fileExtensionToLanguage[htmlspecialchars($extension)]; ?></h3>
                    </div>
                    <p class="text"><?php echo htmlspecialchars($description); ?></p>
                    <p class="text">By <a href="https://houseofcode.xyz/<?php echo htmlspecialchars($author); ?>"><?php echo htmlspecialchars($author); ?></a></p>
                </div>
                <?php
                }
            } 
            ?>
        </div>
    </main>
    
</body> 
<script src="scripts/contentoverlap.js"></script>
<script src="scripts/menubar.js"></script>
</html>

<?php 
$db->close_connection(); 
?>