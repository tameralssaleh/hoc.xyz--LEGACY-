<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "database.php";

session_start();

$display_name = $_SESSION["display_name"];

// Create user folder.

function make_user_folder($base_path, $username) {
    $user_folder = $base_path. DIRECTORY_SEPARATOR. $username;
    if (!is_dir($user_folder)) {
        mkdir($user_folder, 0777, true);
    }
    return $user_folder;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["photo"])) {
        if ($_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
            // Root path for user profile photos
            $base_path = $_SERVER["DOCUMENT_ROOT"] . DIRECTORY_SEPARATOR . "cdn.houseofcode.xyz" . DIRECTORY_SEPARATOR . "users";
            // Get user folder
            $user_pfp_path = make_user_folder($base_path, $display_name) . DIRECTORY_SEPARATOR . "profile_photo.jpeg";

            $allowedMimeTypes = ['image/jpeg', 'image/png'];
            // Check if file type is allowed. If not, return error message and exit.
            if (!in_array($_FILES["photo"]["type"], $allowedMimeTypes)) {
                echo "Invalid file type. Only JPG and PNG files are allowed.";
                exit;
            }

            // Get temp path for photo.
            $profile_photo = $_FILES["photo"]["tmp_name"];

            // Move uploaded profile photo to user's folder.
            if (move_uploaded_file($profile_photo, $user_pfp_path)) {
                echo "Profile Photo uploaded and updated.";
            }
            else {
                echo "Error: Unable to move uploaded profile photo.";
                exit;
            }
        } 
        else {
            echo "Error with file: ". $_FILES["photo"]["error"];
        }
    }
    else {
        echo "No profile photo was attached.";
        exit;
    }

    // Update pfp_path in the database to save the file location.

    $stmt = $conn->prepare("UPDATE Users SET pfp_path = ? WHERE email_address = ?");
    $stmt->bind_param("ss", $user_pfp_path, $_SESSION["email"]);
    if ($stmt->execute()) {
        $_SESSION["pfp_path"] = $user_pfp_path;
        echo "Profile photo path updated successfully.";
    }
    else {
        echo "Error updating profile photo path.";
    }
}
?>
