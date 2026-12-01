<!DOCTYPE html>
<html>
<head>
  <title>UniFit</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="sidebar">
  <div class="logo">UniFit</div>

  <a href="#"><i class="fa fa-home"></i> Dashboard</a>
  <a href="#"><i class="fa fa-book"></i> Vakken</a>
  <a href="#"><i class="fa fa-calendar"></i> Rooster</a>
  <a href="#"><i class="fa fa-trophy"></i> Leaderboard</a>
  <a href="#" class="active-page"><i class="fa fa-folder-o"></i> Bronnen</a>
  <a href="#"><i class="fa fa-line-chart"></i> Cijfers</a>

  <div class="sidebar-bottom">
    <a href="#"><i class="fa fa-cog"></i> Instellingen</a>
    <a href="#"><i class="fa fa-question-circle-o"></i> Help</a>
    <a href="#"><i class="fa fa-sign-out"></i> Log uit</a>
  </div>
</div>

<button id="menu-button" onclick="toggleMenu()">☰</button>

<div id="main">
 <div class="pagina">
  <h1>Tweede Wereldoorlog</h1>

  <div class="bronnen-container">

    <div class="bron">
      <h2 id="bron-titel">§1 Opkomst van fascisme en nationaalsocialisme</h2>
      <p id="bron-tekst">In de jaren 20 en 30 van de 20e eeuw kwamen fascistische en nationaalsocialistische bewegingen op in Europa, waaronder Duitsland en Italië.</p>
    </div>
    <div class="bronnen-lijst">
      <button class="bron-knop" onclick="kiesBron(1)">§1 Opkomst van fascisme en nationaalsocialisme</button>
      <button class="bron-knop" onclick="kiesBron(2)">§2 Het begin en verloop van de oorlog</button>
      <button class="bron-knop" onclick="kiesBron(3)">§3 Bezetting, verzet en de holocaust</button>
      <button class="bron-knop" onclick="kiesBron(4)">§4 Het einde van de oorlog</button>
    </div>
  </div>
 </div>
</div>

<script src="script.js"></script>
</body>
</html>
