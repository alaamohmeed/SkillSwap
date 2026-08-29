<?php
/**
 * SkillSwap — API: Update Swap Request Status
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$user = get_logged_in_user($pdo);
$request_id = (int)($_POST['request_id'] ?? 0);
$status = sanitize($_POST['status'] ?? '');

$allowed_statuses = ['accepted', 'rejected', 'cancelled'];
if (!in_array($status, $allowed_statuses) || $request_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM swap_requests WHERE id = ?");
$stmt->execute([$request_id]);
$req = $stmt->fetch();

if (!$req) {
    echo json_encode(['success' => false, 'error' => 'Request not found']);
    exit;
}

if ($status === 'cancelled' && $req['sender_id'] != $user['id']) {
    echo json_encode(['success' => false, 'error' => 'Forbidden']);
    exit;
}

if (($status === 'accepted' || $status === 'rejected') && $req['receiver_id'] != $user['id'] && $user['role'] !== 'admin') {
    echo json_encode(['success' => false, 'error' => 'Forbidden']);
    exit;
}

$update = $pdo->prepare("UPDATE swap_requests SET status = ? WHERE id = ?");
$update->execute([$status, $request_id]);

echo json_encode(['success' => true, 'new_status' => $status]);
