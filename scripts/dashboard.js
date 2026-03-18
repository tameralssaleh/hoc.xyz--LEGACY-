let searchBar = document.getElementById("searchBar");
let searchMenu = document.getElementById("searchMenu");

searchBar.addEventListener("input", function() {
    searchMenu.style.display = searchBar.value.trim() ? "flex" : "none";
});

let bioTextBox = document.getElementById("bioTextBox");
let characterCountText = document.getElementById("characterCountText");

function count() {
    if (bioTextBox.value.length < 100) {
        characterCountText.style.color = "rgb(0, 204, 136)";
        characterCountText.textContent = bioTextBox.value.length;
    }
    if (300 >= bioTextBox.value.length >= 100) {
        characterCountText.style.color = "yellow";
        characterCountText.textContent = bioTextBox.value.length;
    }
    if (bioTextBox.value.length > 300) {
        characterCountText.style.color = "red";
        characterCountText.textContent = bioTextBox.value.length;
    }
}

setInterval(count, 100);