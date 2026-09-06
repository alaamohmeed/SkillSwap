<?php
/**
 * SkillSwap — Core Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/lang.php';

/**
 * Base URL helper
 * Reliably calculates the application base path across all deployment environments:
 * - Hosted root domains (e.g. https://skillswap.alwaysdata.net/)
 * - Localhost subfolders (e.g. http://localhost/SkillSwap/)
 * - PHP built-in server (e.g. http://localhost:8000/)
 */
function get_base_path() {
    static $base_path = null;
    if ($base_path !== null) {
        return $base_path;
    }
    
    // Project root directory on filesystem
    $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    
    // Entry script on filesystem
    $scriptFilename = '';
    if (!empty($_SERVER['SCRIPT_FILENAME'])) {
        $scriptFilename = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']) ?: str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']));
    }
    
    if (!empty($scriptFilename) && !empty($projectRoot) && str_starts_with($scriptFilename, $projectRoot)) {
        $relativeScript = substr($scriptFilename, strlen($projectRoot));
        $relativeScript = '/' . ltrim($relativeScript, '/');
        
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        
        // If scriptName ends with relativeScript, strip it off to get the base web path
        if (str_ends_with($scriptName, $relativeScript)) {
            $base = substr($scriptName, 0, -strlen($relativeScript));
            $base_path = rtrim($base, '/');
            return $base_path;
        }
    }
    
    // Fallback if SCRIPT_FILENAME is not standard
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $subdirs = ['/admin', '/student', '/auth', '/api', '/includes', '/config', '/assets'];
    foreach ($subdirs as $sub) {
        if (str_ends_with($scriptDir, $sub)) {
            $scriptDir = substr($scriptDir, 0, -strlen($sub));
            break;
        }
    }
    $base_path = rtrim($scriptDir, '/');
    return $base_path;
}

function base_url($path = '') {
    $base = get_base_path();
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base ? ($base . '/') : '/';
    }
    return $base ? ($base . '/' . $path) : ('/' . $path);
}

/**
 * HTML Escape Helper
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * Clean user text input
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return trim(strip_tags((string)$data));
}

/**
 * Flash Messages Helper
 */
function set_flash_message($type, $message) {
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }
    $_SESSION['flash_messages'][] = [
        'type' => $type, // 'success', 'error', 'info', 'warning'
        'message' => $message
    ];
}

function get_flash_messages() {
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

function render_flash_messages() {
    $messages = get_flash_messages();
    if (empty($messages)) return '';
    
    $html = '<div class="flash-messages-container">';
    foreach ($messages as $msg) {
        $type = e($msg['type']);
        $text = e($msg['message']);
        $icon = match($type) {
            'success' => '<svg class="flash-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>',
            'error'   => '<svg class="flash-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>',
            'warning' => '<svg class="flash-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>',
            default   => '<svg class="flash-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>'
        };
        $html .= "<div class=\"flash-alert flash-{$type}\">{$icon}<span>{$text}</span><button class=\"flash-close\" onclick=\"this.parentElement.remove()\">&times;</button></div>";
    }
    $html .= '</div>';
    return $html;
}

/**
 * Authentication Helpers
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function get_logged_in_user($pdo) {
    if (!is_logged_in()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function is_student() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'student';
}

function login_user($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_avatar'] = $user['profile_image'];
}

function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Avatar Helper
 */
function get_avatar_url($avatar_filename) {
    if (empty($avatar_filename) || $avatar_filename === 'default_avatar.svg' || $avatar_filename === 'default_avatar.png') {
        return base_url('assets/images/default_avatar.svg');
    }
    
    $clean_filename = basename($avatar_filename);
    $uploadPath = __DIR__ . '/../assets/images/uploads/' . $clean_filename;
    if (file_exists($uploadPath)) {
        return base_url('assets/images/uploads/' . $clean_filename);
    }
    
    $baseImagePath = __DIR__ . '/../assets/images/' . $clean_filename;
    if (file_exists($baseImagePath)) {
        return base_url('assets/images/' . $clean_filename);
    }
    
    return base_url('assets/images/default_avatar.svg');
}

/**
 * Skills & Categories Queries
 */
function get_all_skills($pdo) {
    $stmt = $pdo->query("SELECT s.*, u.full_name as creator_name,
                         (SELECT COUNT(*) FROM user_skills_offered WHERE skill_id = s.id) as offered_count,
                         (SELECT COUNT(*) FROM user_skills_wanted WHERE skill_id = s.id) as wanted_count
                         FROM skills s
                         LEFT JOIN users u ON s.created_by = u.id
                         ORDER BY s.category ASC, s.name ASC");
    return $stmt->fetchAll();
}

function get_all_categories($pdo) {
    $stmt = $pdo->query("SELECT DISTINCT category FROM skills ORDER BY category ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function get_skills_by_category($pdo) {
    $skills = get_all_skills($pdo);
    $grouped = [];
    foreach ($skills as $skill) {
        $grouped[$skill['category']][] = $skill;
    }
    return $grouped;
}

function get_user_offered_skills($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT s.id, s.name, s.category, uso.level, uso.id as offered_id
                          FROM user_skills_offered uso
                          JOIN skills s ON uso.skill_id = s.id
                          WHERE uso.user_id = ?
                          ORDER BY s.name ASC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function get_user_wanted_skills($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT s.id, s.name, s.category, usw.id as wanted_id
                          FROM user_skills_wanted usw
                          JOIN skills s ON usw.skill_id = s.id
                          WHERE usw.user_id = ?
                          ORDER BY s.name ASC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

/**
 * Matching Logic as defined in Section 5 of SkillSwap.md
 * Compatibility % = (matched skills in both directions * 2) / (total wanted + offered of both) * 100
 */
function getMatchesForUser($pdo, $user_id, $category_filter = null, $search_term = '', $min_match = 0) {
    // 1. Current user skills
    $my_offered = get_user_offered_skills($pdo, $user_id);
    $my_wanted = get_user_wanted_skills($pdo, $user_id);
    
    $my_offered_ids = array_column($my_offered, 'id');
    $my_wanted_ids = array_column($my_wanted, 'id');
    
    // Map of skills for quick metadata access
    $my_offered_map = [];
    foreach ($my_offered as $s) {
        $my_offered_map[$s['id']] = $s;
    }
    $my_wanted_map = [];
    foreach ($my_wanted as $s) {
        $my_wanted_map[$s['id']] = $s;
    }

    // 2. Fetch all other active students
    $stmt = $pdo->prepare("SELECT u.id, u.full_name, u.email, u.university, u.major, u.bio, u.profile_image, u.created_at
                          FROM users u
                          WHERE u.id != ? AND u.role = 'student' AND u.status = 'active'
                          ORDER BY u.full_name ASC");
    $stmt->execute([$user_id]);
    $candidates = $stmt->fetchAll();
    
    $matches = [];
    
    foreach ($candidates as $candidate) {
        $c_id = $candidate['id'];
        $c_offered = get_user_offered_skills($pdo, $c_id);
        $c_wanted = get_user_wanted_skills($pdo, $c_id);
        
        $c_offered_ids = array_column($c_offered, 'id');
        $c_wanted_ids = array_column($c_wanted, 'id');
        
        // Skills candidate offers that I want (They can teach me)
        $they_teach_me = [];
        foreach ($c_offered as $s) {
            if (in_array($s['id'], $my_wanted_ids)) {
                $they_teach_me[] = $s;
            }
        }
        
        // Skills I offer that candidate wants (I can teach them)
        $i_teach_them = [];
        foreach ($my_offered as $s) {
            if (in_array($s['id'], $c_wanted_ids)) {
                $i_teach_them[] = $s;
            }
        }
        
        $count_they_teach = count($they_teach_me);
        $count_i_teach = count($i_teach_them);
        $total_matched = $count_they_teach + $count_i_teach;
        
        // Only consider if there is at least some connection or skill overlap
        $total_skills_both = count($my_offered) + count($my_wanted) + count($c_offered) + count($c_wanted);
        
        if ($total_skills_both > 0 && $total_matched > 0) {
            $raw_percent = (($total_matched * 2) / $total_skills_both) * 100;
            // Generous scale so good matches are distinct (e.g. 50% - 98%)
            $compatibility = round(min(100, max(15, $raw_percent * 1.5)));
            
            // Mutual (two-way) bonus
            $is_mutual = ($count_they_teach > 0 && $count_i_teach > 0);
            if ($is_mutual) {
                $compatibility = min(100, max(75, $compatibility));
            }
        } else {
            $compatibility = 0;
            $is_mutual = false;
        }
        
        // Swap Meter visual distribution: give vs get
        $give_weight = ($total_matched > 0) ? round(($count_i_teach / $total_matched) * 100) : 50;
        $get_weight = 100 - $give_weight;
        
        // Filter by category if specified
        if ($category_filter && $category_filter !== 'all') {
            $has_category = false;
            foreach ($c_offered as $s) {
                if (strcasecmp($s['category'], $category_filter) === 0) {
                    $has_category = true;
                    break;
                }
            }
            if (!$has_category) continue;
        }
        
        // Filter by search query (name, major, skills)
        if (!empty($search_term)) {
            $term = strtolower($search_term);
            $name_match = str_contains(strtolower($candidate['full_name']), $term);
            $major_match = str_contains(strtolower($candidate['major']), $term);
            $univ_match = str_contains(strtolower($candidate['university']), $term);
            
            $skill_match = false;
            foreach ($c_offered as $s) {
                if (str_contains(strtolower($s['name']), $term)) {
                    $skill_match = true;
                    break;
                }
            }
            foreach ($c_wanted as $s) {
                if (str_contains(strtolower($s['name']), $term)) {
                    $skill_match = true;
                    break;
                }
            }
            
            if (!$name_match && !$major_match && !$univ_match && !$skill_match) {
                continue;
            }
        }
        
        if ($compatibility < $min_match) {
            continue;
        }
        
        // Candidate rating summary
        $rating_data = get_user_rating_summary($pdo, $c_id);
        
        $matches[] = [
            'user' => $candidate,
            'offered_skills' => $c_offered,
            'wanted_skills' => $c_wanted,
            'they_teach_me' => $they_teach_me,
            'i_teach_them' => $i_teach_them,
            'is_mutual' => $is_mutual,
            'compatibility' => $compatibility,
            'give_weight' => $give_weight,
            'get_weight' => $get_weight,
            'rating' => $rating_data['average'],
            'rating_count' => $rating_data['count']
        ];
    }
    
    // Sort: Mutual matches first, then highest compatibility %
    usort($matches, function ($a, $b) {
        if ($a['is_mutual'] !== $b['is_mutual']) {
            return $b['is_mutual'] ? 1 : -1;
        }
        return $b['compatibility'] <=> $a['compatibility'];
    });
    
    return $matches;
}

/**
 * User Rating Summary
 */
function get_user_rating_summary($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as review_count
                          FROM ratings WHERE rated_user_id = ?");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    
    $avg = ($row && $row['avg_rating']) ? round((float)$row['avg_rating'], 1) : 5.0;
    $count = ($row) ? (int)$row['review_count'] : 0;
    
    return [
        'average' => $avg,
        'count' => $count
    ];
}

function get_user_reviews($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT r.*, u.full_name as author_name, u.profile_image as author_avatar, u.major as author_major
                          FROM ratings r
                          JOIN users u ON r.rated_by_id = u.id
                          WHERE r.rated_user_id = ?
                          ORDER BY r.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

/**
 * Platform Stats
 */
function get_platform_stats($pdo) {
    $stats = [];
    
    $stats['total_students'] = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND status = 'active'")->fetchColumn();
    $stats['total_skills'] = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
    $stats['total_swaps'] = $pdo->query("SELECT COUNT(*) FROM swap_requests WHERE status = 'accepted'")->fetchColumn();
    $stats['total_sessions'] = $pdo->query("SELECT COUNT(*) FROM sessions WHERE status = 'completed'")->fetchColumn();
    $stats['avg_satisfaction'] = $pdo->query("SELECT COALESCE(ROUND(AVG(rating), 1), 4.9) FROM ratings")->fetchColumn();
    
    return $stats;
}

/**
 * Admin Log Action
 */
function log_admin_action($pdo, $admin_id, $action) {
    $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action) VALUES (?, ?)");
    $stmt->execute([$admin_id, $action]);
}

/**
 * Relative time formatter
 */
function time_ago($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return round($diff / 60) . 'm ago';
    if ($diff < 86400) return round($diff / 3600) . 'h ago';
    if ($diff < 604800) return round($diff / 86400) . 'd ago';
    return date('M j, Y', $time);
}
