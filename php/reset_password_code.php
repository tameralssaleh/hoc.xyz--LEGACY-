<?php
ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        header("Location: ../reset-password.php?code=102");        
        exit;
    }
    //trigger error code hoc101
    else if (strlen($new_password) < 10) {
        header("Location: ../reset-password.php?code=101");
        exit;
    }
    //trigger error code hoc101
    else if (!preg_match("/[A-Z]/", $new_password) || !preg_match("/[a-z]/", $new_password) || !preg_match("/[0-9]/", $new_password) || !preg_match("/[\W_]/", $new_password)) { 
        header("Location: ../reset-password.php?code=101");
        exit;
    }

    // Hash the new password
    $hashed_password = password_hash($new_password, HASHING_ALGORITHM_GOES_HERE);

    // Prepare the statement to fetch the token
    $stmt = $conn->prepare("SELECT email_address, reset_expires FROM Users WHERE reset_token=?");

    if ($stmt === false) {
        die("Preparation Failed: " . $conn->error);
    }

    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        header("Location: ../reset-password.php?code=expired_token");
        exit;
    }

    $stmt->bind_result($email_address, $reset_expires);
    $stmt->fetch();

    // Check if the token has expired
    if ($reset_expires < time()) {
        header("Location: ../reset-password.php?code=expired_token");
        exit;
    }

    // Prepare the statement to update the password
    $stmt = $conn->prepare("UPDATE Users SET pass_word=?, reset_token=NULL, reset_expires=NULL WHERE email_address=?");

    if ($stmt === false) {
        die("Preparation Failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $hashed_password, $email_address);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: ../reset-password.php?code=reset_success");
        exit;
    } else {
        echo 'Failed to reset password.';
    }

    $stmt->close();
    $conn->close();
}
?>