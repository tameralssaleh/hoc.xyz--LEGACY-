<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

include "config.php";
session_start();

$db = new DatabaseConnection();

$conn = $db->get_connection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userId = $_SESSION["user_id"];

    if (isset($_POST["show_names"])) {
        $checkBoxValue = 1;
    }
    else {
        $checkBoxValue = 0;
    }

    $stmt = $conn->prepare("UPDATE Users SET show_names = ? WHERE id = ?");
    $stmt->bind_param("is", $checkBoxValue,$userId);
    if ($stmt->execute()) {
        header("Location: ../settings.php?code=113");
        $_SESSION["show_names"] = $checkBoxValue;
    }
    else {
        echo "Error updating privacy settings.";
    }
}

$db->close_connection();
?>
