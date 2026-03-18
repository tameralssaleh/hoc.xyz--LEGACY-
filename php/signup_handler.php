<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php"; // Include the database connection file


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $display_name = preg_replace("/\s+/", "", trim($_POST["display_name"]));
    $display_name = str_replace(" ", "", $display_name);
    $password = trim($_POST["password"]);
    $repeat_password = trim($_POST["repeat_password"]);

    // Perform validation (e.g., check if passwords match)
    //trigger error code hoc100
    if ($password !== $repeat_password) {
        header("Location: ../create-account.html?code=100");
        exit;
    }
    // Require password to not be the same as your other account information.
    else if ($password === $first_name || $password === $last_name || $password === $display_name || $password === $email) {
        header("Location: ../create-account.html?code=102");        
        exit;
    }
    // Require the password to be at least 10 characters long.
    else if (strlen($password) < 10) {
        header("Location: ../create-account.html?code=101");
        exit;
    }
    // Require password to contain at least one upper and one lower case character, a number, and a symbol.
    else if (!preg_match("/[A-Z]/", $password) || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password) || !preg_match("/[\W_]/", $password)) { 
        header("Location: ../create-account.html?code=101");
        exit;
    }

    $db = new DatabaseConnection();
    $conn = $db->get_connection();

    // Check if email already exists
    $stmt = $conn->prepare("SELECT email_address FROM Users WHERE email_address = ?");
    // If email exists, stop account creation and tell user.
    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            // Show message to user that email already exists.
            header("Location: ../create-account.html?code=103");
            $db->close_connection();
            exit;
        }
    } else {
        echo "Error in checking email existence: " . $conn->error;
        $db->close_connection();
        exit;
    }

    // Check if display name already exists
    $stmt = $conn->prepare("SELECT display_name FROM Users WHERE display_name = ?");
    // If display name exists, stop account creation and tell user.
    if ($stmt) {
        $stmt->bind_param("s", $display_name);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            // Show message to user that display name already exists.
            header("Location: ../create-account.html?code=104");
            $db->close_connection();
            exit;
        }
    } else {
        echo "Error in checking email existence: " . $conn->error;
        $db->close_connection();
        exit;
    }
    
    // Hash the password.
    $hashed_password = password_hash($password, HASHING_ALGORITHM_GOES_HERE);

    // Prepare SQL statement -> Create the account.
    $stmt = $conn->prepare("INSERT INTO Users (first_name, last_name, display_name, email_address, pass_word) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sssss", $first_name, $last_name, $display_name, $email, $hashed_password);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect to the success page
            header("Location: ../create-account.html?code=000");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error in creating account. This may be a connection issue. Try again later. Error: " . $conn->error;
    }
    $db->close_connection();
}
else {
    echo "An issue has occurred with the server. Please try again later (request method).";
}


?>
