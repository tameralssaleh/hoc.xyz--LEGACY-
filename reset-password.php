<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/signupsignin.css">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>
</head>
<body class="reset-pass">
    <div class="wrapper">
        <h1 class="resetpassh1">Reset Your Password</h1>
        <p class="text">Please enter your new password below.</p>
        <form action="php/reset_password_code.php" method="post">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
            <div class="inputs">
                <i class="fa-solid fa-lock" style="font-size: 28px;"></i>
                <input class="passwords" type="password" name="new_password" placeholder="New Password" required>
            </div>
            <div class="inputs">
                <i class="fa-solid fa-lock" style="font-size: 28px;"></i>
                <input class="passwords" type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <div class="check-box">
                <input type="checkbox" id="showPasswordCheckbox">
                <label class="label" for="showPasswordCheckbox">Show Password</label>
            </div>
            <p class="text">Be sure your password has at least 10 characters, one upper case, one lower case, one number, and one special symbol (@, $, %, &).</p>
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
<script src="scripts/show_password.js"></script>
</html>