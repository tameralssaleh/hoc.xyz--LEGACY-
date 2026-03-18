<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php"; // Include the database connection file

session_start();

$db = new DatabaseConnection();
$conn = $db->get_connection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Retrieve the stored password hash, display name, first name, and last name from the database
    $stmt = $conn->prepare("SELECT id, email_address, pass_word, display_name, first_name, last_name, bio, show_names, pfp_path FROM Users WHERE email_address = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $email, $hashed_password, $display_name, $first_name, $last_name, $bio, $show_names, $pfp_path);
        $stmt->fetch();
        
        // Verify the entered password against the stored hash
        if (password_verify($password, $hashed_password)) {
            // Password is correct, start a session
            $_SESSION["user_id"] = $id;
            $_SESSION["email"] = $email;
            $_SESSION["display_name"] = $display_name;
            $_SESSION["first_name"] = $first_name;
            $_SESSION["last_name"] = $last_name;
            $_SESSION["hashed_password"] = $hashed_password;
            $_SESSION["bio"] = $bio;
            $_SESSION["show_names"] = $show_names;
            $_SESSION["pfp_path"] = $pfp_path;
            $_SESSION["github"] = null;
            $_SESSION["discord"] = null;
            $_SESSION["twitter"] = null;

            // Redirect to the protected dashboard
            header("Location: ../dashboard.php");
            exit();
        } else {
            header("Location: ../login.html?code=107");
            $stmt->close();
            $conn->close();
            exit();
        }
    } else {
        header("Location: ../login.html?code=107");
        $stmt->close();
        $conn->close();
        exit();
    }
} else {
    echo "A problem within account authentication has occurred. This may be a connection issue.";
}
?>