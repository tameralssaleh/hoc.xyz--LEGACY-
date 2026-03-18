<?php 
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php";

$db = new DatabaseConnection();

$conn = $db->get_connection();

session_start();

$userId = $_SESSION["user_id"];

$oldHashedPassword = $_SESSION["hashed_password"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = trim($_POST["new_password"] ?? "");
    $newConfPassword = trim($_POST["conf_new_password"] ?? "");
    $oldPassword = trim($_POST["old_password"] ?? "");
    
    if ($newPassword !== $newConfPassword) {
        header("location: ../settings.php?code=100");
    }
    // Require password to not be the same as your other account information.
    else if ($newPassword === $_SESSION["first_name"] || $newPassword === $_SESSION["last_name"] || $newPassword === $_SESSION["display_name"] || $newPassword === $_SESSION["email"]) {
        header("Location: ../settings.php?code=102");        
    }
    // Require the password to be at least 10 characters long. Require password to contain at least one upper and one lower case character, a number, and a symbol.
    else if (strlen($newPassword) < 10 || !preg_match("/[A-Z]/", $newPassword) || !preg_match("/[a-z]/", $newPassword) || !preg_match("/[0-9]/", $newPassword) || !preg_match("/[\W_]/", $newPassword)) { 
        header("Location: ../settings.php?code=101");
    }
    else {
        if (password_verify($oldPassword, $oldHashedPassword)) { // checks if old password is correct, if som then new password is set.

            $newHashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("UPDATE Users SET pass_word = ? WHERE id = ?");
            
            if ($stmt === false) {
                die("Preparation Failed:" . $conn->error);
            }

            $stmt->bind_param("ss", $newHashedPassword, $userId);

            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                header("Location: ../settings.php?code=success");
            }
            else {
                echo "Due to an error.. your password was not changed.";
            }

            $stmt->close();
        }
        else {
            echo "Original password is incorrect.";
        }
    }
}

$db->close_connection();
?>