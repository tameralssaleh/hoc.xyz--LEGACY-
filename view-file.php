<?php

// Enable error reporting
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

include "php/config.php";

$db = new DatabaseConnection();
$conn = $db->get_connection();

// Initialize fileContent
$fileContent = "";

if (isset($_GET["id"])) {
    $author_id = urldecode($_GET["id"]);
    // Prepare the query to find the file, description, and date
    $stmt = $conn->prepare("SELECT * FROM Files WHERE id = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("s", $author_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $author = $row["author"];
        $user_id = $row["user_id"];
        $title = $row["title"];
        $description = $row["description"];
        $filename = $row["filename"];
        $extension = $row["extension"];
        $path = $row["path"];
        $date = $row["date"];
        $file_content = file_get_contents($path);
        $formatted_file_content = nl2br(htmlspecialchars($file_content));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism.min.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.js"></script>
    <!-- Other Languages-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-csharp.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-cpp.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-c.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-java.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-lua.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-ruby.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-sql.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-rust.min.js"></script>

    <link rel="stylesheet" href="styles/menubar.css">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/file.css">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">

    <title><?php echo htmlspecialchars($title); ?> by <?php echo htmlspecialchars($author); ?></title>
</head>
<body class="any">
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
        <div class="side-bar">
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <h3>Uploaded by <a href=""><?php  echo htmlspecialchars($author); ?></a></h3>
            <h4><?php echo db_date_format($date); ?></h4>
            <h2>Description:</h2>
            <p class="text"><?php echo htmlspecialchars($description); ?></p>
            <div class="buttons">
                    <button onclick="copyFileContents();">Copy Code <i class="fa-solid fa-copy"></i></button>
                    <button onclick="downloadFile('<?php echo $user_id; ?>', '<?php echo $filename; ?>');">Download <i class="fa-solid fa-download"></i></button>
            </div>
        </div>
        <div class="container">
            <div class="inner">
                <pre class="language-<?php echo $extension; ?>"><code class="line-numbers" id="fileContents"><?php echo $formatted_file_content; ?></code></pre>
                <p class="text">Powered by Prism 1.29.0 | Current syntax highlighting supports Python, JavaScript, HTML, CSS, Java, Lua, Ruby, Rust, SQL, C#, C++, & C.</p>
            </div>
        </div>
    </main>
</body>
<script src="scripts/contentoverlap.js"></script>
<script src="scripts/menubar.js"></script>
<script src="scripts/file.js"></script>
</html>

<?php 
$db->close_connection(); 
?>