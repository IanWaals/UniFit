<?php

function dbConnect() {
    $host = 'localhost';
    $port = '5432';
    $dbname = 'postgres';
    $username = 'postgres.your-tenant-id';
    $password = 'fbdff60be23cbbb4171c975423a00eb9';

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;

    } catch (PDOException $e) {
        echo "Query failed: " . $e->getMessage();
    }
}

function getAssignments() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM assignments");
    $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $assignments;
}

function getClockInTimes() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM clock_in_times");
    $clock_in_times = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $clock_in_times;
}

function getGrades() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM grades");
    $grades = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $grades;
}

function getIndividualQuestions() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM individual_questions");
    $individual_questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $individual_questions;
}

function getLevels() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM levels");
    $levels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $levels;
}

function getNotifications() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM notifications");
    $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $notifications;
}

function createNotification($student_nr, $badge_nr, $type) {
    $conn = dbConnect();
    $stmt = $conn->prepare('INSERT INTO notifications (student_nr, badge_nr, "type", created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$student_nr, $badge_nr, $type]);
}

function getSources() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM sources");
    $sources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $sources;
}

function getStudentAssignments() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM student_assignments");
    $student_assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $student_assignments;
}

function createStudentAssignment($type, $student_id, $badge_nr, $assignment_id, $grade, $essay_text = null) {
    $conn = dbConnect();
    $stmt = $conn->prepare("INSERT INTO student_assignments (student_nr, badge_nr, assignment_id, grade, essay_text) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $badge_nr, $assignment_id, $grade, $essay_text]);
}

function hasSubmittedAssignment($student_id, $assignment_id) {
    $conn = dbConnect();
    $stmt = $conn->prepare("SELECT 1 FROM student_assignments WHERE student_nr = ? AND assignment_id = ? LIMIT 1");
    $stmt->execute([$student_id, $assignment_id]);
    return (bool) $stmt->fetchColumn();
}

function getStudentLevels() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM student_levels");
    $student_levels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $student_levels;
}

function getStudentSubjects() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM student_subjects");
    $student_subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $student_subjects;
}

function getStudents() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $students;
}

function getSubjects() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM subjects");
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $subjects;
}

function getTeachers() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT * FROM teachers");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $teachers;
}

function getLeaderBoard() {
    $conn = dbConnect();
    $stmt = $conn->query("SELECT full_name, score FROM students WHERE score > 0 ORDER BY score DESC");
    $leaderBoard = $stmt->fetchALL(PDO::FETCH_ASSOC);
    return $leaderBoard;
}

?>
