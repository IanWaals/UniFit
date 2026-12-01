<?php
// public/portal.php
// Router: sends each logged-in user to the dashboard for their role.

declare(strict_types=1);

require __DIR__ . '/../src/require_login.php'; // redirects to the login page if not logged in

redirect(user_role($unifitUser) === 'teacher' ? 'teacher.php' : 'student.php');
