<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    // If not, redirect to the login page
    header("Location: https://www.houseofcode.xyz/login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/upload.css">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>
    <title>Upload File</title>
</head>
<body class="any">
    <main>
        <form action="php/_upload_forum.php" method="post" enctype="multipart/form-data">
            <h1>Upload Forum</h1>
            <label for="title">Title (max 50; <strong id="titleCharacterCount">0</strong>):</label>
            <input name="title" type="text" id="title" placeholder="Write a Meaningful Title." required>
            <label for="body">Body (max 1000; <strong id="bodyCharacterCount">0</strong>):</label>
            <textarea name="body" id="body" placeholder="This is the body of your forum; what do you want to talk about?" style="resize: none;"></textarea>
            <div class="dragover" id="dragDropArea">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <h2>Drag & Drop to Upload File</h2>
                <span>OR</span>
                <input type="file" id="fileInput" name="file_input" hidden required>
                <button id="browseFileBtn">Browse File</button>
            </div>
            <p class="text" id="fileName">No File Selected.</p>
            <button type="submit">Upload Forum!</button>
            <p class="text terms-notice">Please ensure that your upload complies with our <a href="">Terms of Service</a>.</p>
        </form>
    </main>
</body>
<script src="scripts/upload.js"></script>
<script src="scripts/contentoverlap.js"></script>
<script src="scripts/menubar.js"></script>
</html>