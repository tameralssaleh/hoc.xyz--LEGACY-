let checkBox = document.getElementById("showPasswordCheckbox");
let passwordBoxes = document.getElementsByClassName("passwords")

checkBox.addEventListener("change", function() {
    for (let passwordBox of passwordBoxes) {
        passwordBox.type = checkBox.checked ? "text" : "password";
    }
});