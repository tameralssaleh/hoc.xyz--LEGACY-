document.addEventListener("DOMContentLoaded", function() {
    // Get the current URL path
    var path = window.location.pathname;
    // Remove the leading slash
    path = path.substring(1);

    // Get all menu links
    var menuLinks = document.querySelectorAll(".menu-link");

    // Loop through the menu links
    menuLinks.forEach(function(link) {
        // If the href of the link matches the current path, add the active class
        if (link.getAttribute("href") === path) {
            link.classList.add("active");
        }
    });
});
