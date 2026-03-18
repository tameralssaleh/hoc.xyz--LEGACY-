function adjustMainPadding() {
    var menu = document.querySelector('.menu-list');
    var main = document.querySelector('main');
    if (menu && main) {
        var menuHeight = menu.offsetHeight;
        main.style.paddingTop = menuHeight + 'px';
    }
}

document.addEventListener("DOMContentLoaded", function() {
    // Adjust padding on page load
    adjustMainPadding();

    // Adjust padding on window resize
    window.addEventListener('resize', adjustMainPadding);
});
