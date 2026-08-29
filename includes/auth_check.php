<?php
/**
 * SkillSwap — Authentication & Authorization Guard
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function require_login() {
    global $pdo;
    if (!is_logged_in()) {
        set_flash_message('error', 'Please log in to access this page.');
        header('Location: ' . base_url('auth/login.php'));
        exit;
    }
    
    // Check if account has been blocked or removed
    $user = get_logged_in_user($pdo);
    if (!$user || $user['status'] === 'blocked') {
        logout_user();
        set_flash_message('error', 'Your account has been suspended or does not exist.');
        header('Location: ' . base_url('auth/login.php'));
        exit;
    }
    return $user;
}

function require_student() {
    $user = require_login();
    if ($user['role'] !== 'student') {
        set_flash_message('warning', 'Access restricted to students.');
        header('Location: ' . base_url('admin/dashboard.php'));
        exit;
    }
    return $user;
}

function require_admin() {
    $user = require_login();
    if ($user['role'] !== 'admin') {
        set_flash_message('error', 'Unauthorized: Admin access only.');
        header('Location: ' . base_url('student/dashboard.php'));
        exit;
    }
    return $user;
}
