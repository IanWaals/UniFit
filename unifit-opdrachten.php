<?php

session_start();

require __DIR__ . "/src/dbConnect.php";

$users = getStudents();
$specificUser = $users[0];
$teachers = getTeachers();
$specificTeacher = $teachers[0];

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
$questions = [];
$totalQuestions = 0;
$currentQuestionId = 0;
$quizFinished = false;
$score = null;
$correctCount = 0;
$userAnswers = [];
$submitted = false;
$essayText = '';
$error = '';

if ($specificAssignment === null) {
    $assignmentType = "unknown";
} elseif ($specificAssignment['type'] == "quiz") {
    $assignmentType = "quiz";
    $DBquestions = getIndividualQuestions();

    foreach ($DBquestions as $question) {
        if ($question['level_id'] == $specificAssignment['level_id'] && $question['subject_id'] == $specificAssignment['subject_id']) {
            $questions[] = $question;
        }
    }
    $totalQuestions = count($questions);

    // Quiz state is kept per assignment in the session
    $key = 'quiz_' . $assignmentId;

    // Restart the quiz
    if (isset($_GET['restart'])) {
        unset($_SESSION[$key]);
        header("Location: " . strtok($_SERVER['REQUEST_URI'], '?') . "?assignment=" . urlencode($assignmentId));
        exit;
    }

    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['current' => 0, 'answers' => []];
    }

    // Save the submitted answer, then go to the next question
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['choice'])) {
        $index = $_SESSION[$key]['current'];
        if ($index < $totalQuestions) {
            $_SESSION[$key]['answers'][$index] = [
                'question_id' => $questions[$index]['question_id'] ?? null,
                'chosen'      => $_POST['choice'],
            ];
            $_SESSION[$key]['current'] = $index + 1;
        }
        // Post/Redirect/Get so a refresh doesn't resubmit the answer
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }

    $currentQuestionId = $_SESSION[$key]['current'];
    $userAnswers = $_SESSION[$key]['answers'];

    if ($totalQuestions > 0 && $currentQuestionId >= $totalQuestions) {
        $quizFinished = true;

        foreach ($questions as $i => $question) {
            $chosen = $userAnswers[$i]['chosen'] ?? null;
            if ($chosen !== null && trim($chosen) === trim($question['answer'])) {
                $correctCount++;
            }
        }

        // 4/8 correct = 5, 8/8 correct = 10
        $score = round(($correctCount / $totalQuestions) * 10, 1);

        // Only save once, not on every refresh
        if (empty($_SESSION[$key]['saved'])) {
            createStudentAssignment(
                $assignmentType,
                $specificUser['student_nr'],
                $specificTeacher['badge_nr'],
                $specificAssignment['assignment_id'],
                $score
            );
            $_SESSION[$key]['saved'] = true;
        }
    }
} elseif ($specificAssignment['type'] == "essay" || $specificAssignment['type'] == "presentation") {
    $assignmentType = $specificAssignment['type'];
    $submitted = hasSubmittedAssignment($specificUser['student_nr'], $specificAssignment['assignment_id']);

    if (!$submitted && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $essayText = trim($_POST['essay'] ?? '');

        if ($assignmentType == "essay" && $essayText === '') {
            $error = "Je essay is nog leeg.";
        } else {
            // Grade stays NULL until the teacher fills it in
            createStudentAssignment(
                $assignmentType,
                $specificUser['student_nr'],
                $specificTeacher['badge_nr'],
                $specificAssignment['assignment_id'],
                null,
                $assignmentType == "essay" ? $essayText : null
            );
            createNotification($specificUser['student_nr'], $specificTeacher['badge_nr'], "Grade assignment");
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }
    }
} else {
    $assignmentType = "unknown";
}

$showQuizButton = $assignmentType == "quiz" && $totalQuestions > 0 && !$quizFinished;
$showSubmitButton = ($assignmentType == "essay" || $assignmentType == "presentation") && !$submitted;

?>

<!DOCTYPE html>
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

<div class="extra" id="content">
<div class="beter">
<div class="extra">
  <div class="extra">
    <div class="progressie">
      <p><?php echo htmlspecialchars($assignmentType); ?></p>
      <?php if ($assignmentType == "quiz" && $totalQuestions > 0) { ?>
        <p>
          <?php
          if ($quizFinished) {
              echo "Klaar!";
          } else {
              echo "Vraag " . ($currentQuestionId + 1) . " / " . $totalQuestions;
          }
          ?>
        </p>
      <?php } ?>
    </div>
  </div>
</div>

<div class="extra">
    <div class="container">
    <div class="extra">

<?php if ($assignmentType == "quiz" && $totalQuestions === 0) { ?>

      <div class="kleuredarkmode">
        <h2>Geen vragen gevonden</h2>
        <p1>Er zijn nog geen vragen voor deze opdracht.</p1>
      </div>

<?php } elseif ($assignmentType == "quiz" && $quizFinished) { ?>

      <div class="kleuredarkmode quiz-result">
        <h2>Resultaat</h2>
        <p class="score"><?php echo htmlspecialchars($score); ?></p>
        <p1><?php echo $correctCount; ?> van de <?php echo $totalQuestions; ?> vragen goed</p1>
        <p><a href="?assignment=<?php echo urlencode($assignmentId); ?>&restart=1">Opnieuw proberen</a></p>
      </div>

      <?php foreach ($questions as $i => $question) {
          $chosen = $userAnswers[$i]['chosen'] ?? '';
          $isCorrect = trim($chosen) === trim($question['answer']);
      ?>
      <div class="onderkleuredarkmode">
        <p1>
          <strong><?php echo ($i + 1) . ". " . htmlspecialchars($question['question']); ?></strong><br>
          <?php echo $isCorrect ? "✔" : "✘"; ?> Jouw antwoord: <?php echo htmlspecialchars($chosen); ?><br>
          <?php if (!$isCorrect) { ?>Juiste antwoord: <?php echo htmlspecialchars($question['answer']); ?><?php } ?>
        </p1>
      </div>
      <?php } ?>

<?php } elseif ($assignmentType == "quiz") { ?>

      <div class="kleuredarkmode">
        <h2>vraag:</h2>
        <p1><?php echo htmlspecialchars($questions[$currentQuestionId]['question']); ?></p1>
      </div>

      <form id="quiz-form" method="post"></form>
        <?php
        for ($n = 1; $n <= 4; $n++) {
            $answerText = $questions[$currentQuestionId]['option_' . $n] ?? '';
            if ($answerText === '' || $answerText === null) continue;
            ?>
            <div class="onderkleuredarkmode">
              <label>
                <input type="radio" form="quiz-form" name="choice" value="<?php echo htmlspecialchars($answerText); ?>" required>
                <p1><?php echo htmlspecialchars($answerText); ?></p1>
              </label>
            </div>
        <?php } ?>

<?php } elseif ($submitted) { ?>

      <div class="kleuredarkmode">
        <h2>Ingeleverd</h2>
        <p1>Je opdracht is ingeleverd. De docent geeft later een cijfer.</p1>
      </div>

<?php } elseif ($assignmentType == "essay") { ?>

      <div class="kleuredarkmode">
        <h2>Jouw essay:</h2>
        <?php if ($error !== '') { ?><p><?php echo htmlspecialchars($error); ?></p><?php } ?>
        <form id="essay-form" method="post">
          <textarea name="essay" class="essay-input" rows="15" required><?php echo htmlspecialchars($essayText); ?></textarea>
        </form>
      </div>

<?php } elseif ($assignmentType == "presentation") { ?>

      <div class="kleuredarkmode">
        <h2>Presentatie</h2>
        <p1>Klik op "inleveren" als je klaar bent met deze opdracht.</p1>
        <form id="presentation-form" method="post"></form>
      </div>

<?php } ?>

      </div>
      <div class="extra">
      <div class="kleuredarkmode">
        <h2><?php echo htmlspecialchars($specificAssignment['assignment_name'] ?? ''); ?></h2>
        <p1><?php echo htmlspecialchars($specificAssignment['description'] ?? ''); ?></p1>
      </div>
      </div>
    </div>
  </div>
</div>

<?php if ($showQuizButton || $showSubmitButton) { ?>
<div class="nextextra">
  <button type="submit" form="<?php echo $assignmentType; ?>-form" class="nextkleuredarkmode">
    <?php
    if ($showSubmitButton) {
        echo "inleveren";
    } else {
        echo ($currentQuestionId + 1 >= $totalQuestions) ? "afronden" : "submit";
    }
    ?>
  </button>
</div>
<?php } ?>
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
