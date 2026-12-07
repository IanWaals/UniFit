<?php

require __DIR__ . "/src/dbConnect.php";

//assignments
$assignments = getAssignments();
$assignmentId = $_GET['assignment'] ?? null;
$specificAssignment = null;

foreach ($assignments as $assignment) {
    if ($assignment['assignment_id'] == $assignmentId) {
        $specificAssignment = $assignment;
        break;
    }
}

$assignmentType = "";
if ($specificAssignment['type'] == "quiz") {
  $assignmentType = "quiz";
  $DBquestions = getIndividualQuestions();
  
  $questions = [];
  
  $currentQuestionId = 0;
  
  if ($specificAssignment !== null) {
      foreach ($DBquestions as $question) {
          if ($question['level_id'] == $specificAssignment['level_id'] && $question['subject_id'] == $specificAssignment['subject_id']) {
              $questions[] = $question;
          }
      }
  }
} elseif ($specificAssignment['type'] == essay) {
  $assignmentType = "essay";
} else {
  $assignmentType = "presentation";
}


?>

<!DOCTYPE html>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<html>
<head>
  <title>UniFit</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">
  <link rel="stylesheet" href="unifit-opdrachten.css">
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
<div class="beter">
<div class="extra">
  <div class="extra">
    <div class="progressie">
      <p><?php echo htmlspecialchars($assignmentType); ?></p>
<!--progress-->
    </div>
  </div>
</div>

<div class="extra">
    <div class="container">
    <div class="extra">
      <div class="kleuredarkmode">
        <h2>vraag:</h2>
        <p1><?php echo $questions[$currentQuestionId]['question']; ?></p1>
<!--Database uit-->
        </div>
        <div class="onderkleuredarkmode">
          <p1>andwoord</p1>
<!--database in-->
      </div>
      </div>
      <div class="extra">
    <?php 
    if ($assignment != "quiz") {
      ?>
      <div class="kleuredarkmode">
        <h2><?php echo $specificAssignment['assignment_name']; ?></h2>
        <p1><?php echo $specificAssignment['description']; ?></p1>
      </div>
      <?php
    }
    ?>
      </div>
    </div>
  </div>
</div>
  
  <div class="nextextra">
    <div class="nextkleuredarkmode">
      <p1>next</p1>
<!--functie-->
    </div>
  </div>
  </div>

  
  <div class="nextextra">
    <div class="nextkleuredarkmode">
      <p1>next</p1>
<!--functie-->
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
