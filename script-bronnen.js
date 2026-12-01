function toggleMenu() {
  var sidebar = document.getElementById("sidebar");
  var menuButton = document.getElementById("menu-button");
  var main = document.getElementById("main");

  if (sidebar.style.width == "250px") {
    sidebar.style.width = "0";
    menuButton.style.marginLeft = "16px";
    main.style.marginLeft = "40px";
  } else {
    sidebar.style.width = "250px";
    menuButton.style.marginLeft = "266px";
    main.style.marginLeft = "290px";
  }
}

function kiesBron(nummer) {
  var titel = document.getElementById("bron-titel");
  var tekst = document.getElementById("bron-tekst");

  if (nummer == 1) {
    titel.innerHTML = "§1 Opkomst van fascisme en nationaalsocialisme";
    tekst.innerHTML = "In de jaren 20 en 30 van de 20e eeuw kwamen fascistische en nationaalsocialistische bewegingen op in Europa, waaronder Duitsland en Italië.";
  } else if (nummer == 2) {
    titel.innerHTML = "§2 Het begin en verloop van de oorlog";
    tekst.innerHTML = "De Tweede Wereldoorlog begon in 1939, toen Duitsland Polen binnenviel. Het conflict breidde zich uit tot een wereldwijde oorlog met vele landen.";
  } else if (nummer == 3) {
    titel.innerHTML = "§3 Bezetting, verzet en de holocaust";
    tekst.innerHTML = "Tijdens de bezetting van Nederland door Duitsland werden veel Joden vervolgd en gedeporteerd naar concentratiekampen. Er ontstond ook verzet tegen de bezetter.";
  } else if (nummer == 4) {
    titel.innerHTML = "§4 Het einde van de oorlog";
    tekst.innerHTML = "De oorlog eindigde in 1945 met de overgave van Duitsland en Japan. Nederland werd bevrijd door de geallieerden, en het land begon aan de wederopbouw.";
  }
}
