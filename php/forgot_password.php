<?php

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

include "config.php"; 

$db = new DatabaseConnection();

$conn = $db->get_connection();

function sendPasswordResetEmail($send_to, $token) {
    $subject = "Password Reset Request";
    $message = "Click the following link to reset your password. This link will expire within one hour from the time of request. \nhttps://houseofcode.xyz./reset-password.php?token=" . $token . "\nIf you did not request a password reset, you can ignore this message!";
    $headers = "From: no-reply@houseofcode.xyz" . "\r\n" . 
        "Reply-To: no-reply@houseofcode.xyz" . "\r\n" . 
        "Content-Type: text/plain; charset=UTF-8" . "\r\n" . 
        "Return-Path: no-reply@houseofcode.xyz" . "\r\n";

    mail($send_to, $subject, $message, $headers);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // Check if email exists in the database
    $stmt = $conn->prepare("SELECT email_address FROM Users WHERE email_address=?");

    if ($stmt === false) {
        die("Preparation Failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Generate a unique token
        $token = bin2hex(random_bytes(50));

        // Set token expiration (e.g., 1 hour from now)
        $expires = date("U") + 3600;

        // Update the user record with the token and expiration
        $stmt = $conn->prepare("UPDATE Users SET reset_token=?, reset_expires=? WHERE email_address=?");

        if ($stmt === false) {
            die("Preparation Failed: " . $conn->error);
        }

        // Send reset email
        $stmt->bind_param("sss", $token, $expires, $email);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            sendPasswordResetEmail($email, $token);
            header("Location: ../forgot-password.html?code=reset_pass");
        } else {
            echo "There was an issue communicating with the server. Please try again later.";
        }
    } else {
        header("Location: ../forgot-password.html?code=reset_pass_112");
    }
}

$db->close_connection();

?>