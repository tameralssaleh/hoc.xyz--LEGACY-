function copyFileContents() {
    let fileContents = document.getElementById("fileContents").textContent;
    navigator.clipboard.writeText(fileContents);
}

function downloadFile(user, fileName) {
    window.location.href = "https://cdn.houseofcode.xyz/users/" + user + "/file_uploads/" + fileName;
}