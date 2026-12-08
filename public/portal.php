<?php
// public/portal.php
// Router: sends each logged-in user to the home page for their role
// (config 'teacher_home' / 'student_home').

declare(strict_types=1);

require __DIR__ . '/../src/require_login.php'; // redirects to the login page if not logged in

$cfg = config();
redirect(user_role($unifitUser) === 'teacher'
    ? ($cfg['teacher_home'] ?? 'teacher.php')
    : ($cfg['student_home'] ?? 'student.php'));
