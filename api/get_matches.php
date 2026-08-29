<?php
/**
 * SkillSwap — API: Fetch Live Matches
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!is_logged_in() || !is_student()) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$user_id  = current_user_id();
$category = sanitize($_GET['category'] ?? 'all');
$search   = sanitize($_GET['q'] ?? '');

$matches = getMatchesForUser($pdo, $user_id, $category, $search);

echo json_encode([
    'success' => true,
    'count' => count($matches),
    'matches' => $matches
]);
