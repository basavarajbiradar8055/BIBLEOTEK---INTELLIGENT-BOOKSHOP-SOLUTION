// Open and close the menu on phones
var menuButton = document.getElementById('menu-button');
var menu = document.getElementById('menu');

if (menuButton && menu) {
    menuButton.addEventListener('click', function () {
        menu.classList.toggle('open');
    });
}
