function toggleMenu() {
  var sidebar = document.getElementById("sidebar");
  var menuButton = document.getElementById("menu-button");

  if (sidebar.style.width == "250px") {
    sidebar.style.width = "0";
    menuButton.style.marginLeft = "16px";
  } else {
    sidebar.style.width = "250px";
    menuButton.style.marginLeft = "266px";
  }
}

function toggleDropdown() {
  document.querySelector(".dropdown").classList.toggle("open");
}
