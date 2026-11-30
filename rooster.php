<!DOCTYPE html>
<html>
<head>
  <title>UniFit</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">
</head>
<body>
 
<div id="sidebar">
  <div class="logo">UniFit</div>
 
  <a href="#"><i class="fa fa-home"></i> Dashboard</a>
  <a href="#"><i class="fa fa-book"></i> Vakken</a>
  <a href="#" class="active-page"><i class="fa fa-calendar"></i> Rooster</a>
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
 
<div id="content">
 
  <div class="schedule-and-leaderboard">
    <div class="extra">
      <div class="card">
        <h3>
          <button class="arrow arrow-left"><i class="fa fa-chevron-left"></i></button>
           week 10
          <button class="arrow arrow-right"><i class="fa fa-chevron-right"></i></button>
        </h3>
      <div class="scroll-list">
        <table>
          <tr>
            <th>tijd</th>
          <th>vak</th>
          <th>docent</th>
          <th>locaal</th>
          </tr>
          <tr>
            <td class="lesson-time"><b>08:20-09:10</b></td>
            <td class="lesson-name"><b>Wiskunde</b></td>
             <td class="lesson-name"><b> J. Jansen</b></td>
              <td class="lesson-name2"><b>Lokaal 21</b></td>
          </tr>
          <tr class="current-lesson">
            <td class="lesson-time"><b>09:10-10:00</b></td>
            <td class="lesson-name"><b>Biologie</b></td>
            <td class="lesson-name"><b>E. de Vries</b></td>
            <td class="lesson-name2"><b>Lokaal 13</b></td>
          </tr>
          <tr>
            <td class="lesson-time"><b>10:20-11:10</b></td>
            <td class="lesson-name"><b>Engels</b></td>
            <td class="lesson-name"><b>M. Bakker</b></td>
            <td class="lesson-name2"><b>Lokaal 32</b></td>
          </tr>
          <tr>
            <td class="lesson-time"><b>11:10-12:00</b></td>
            <td class="lesson-name"><b>Aardrijkskunde</b></td>
            <td class="lesson-name"><b>P. Peters</b></td>
            <td class="lesson-name2"><b>Lokaal 7B</b></td>
          </tr>
          <tr>
            <td class="lesson-time"><b>12:00-12:50</b></td>
            <td class="lesson-name"><b>Nederlands</b></td>
            <td class="lesson-name"><b>K. de Boer</b></td>
            <td class="lesson-name2"><b>Lokaal 4</b></td>
          </tr>
        </table>
      </div>
      </div>
    </div>
  </div>
</div>
 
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
 
.schedule-and-leaderboard {
  
  margin: 20px auto;
  display: flex;
  justify-content: space-between;
}

h3 {
  margin: 0;
  padding: 12px;
  text-align: center;
  background-color: #668F57;
}
 
.arrow {
  width: 28px;
  height: 28px;
  color: #EDEDED;
  background-color: #202020;
  border: none;
  border-radius: 50%;
  cursor: pointer;
}
 
.arrow-left {
  float: left;
}
 
.arrow-right {
  float: right;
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
  border-top: 1px solid #D9D9D9;
  border-bottom: 1px solid #D9D9D9;
  transition: 0.5s;
}
 
tr:hover td {
  background-color: #668F57;
  transition: 0.5s;
}
 
.lesson-time {
  border-left: 1px solid #D9D9D9;
 border-radius: 8px 0 0 8px;
}
 
.lesson-name {
  padding-left: 12px;
  border: 1px solid #D9D9D9;
  
}
.lesson-name2 {
  padding-left: 12px;
  border-right: 1px solid #D9D9D9;
  border-radius: 0 8px 8px 0;
}
 
small {
  color: #aaa;
}
 
.current-lesson td {
  border-color: #668F57;
  background-color: #384135;
}
 
</style>
 
<script>
// open and close the sidebar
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
 
