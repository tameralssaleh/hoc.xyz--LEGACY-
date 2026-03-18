<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php";

$db = new DatabaseConnection();

$conn = $db->get_connection();

session_start();

$email = $_SESSION["email"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newEmailAddress = trim($_POST["new_email"] ?? "");
    if (empty($newEmailAddress)) {
        header("Location: ../settings.php?code=119");
        exit;
    }
    else {
        $stmt = $conn->prepare("SELECT email_address FROM Users WHERE email_address = ?");
        if ($stmt) {
            $stmt->bind_param("s", $newEmailAddress);
            $stmt->execute();
            $stmt->store_result();
            //check if email already exists.
            if ($stmt->num_rows > 0) {
                header("Location: ../settings.php?code=103");
                $stmt->close();
            }
            else {
                $stmt = $conn->prepare("UPDATE Users SET email_address = ? WHERE email_address = ?");
                $stmt->bind_param("ss", $newEmailAddress, $email);
                $stmt->execute();
                $stmt->close();
                header("Location: ../settings.php?code=110");
                $_SESSION["email"] = $newEmailAddress;
            }
        }
    }
}

$db->close_connection();
?>