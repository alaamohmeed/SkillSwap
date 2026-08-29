<?php
/**
 * SkillSwap — API / Handler: Send Swap Request
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$user = require_student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver_id      = (int)($_POST['receiver_id'] ?? 0);
    $offered_skill_id = (int)($_POST['offered_skill_id'] ?? 0);
    $wanted_skill_id  = (int)($_POST['wanted_skill_id'] ?? 0);
    $message          = sanitize($_POST['message'] ?? '');

    if ($receiver_id <= 0 || $offered_skill_id <= 0 || $wanted_skill_id <= 0) {
        set_flash_message('error', 'Please select both an offered skill and a wanted skill.');
        header('Location: ' . base_url('student/dashboard.php'));
        exit;
    }

    if ($receiver_id === (int)$user['id']) {
        set_flash_message('error', 'You cannot send a swap request to yourself.');
        header('Location: ' . base_url('student/dashboard.php'));
        exit;
    }

    // Check if duplicate pending request exists
    $stmt = $pdo->prepare("SELECT id FROM swap_requests 
                          WHERE sender_id = ? AND receiver_id = ? AND offered_skill_id = ? AND wanted_skill_id = ? AND status = 'pending'");
    $stmt->execute([$user['id'], $receiver_id, $offered_skill_id, $wanted_skill_id]);
    
    if ($stmt->fetch()) {
        set_flash_message('warning', 'You already have an active pending swap proposal with this student for these skills.');
    } else {
        $insert = $pdo->prepare("INSERT INTO swap_requests (sender_id, receiver_id, offered_skill_id, wanted_skill_id, status, message) 
                                VALUES (?, ?, ?, ?, 'pending', ?)");
        $insert->execute([$user['id'], $receiver_id, $offered_skill_id, $wanted_skill_id, $message]);
        set_flash_message('success', 'Swap proposal sent successfully! The student will be notified.');
    }

    header('Location: ' . base_url('student/requests.php?tab=sent'));
    exit;
}

header('Location: ' . base_url('student/dashboard.php'));
exit;
