<!DOCTYPE html>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  min-height: 100vh;
  background: linear-gradient(135deg, #344B32, #1B251C);
}
#sidebar {
  position: fixed;
  top: 0;
  left: 0;
  width: 0;
  height: 100%;
  background-color: #101010;
  overflow: hidden;
  white-space: nowrap;
  transition: 0.5s;
}
#sidebar .logo {
  font-size: 32px;
  font-weight: bold;
  color: #668F57;
  padding: 20px 32px 30px;
}

#sidebar a {
  display: block;
  color: #E6E6E6;
  text-decoration: none;
  padding: 10px 16px;
  margin: 2px 16px;
  border-radius: 8px;
  transition: 0.5s;
}
#sidebar a i {
  width: 20px;
  margin-right: 10px;
}

#sidebar a:hover {
  color: #668F57;
  transition: 0.5s;
}

#sidebar a.active-page {
  color: #668F57;
  background-color: #202020;
}

#sidebar .sidebar-bottom {
  position: absolute;
  bottom: 20px;
  width: 100%;
}
#menu-button {
  margin: 16px;
  font-size: 20px;
  color: #E6E6E6;
  background-color: #101010;
  padding: 10px 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.5s;
}

#menu-button:hover {
  background-color: #202020;
  transition: 0.5s;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}

/* On smaller screens, where height is less than 450px, change the style of the sidenav (less padding and a smaller font size) */
@media screen and (max-height: 450px){
  .sidebar {padding-top: 15px;}
  .sidebar a {font-size: 18px;}
}
body {
  font-family: "Poppins", sans-serif;
  color: #d6d6d6;
  margin: 0;
  min-height: 100vh;
  background: linear-gradient(135deg, #344B32, #1B251C);
}
.extra{
    flex: 1;
    padding: 15px;
  }
#content {
  transition: 0.5s;
}

.card {
  background-color: #101010;
  padding: 10px;
}

table {
  width: 100%;
  color: #EDEDED;
  border-spacing: 0 6px;
}

th {
  padding: 6px;
  font-size: 14px;
}

td {
  padding: 6px;
  font-size: 14px;
  text-align: center;
  background-color: #202020;
  border-top: 1px solid #d6d6d6;
  border-bottom: 1px solid #d6d6d6;
  transition: 0.5s;
}

td:first-child {
  border-left: 1px solid #d6d6d6;
  border-radius: 8px 0 0 8px;
}

td:last-child {
  border-right: 1px solid #d6d6d6;
  border-radius: 0 8px 8px 0;
}

tr:hover td {
  background-color: #668F57;
  transition: 0.5s;
}
.hn {
  background-color: #b08129;
  border: 1px solid #d6d6d6;
  width: 20px;
position: right;
}

.help {
  border: 1px solid #EDEDED;
  height: 20px;
  width: 20px;
  background-color: #FF5E23;
  border-radius: 50%;
  display: inline-block;
}

.nakijk {
  border: 1px solid #EDEDED;
  height: 20px;
  width: 20px;
  background-color: #13a4e8;
  border-radius: 50%;
  display: inline-block;
}
p{
  font-size: 12px;
}

</style>
<head>
  <title>UniFit</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">
</head>
<body>
  
  <div id="sidebar">
    <div class="logo">UniFit</div>
  <a href="#" class="active-page"><i class="fa fa-home"></i> Dashboard</a>
  <a href="#"><i class="fa fa-book"></i> Vakken</a>
  <a href="#"><i class="fa fa-calendar"></i> Rooster</a>
  <a href="#"><i class="fa fa-trophy"></i> Leaderboard</a>
  <a href="#"><i class="fa fa-folder-o"></i> Bronnen</a>
  <a href="#"><i class="fa fa-line-chart"></i> Cijfers</a>

  <div class="sidebar-bottom">
    <a href="#"><i class="fa fa-cog"></i> Instellingen</a>
    <a href="#"><i class="fa fa-question-circle-o"></i> Help</a>
    <a href="#"><i class="fa fa-sign-out"></i> Log uit</a>
  </div>
</div>

<button id="menu-button" onclick="toggleMenu()">☰</button>

<div class="extra">
  <div id="content"> 
    <div class="card">
      <table>
        <tr>
          <th>tijd</th>
          <th>Naam</th>
          <th>H/N</th>
          <th></th>
        </tr>
        <tr><td>10:01</td><td>Mark Rutte</td><td><span class="nakijk"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>09:20</td><td>Willem Alexander</td><td><span class="help"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>10:03</td><td>Jan Smit</td><td><span class="help"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>10:20</td><td>Gerard Joling</td><td><span class="nakijk"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>09:50</td><td>Sierd de Vos</td><td><span class="nakijk"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>10:00</td><td>Vincent van Gogh</td><td><span class="nakijk"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>10:01</td><td>Geert Wilders</td><td><span class="help"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>09:05</td><td>Hans Klok</td><td><span class="nakijk"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
        <tr><td>09:00</td><td>Ben Strik</td><td><span class="nakijk"></span></td><td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike"><br></td></tr>
<!--database uit-->
      </table>
      <p>orange=help<br>blue=check</p>
    </div>
  </div>
</div>
 <script>
  function toggleMenu() {
  var sidebar = document.getElementById("sidebar");
  var menuButton = document.getElementById("menu-button");
  var content = document.getElementById("content");

  if (sidebar.style.width == "250px") {
    sidebar.style.width = "0";
    menuButton.style.marginLeft = "16px";
    content.style.marginLeft = "0";
  } else {
    sidebar.style.width = "250px";
    menuButton.style.marginLeft = "266px";
    content.style.marginLeft = "250px";
  }
}
</script>
</body>
</html>