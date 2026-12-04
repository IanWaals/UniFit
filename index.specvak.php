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

$subjectBridge = $subjectOptions[$chosenSubject];
$subjectFinal = "";
foreach ($subjects as $subject) {
  if ($subjectBridge == $subject['subject_id']) {
    $subjectFinal = $subject['subject_name'];
  }
}

// get assignments for the chosen subject
$subjectAssignments = [];
foreach ($assignments as $assignment) {
  if ($assignment['subject_id'] == $subjectBridge) {
    $subjectAssignments[] = $assignment;
  }
}

// pick a random one, only if there are any
$specificAssignment = null;
if (!empty($subjectAssignments)) {
  $specificAssignment = $subjectAssignments[array_rand($subjectAssignments)];
}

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
      <h2><?php echo htmlspecialchars($subjectFinal); ?></h2>
    </div>

    <div class="subject-page">

      <h4 class="continue-label">Hier was je gebleven</h4>
      <a href="unifit-opdrachten.php?assignment=<?php echo $specificAssignment['assignment_id']; ?>" class="continue-card"><small>§4.2</small><br><b><?php echo htmlspecialchars($specificAssignment['assignment_name'] ?? 'Nog geen opdrachten'); ?></b></a>

      <div class="subject-columns">

        <div class="chapters">
          <h4 class="continue-label">Alle hoofdstukken</h4>
          <!-- <a href="index-bron.php">§5.1 Opkomst van fascisme en nationaalsocialisme</a>
          <a href="index-bron.php">§5.2 Het begin en verloop van de oorlog</a>
          <a href="index-bron.php">§5.3 Bezetting, verzet en de holocaust</a>
          <a href="index-bron.php">§5.4 Het einde van de oorlog</a> -->
          <?php foreach ($subjectAssignments as $assignment): ?>
            <a href="unifit-opdrachten.php?assignment=<?php echo $specificAssignment['assignment_id']; ?>"><?php echo htmlspecialchars($assignment['assignment_name']); ?></a>
          <?php endforeach; ?>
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