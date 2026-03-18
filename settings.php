<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    // If not, redirect to the login page
    header("Location: https://www.houseofcode.xyz/login");
    exit();
}

// Retrieve user's full name and display name from session variables

$firstName = htmlspecialchars($_SESSION["first_name"]);
$lastName = htmlspecialchars($_SESSION["last_name"]);
$displayName = htmlspecialchars($_SESSION["display_name"]);
$email = htmlspecialchars($_SESSION["email"]);
$bio = htmlspecialchars($_SESSION["bio"]);
$hashedPassword = htmlspecialchars($_SESSION["hashed_password"]);
$photoSource = htmlspecialchars($_SESSION["pfp_path"]);
$showNames = htmlspecialchars($_SESSION["show_names"]);
$github = htmlspecialchars($_SESSION["github"]);
$discord = htmlspecialchars($_SESSION["discord"]);
$twitter = htmlspecialchars($_SESSION["twitter"]);

if (!$photoSource) {
    $photoSource = "images/no_pfp.jpg";
}
else {
    $photoSource = str_replace("/home/bskoc8s5b4rj/public_html/", "", $photoSource);
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Settings</title>
        <link rel="stylesheet" href="styles/menubar.css">
        <link rel="stylesheet" href="styles/styles.css">
        <link rel="stylesheet" href="styles/settings.css">
        <script src="https://kit.fontawesome.com/e61b3de06c.js" crossorigin="anonymous"></script>

    </head>
    <body class="dashboard">
        <main>
            <div class="side-bar">
                <h1>Account Settings.</h1>
                <p class="text">To change your account details, be sure to click "Save" within the section relative to your details that are being changed.</p>
                <p class="text">Note, "Save" only saves changes in it's respective section, and not everything you have changed across all sections.</p>
                <p class="text">Any changes that are deemed against our <a href="https://houseofcode.xyz/terms-of-service">Terms of Service</a>, your account could face suspension or termination.</p>
                <a href="https://www.houseofcode.xyz/dashboard">Back to Dashboard</a>
            </div>
            <div class="container">
                <div class="form-wrapper">
                <h1>Profile</h1>
                <form action="php/save_profile.php" method="post" enctype="multipart/form-data">
                    <h2>General</h2>
                    <div class="form-side-by-side">
                        <div class="right">
                            <p class="text">First Name:</p>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($firstName); ?>" required>
                            <p class="text">Last Name:</p>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($lastName); ?>" required>
                            <p class="text">Display Name:</p>
                            <input type="text" name="display_name" value="<?php echo htmlspecialchars($displayName); ?>" required>
                        </div>
                        <div class="left">
                            <p class="text">Bio: (max: 300 chars | <strong id="characterCountText">0</strong>)</p>
                            <textarea id="bioTextBox" placeholder="Describe yourself." name="bio"><?php echo htmlspecialchars($bio); ?></textarea>
                        </div>
                    </div>
                    <h2>Connections</h2>
                    <div class="connections">
                        <div class="connection">
                            <img class="icon" src="./styles/icons/github-mark-white.png" alt="github_logo">
                            <input type="text" name="github" placeholder="https://github.com/example" value="<?php echo htmlspecialchars($github); ?>">
                        </div>
                        <div class="connection">
                            <img class="icon" src="./styles/icons/discord.png" alt="linkedin_logo">
                            <input type="text" name="discord" placeholder="https://discord.gg/example" value="<?php echo htmlspecialchars($discord); ?>">
                        </div>
                        <div class="connection">
                            <img class="icon" src="./styles/icons/x-white.png" alt="twitter_logo">
                            <input type="text" name="twitter" placeholder="https://x.com/example" value="<?php echo htmlspecialchars($twitter); ?>">
                        </div>
                    </div>
                    <h2>Profile Photo</h2>
                    <div class="upload-pfp-wrapper">
                        <input type="file" id="fileInput" name="pfp">
                        <img class="pfp" id="previewImage" src="<?php echo htmlspecialchars($photoSource); ?>" alt="">
                    </div>
                    <p class="text">Click the preview image to upload or change your profile photo!</p>
                    <button type="submit">Save</button>
                </form>                    
                </div>
                <div class="form-wrapper">
                    <h1>Account Details</h1>
                    <form action="php/change_email.php" method="post">
                        <p class="text">Email Address:</p>
                        <input type="email" name="new_email" value="<?php echo htmlspecialchars($email); ?>">
                        <button type="submit">Save</button>
                    </form>
                </div>
                <div class="form-wrapper">
                    <h1>Security</h1>
                    <form action="php/change_password.php" method="post">
                        <p class="text">New Password:</p>
                        <input type="password" class="passwords" name="new_password" required>
                        <p class="text">Confirm New Password:</p>
                        <input type="password" class="passwords" name="conf_new_password" required>
                        <p class="text">Old Password:</p>
                        <input type="password" class="passwords" name="old_password" required>
                        <p class="text">You must enter your old password to set a new one.</p>
                        <div class="check-box">
                            <input type="checkbox" id="showPasswordCheckbox">
                            <p class="text">Show Passwords</p>
                        </div>
                        <button type="submit">Save</button>
                    </form>
                </div>
                <div class="form-wrapper">
                    <h1>Account Privacy</h1>
                    <form action="php/save_privacy.php" method="post">
                        <div class="check-box">
                            <input type="checkbox" name="show_names" value="1" <?=$showNames ? 'checked' : ''?>>
                            <p class="text">Show Names</p>
                        </div>
                        <button type="submit">Save</button>
                    </form>
                </div>
                <div class="form-wrapper">
                    <h1>Danger Zone</h1>
                    <form action="">
                        <p class="text">Not yet supported.</p>
                        <button class="redbtn" type="submit">Delete Account</button>
                    </form>
                </div>
            </div>
            <div class="outer-modal" id="modal">
                <div class="modal">
                    <p class="text" id="text"></p>
                    <button id="closeModalBtn">Close</button>
                </div>
            </div>
        </main>
    </body>    
    <script src="scripts/contentoverlap.js"></script>
    <script src="scripts/menubar.js"></script>
    <script src="scripts/settings.js"></script>
    <script src="scripts/show_password.js"></script>
    <script src="scripts/codes.js"></script>
</html>