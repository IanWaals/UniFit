<?php

include "src/dbConnect.php";
$assignments = getAssignments();
$subjects = getSubjects();

$subjectOptions = [
  "geo"  => 3,
  "eng"  => 4,
  "mat"  => 5,
  "ned"  => 6,
  "his"  => 2,
  "bio"  => 7,
  "eco"  => 9,
  "pe"   => 10,
  "chem" => 8,
];

$chosenSubject = $_GET['subject'] ?? "";

if (!is_string($chosenSubject) || !isset($subjectOptions[$chosenSubject])) {
  header("Location: index.php");
  exit;
}

$subject = $subjectOptions[$chosenSubject];

//get random assignment from subject
$subjectAssignments = [];
foreach ($assignments as $assignment) {
  if ($assignment['subject_id'] == $subject) {
    array_push($subjectAssignments, $assignment)
  } 
}
$specificAssignment = $subjectAssignments[rand(0, count($subjectAssignments))]
var_dump($specificAssignment);

?>

<!DOCTYPE html>
  <html>
  <head>
    <title>UniFit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">
    <link rel="stylesheet" href="style-specvak.css">
  </head>
  <body>

  <div id="sidebar">
    <div class="logo">UniFit</div>

    <a href="index.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="index-vakken.php" class="active-page"><i class="fa fa-book"></i> Vakken</a>
    <a href="index.php"><i class="fa fa-calendar"></i> Rooster</a>
    <a href="index.php"><i class="fa fa-trophy"></i> Leaderboard</a>
    <a href="index-bron.php"><i class="fa fa-folder-o"></i> Bronnen</a>
    <a href="#"><i class="fa fa-line-chart"></i> Cijfers</a>

    <div class="sidebar-bottom">
      <a href="#"><i class="fa fa-cog"></i> Instellingen</a>
      <a href="#"><i class="fa fa-question-circle-o"></i> Help</a>
      <a href="#"><i class="fa fa-sign-out"></i> Log uit</a>
    </div>
  </div>

  <button id="menu-button" onclick="toggleMenu()">☰</button>

  <div id="content">

    <div class="banner">
      <h2><?php echo $subject; ?></h2>
    </div>

    <div class="subject-page">

      <h4 class="continue-label">Hier was je gebleven</h4>
      <a href="index-bron.php" class="continue-card"><small>§4.2</small><br><b>Opdracht 6</b></a>

      <div class="dropdown">
        <button class="dropbtn" onclick="toggleDropdown()">Hoofdstukken <i class="fa fa-caret-down"></i></button>
        <div class="dropdown-content">
          <a href="#">H1: Tijd van ontdekkers en hervormbers</a>
          <a href="#">H2: Tijd van regenten en vorsten</a>
          <a href="#">H3: Tijd van pruiken en revoluties</a>
          <a href="#">H4: Tijd van burgers en stoommachines</a>
          <a href="#">H5: Tijd van wereldoorlogen</a>
          <a href="#">H6: Tijd van televisie en computer</a>
        </div>
      </div>

      <div class="subject-columns">

        <div class="chapters">
          <a href="index-bron.php">§5.1 Opkomst van fascisme en nationaalsocialisme</a>
          <a href="index-bron.php">§5.2 Het begin en verloop van de oorlog</a>
          <a href="index-bron.php">§5.3 Bezetting, verzet en de holocaust</a>
          <a href="index-bron.php">§5.4 Het einde van de oorlog</a>
        </div>

        <div class="practice">
          <h4>Versterk jezelf</h4>
          <a href="index-bron.php"><small>§4.3</small><br><b>Opdracht 9</b></a>
          <a href="index-bron.php"><small>§4.1</small><br><b>Opdracht 4</b></a>
          <a href="index-bron.php"><small>§4.2</small><br><b>Opdracht 7</b></a>
        </div>

      </div>
    </div>
  </div>

  <script src="script.js"></script>
  </body>
  </html>
