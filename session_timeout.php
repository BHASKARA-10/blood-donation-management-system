<?php
// session_timeout.php
// Call this right after session_start() on protected pages

$timeout_duration = 900; // 900 seconds = 15 minutes

if (isset($_SESSION['LAST_ACTIVITY'])) {
    if (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration) {
        session_unset();
        session_destroy();

        // Redirect based on role
        if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) {
            header("Location: ../admin/admin_login.php?timeout=1");
        } elseif (strpos($_SERVER['REQUEST_URI'], '/donor/') !== false) {
            header("Location: ../donor/donor_login.php?timeout=1");
        } elseif (strpos($_SERVER['REQUEST_URI'], '/receiver/') !== false) {
            header("Location: ../receiver/receiver_login.php?timeout=1");
        } else {
            header("Location: index.php?timeout=1");
        }
        exit();
    }
}

$_SESSION['LAST_ACTIVITY'] = time();
