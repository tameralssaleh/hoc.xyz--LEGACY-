<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php";

session_start(); 

if (!isset($_SESSION["user_id"]) || empty($_SESSION["user_id"])) {
    header("Location: https://www.houseofcode.xyz/login");
    return;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base_path = $_SERVER["DOCUMENT_ROOT"] . DIRECTORY_SEPARATOR . "cdn.houseofcode.xyz" . DIRECTORY_SEPARATOR . "users" . DIRECTORY_SEPARATOR;
    $user_id = $_SESSION["user_id"];
    $display_name = $_SESSION["display_name"]; 

    // Create user folder if it doesn't exist
    $user_folder = create_user_folder($base_path, $user_id, "forum_uploads");

    if (isset($_FILES["file_input"])) {
        $file = $_FILES["file_input"];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            echo "Error uploading file: " . $file["error"];
            return;
        }

        // Create a sanitized, but unique filename.
        $sanitized_filename = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($file["name"]));
        $target_path = $user_folder . DIRECTORY_SEPARATOR . $sanitized_filename;

        $extension = strtolower(pathinfo($sanitized_filename, PATHINFO_EXTENSION));
        $allowed_extensions = [
            "py", "js", "php", "java", "class", "jar", "c", "h", "cpp", "cc", "cxx", "hpp",
            "hh", "cs", "rb", "go", "swift", "m", "mm", "kt", "kts", "r", "pl", "pm",
            "sql", "html", "htm", "css", "sass", "scss", "json", "xml", "yaml", "yml",
            "tex", "sh", "bash", "zsh", "ps1", "bat", "Makefile", "dockerfile", "vhdl",
            "vhd", "v", "sv", "sml", "hs", "scala", "erl", "hrl", "ex", "exs", "fs",
            "fsi", "fsx", "cob", "cbl", "f90", "f95", "f03", "f08", "for", "f77",
            "rpg", "rpgle", "awk", "tcl", "st", "adb", "ads", "d", "hcl", "groovy", "nim"
        ];
        $mime_type = mime_content_type($file["tmp_name"]);

        if (!in_array($extension, $allowed_extensions) || strpos($sanitized_filename, '..') !== false || !in_array($mime_type, ['text/plain', 'application/octet-stream'])) {
            echo "Invalid file type.";
            return;
        }

        if (file_exists($target_path)) {
            echo "This file already exists.";
            return;
        }

        if (move_uploaded_file($file["tmp_name"], $target_path)) {
            echo "File uploaded successfully.";

            // Upload forum with file.
            $forum_title = $_POST["title"];
            $forum_body = $_POST["body"];

            $stmt = $conn->prepare("INSERT INTO Forums (user_id, author, title, body, filename, extension, path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $user_id, $display_name, $forum_title, $forum_body, $sanitized_filename, $extension, $target_path);
            if ($stmt->execute()) {
                echo "Forum saved successfully.";
            } else {
                echo "Error saving forum: " . $stmt->error;
            }
        } else {
            echo "Error moving uploaded file.";
        }
    } else {
        // Upload forum without file
        $forum_title = $_POST["title"];
        $forum_body = $_POST["body"];

        $db = new DatabaseConnection();
        $conn = $db->get_connection();

        $stmt = $conn->prepare("INSERT INTO Forums (user_id, author, title, body) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $user_id, $display_name, $forum_title, $forum_body);
        if ($stmt->execute()) {
            echo "Forum saved successfully.";
        } else {
            echo "Error saving forum: " . $stmt->error;
        }
    }
}

$db->close_connection();

?>
