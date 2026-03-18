You said:
<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php";

session_start();

$id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve and sanitize user inputs
    $firstName = trim($_POST["first_name"] ?? "");
    $lastName = trim($_POST["last_name"] ?? "");
    $displayName = trim($_POST["display_name"] ?? "");
    $bio = trim(filter_input(INPUT_POST, "bio", FILTER_SANITIZE_STRING));
    $github = trim($_POST["github"] ?? "");
    $discord = trim($_POST["discord"] ?? "");
    $twitter = trim($_POST["twitter"] ?? "");

    // Check if any of the fields are blank or empty strings
    if (empty($firstName) || empty($lastName) || empty($displayName)) {
        echo "Please fill in all *required* fields.";
        exit;
    }

    if (strlen($bio) > 300) {
        echo "Bio cannot exceed 300 characters.";
    } 

    // For profile photo
    $base_path = $_SERVER["DOCUMENT_ROOT"] . DIRECTORY_SEPARATOR . "cdn.houseofcode.xyz" . DIRECTORY_SEPARATOR . "users";
    $target_path = null; // Default to null if no file is uploaded

    // Check if a file is uploaded
    if (isset($_FILES["pfp"]) && $_FILES["pfp"]["error"] === UPLOAD_ERR_OK) {
        $file = $_FILES["pfp"];

        // Create user folder for storing files
        $user_folder = create_user_folder($base_path, $id, "pfp");

        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

        $target_path = $user_folder . DIRECTORY_SEPARATOR . "photo." . $extension;

        // Validate file extension (only jpg/jpeg allowed)
        
        $allowed_extensions = ["jpg", "jpeg"];
        if (!in_array($extension, $allowed_extensions) || strpos($file["name"], '..') !== false) {
            echo "The filetype of the uploaded profile photo is invalid. Only jpg and jpeg are allowed.";
            exit;
        }

        // Validate if the uploaded file is an actual image
        $image_info = getimagesize($file["tmp_name"]);
        if ($image_info === false) {
            echo "The uploaded file is not a valid image.";
            exit;
        }

        // Move the uploaded file to the target directory
        if (move_uploaded_file($file["tmp_name"], $target_path)) {
            header("Location: ../settings.php?code=121");
        }
    }

    $db = new DatabaseConnection();
    $conn = $db->get_connection();

    if ($target_path === null) {
        // Update user data in the database without profile photo path
        $stmt = $conn->prepare("UPDATE Users SET first_name = ?, last_name = ?, display_name = ?, bio = ?, github = ?, discord = ?, twitter =? WHERE id =?");
        $stmt->bind_param("ssssssss", $firstName, $lastName, $displayName, $bio, $github, $discord, $twitter, $id);
    }
    else {
        // Update user data in the database (including profile photo path if uploaded)
        $stmt = $conn->prepare("UPDATE Users SET first_name = ?, last_name = ?, display_name = ?, bio = ?, pfp_path = ?, github = ?, discord = ?, twitter = ? WHERE id = ?");
        $stmt->bind_param("sssssssss", $firstName, $lastName, $displayName, $bio, $target_path, $github, $discord, $twitter, $id);
    }

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            header("Location: ../settings.php?code=120");
            $_SESSION["first_name"] = $firstName;
            $_SESSION["last_name"] = $lastName;
            $_SESSION["display_name"] = $displayName;
            $_SESSION["bio"] = $bio;
            $_SESSION["pfp_path"] = $target_path ;
            $_SESSION["github"] = $github;
            $_SESSION["discord"] = $discord;
            $_SESSION["twitter"] = $twitter;
        } else {
            echo "No changes were made to your profile.";
        }
    } else {
        echo "Error saving profile data: " . $stmt->error;
    }
}

$db->close_connection();

?>