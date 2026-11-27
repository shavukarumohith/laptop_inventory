
<?php
 
// Start the session once, for every page that includes this file.
// Without this, $_SESSION is never saved, so the login is lost on the
// next request and you are sent back to the login page.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',        // same cookie for login.php and pages/*
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
 