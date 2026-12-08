<?php
// public/index.php
// Logged in? Go to the dashboard router. Otherwise go to the login page.

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/supabase.php';

start_session();
redirect(has_auth() ? config()['after_login_url'] : config()['login_url']);
