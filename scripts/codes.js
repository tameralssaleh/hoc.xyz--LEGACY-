let codes = {
    "100": "Passwords do not match.",
    "101": "Password must have at minimum 10 characters, 1 upper case letter, 1 lower case letter, and 1 symbol, 1 number",
    "102": "Password cannot be the same as your display name, first or last name, email address, and cannot contain the word 'password'.,",
    "103": "An account already exists with this email.",
    "104": "An account already exists with this display name.",
    "105": "There was an issue verifying credentials. Please try again later.",
    "106": "There was an issue with the server and your account could not be created. This could be a result of a bad connection. Please try again later.",
    "107": "Your email address or password is incorrect.",
    "108": "You must agree to House of Code's Terms & Conditions in order to create an account.",
    "109": "Original password is incorrect.",
    "110": "Email address has been updated.",
    "111": "Uh oh. Looks like your session has expired or is now missing. Please login to continue.",
    "112": "The email address is not registered with an account.",
    "113": "Account changes have been saved successfully.",
    "114": "Uh oh.. Looks like an issue occurred when configuring your account. Changes were not saved.",
    "115": "Done! An email containing instructions to reset your password should be sent within the next 5 minutes, if you do not see it, check your span/junk folder.",
    "116": "Reset Token has expired.",
    "117": "Your password has been reset, you may now login to continue!",
    "118": "Uh oh.. Looks like an issue occurred with communicating with the server. Please try again later.",
    "119": "Please be sure to fill all required fields.",
    "120": "Profile updated successfully.",
    "121": "Profile picture updated successfully.",
    "000": "Success! Your new account has been created. Be sure to save your password. You may now be able to login."
};

function parseURL() {
    let parameters = {};
    let urlString = window.location.search.substring(1);
    let pairs = urlString.split("&");
    for (let pair of pairs) {
        let [key, value] = pair.split("=");
        parameters[decodeURIComponent(key)] = decodeURIComponent(value);
    }
    return parameters;
}

window.onload = async function() {
    let parameters = parseURL();
    let codeNumber = parameters["code"];
    let modal = document.getElementById("modal");
    let text = document.getElementById("text");
    let closeButton = document.getElementById("closeModalBtn");

    if (codes[codeNumber]) {
        modal.style.display = "flex";
        text.innerHTML = codes[codeNumber];
    }

    closeButton.addEventListener("click", function() {
        modal.style.display = "none";
        history.replaceState(null, null, window.location.href);
    });

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
            history.replaceState(null, null, window.location.href);
        }
    }
};
