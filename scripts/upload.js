let dragDropArea = document.getElementById("dragDropArea");
let fileInput = document.getElementById("fileInput");
let fileNameDisplay = document.getElementById("fileName");
let browseFileBtn = document.getElementById("browseFileBtn");

// Highlight drag-and-drop area on dragover
dragDropArea.addEventListener("dragover", (event) => {
    event.preventDefault();
    dragDropArea.style.backgroundColor = "rgb(86, 92, 138)";
});

// Remove highlight on dragleave
dragDropArea.addEventListener("dragleave", () => {
    dragDropArea.style.backgroundColor = "transparent";
});

dragDropArea.addEventListener("drop", (event) => {
    event.preventDefault();
    dragDropArea.style.backgroundColor = "transparent";
    fileInput.files = [event.dataTransfer.files[0]];
});

browseFileBtn.addEventListener("click", () => {
    fileInput.click();
});

dragDropArea.addEventListener("drop", (event) => {
    event.preventDefault();
    dragDropArea.style.backgroundColor = "transparent";

    // Get the first file from the drop event
    const file = event.dataTransfer.files[0];
    if (file) {
        fileNameDisplay.textContent = `Selected file: ${file.name}`;
    } else {
        fileNameDisplay.textContent = 'No file selected';
    }
});

fileInput.addEventListener('change', () => {
    const file = fileInput.files[0]; // Get the first file selected
    if (file) {
        fileNameDisplay.textContent = `Selected file: ${file.name}`;
    } else {
        fileNameDisplay.textContent = 'No file selected';
    }
});

let titleCharacterCountText = document.getElementById("titleCharacterCount");
let bodyCharacterCountText = document.getElementById("bodyCharacterCount");
function count() {
    let titleCharacterCount = document.getElementById("title").value.length;
    let bodyCharacterCount = document.getElementById("body").value.length;
    titleCharacterCountText.textContent = titleCharacterCount;
    bodyCharacterCountText.textContent = bodyCharacterCount;
    titleCharacterCountText.style.color = "rgb(0, 204, 136)";
    bodyCharacterCountText.style.color = "rgb(0, 204, 136)";
    // Character limit for title.
    if (titleCharacterCount > 35 && titleCharacterCount < 50) {
        titleCharacterCountText.style.color = "yellow";
    }
    else if (titleCharacterCount >= 50) {
        titleCharacterCountText.style.color = "red";
    }
    // Character limit for body.
    if (bodyCharacterCount > 750 && bodyCharacterCount < 1000) {
        bodyCharacterCountText.style.color = "yellow";
    }
    else if (bodyCharacterCount >= 1000) {
        bodyCharacterCountText.style.color = "red";
    }
}

setInterval(count, 100);