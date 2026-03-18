<?php

include "php/config.php";

$db = new DatabaseConnection();
$conn = $db->get_connection();

if (isset($_GET["search-term"]) && !empty($_GET["search-term"])) {
    $searchTerm = "%". trim($_GET["search-term"] ?? "") . "%";
    
    $stmt = $conn->prepare("SELECT * FROM Users WHERE display_name LIKE ?");
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
}
else {
    $stmt = $conn->prepare("SELECT * FROM Users ORDER BY contributions_count LIMIT 50");
    $stmt->execute();
    $result = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html>
    <head>  
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Developers</title>
        <link rel="stylesheet" href="styles/menubar.css">
        <link rel="stylesheet" href="styles/styles.css">
        <link rel="stylesheet" href="styles/people.css">
        <link rel="shortcut icon" type="x-icon" href="images/logo.png">
        <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>
    </head>
    <body>
        <nav>
            <ul class="menu-list">
                <li class="menu-item"><img class="banner" src="images/banner.png" alt="HoC banner"></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/home" class="menu-link" id="index">Home</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/forums" class="menu-link" id="forums">Forums</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/projects" class="menu-link" id="projects">Projects</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/uploaded-files" class="menu-link" id="scripts">Scripts</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/developers" class="menu-link" id="developers">Developers</a></li>
                <li class="menu-item"><a href="https://www.houseofcode.xyz/dashboard" class="menu-link" id="dashboard">Dashboard</a></li>
            </ul>
        </nav>
        <main>
            <div class="search-area">
                <p class="text">Search for uploaded code files & scripts!</p>
                <div class="search-bar">
                    <input type="search" placeholder="Search..." id="searchTermQuery">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <button onclick="window.location.href = 'people.php?search-term=' + document.getElementById('searchTermQuery').value;">Search</button>
            </div>
            <div class="container">
                <?php
                if ($result->num_rows === 0) {
                    echo "<h3>No results found.</h3>";
                } 
                else {
                    while ($row = $result->fetch_assoc()) {
                        $pfpPath = $row["pfp_path"];
                        if (!$pfpPath) {
                            $pfpPath = "images/no_pfp.jpg";
                        }
                        $displayName = $row["display_name"];
                        $joinDate = db_date_format($row["join_date"]);
                        ?>
                        <div class="link-card" onclick="window.location.href='https://houseofcode.xyz/<?php echo htmlspecialchars($displayName); ?>'">
                            <img src="<?php echo htmlspecialchars(str_replace("/home/bskoc8s5b4rj/public_html/", "", $pfpPath)); ?>" alt="pfp">
                            <h3><?php echo htmlspecialchars($displayName); ?></h3>
                            <p class="text"><?php echo htmlspecialchars($joinDate); ?></p>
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
?>