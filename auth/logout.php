<?php
/**
 * SkillSwap — Logout Handler
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

logout_user();
set_flash_message('info', 'You have been successfully logged out.');
header('Location: ' . base_url('auth/login.php'));
exit;
