<?php
session_start();
/**
 * Extend Session and stay logged in without reloading the page
 */
if (isset($_SESSION['admin_user'])) {
    $_SESSION['LAST_ACTIVITY'] = time();
    echo json_encode(['status' => 'ok', 'message' => 'Session extended']);
} else {
    echo json_encode(['status' => 'expired', 'message' => 'Session expired']);
}