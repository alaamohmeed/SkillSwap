<?php
/**
 * SkillSwap — Admin User Directory & Management with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$admin = require_admin();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'دليل المستخدمين' : 'User Directory') . ' — ' . __('app_name');
$is_app = true;

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $user_id = (int)($_POST['user_id'] ?? 0);

    if ($user_id > 0 && $user_id !== (int)$admin['id']) {
        if ($action === 'toggle_status') {
            $new_status = sanitize($_POST['status'] ?? 'active');
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $user_id]);
            log_admin_action($pdo, $admin['id'], "Changed user #{$user_id} status to {$new_status}");
            set_flash_message('success', $is_ar ? "تم تعديل حالة المستخدم إلى {$new_status}." : "User status updated to {$new_status}.");
        }

        if ($action === 'toggle_role') {
            $new_role = sanitize($_POST['role'] ?? 'student');
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$new_role, $user_id]);
            log_admin_action($pdo, $admin['id'], "Changed user #{$user_id} role to {$new_role}");
            set_flash_message('success', $is_ar ? "تم تعديل صلاحية المستخدم إلى {$new_role}." : "User role updated to {$new_role}.");
        }

        if ($action === 'delete_user') {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            log_admin_action($pdo, $admin['id'], "Deleted user account #{$user_id}");
            set_flash_message('info', $is_ar ? "تم حذف حساب المستخدم نهائياً." : "User account has been permanently removed.");
        }
    } else {
        set_flash_message('error', $is_ar ? 'لا يمكن تنفيذ الإجراء على حسابك الإداري الحالي.' : 'Cannot perform action on your own admin account.');
    }
    header('Location: ' . base_url('admin/users.php'));
    exit;
}

// Search and Filter
$search = sanitize($_GET['q'] ?? '');
$role_filter = sanitize($_GET['role'] ?? 'all');
$status_filter = sanitize($_GET['status'] ?? 'all');

$query = "SELECT u.*,
                 (SELECT COUNT(*) FROM user_skills_offered WHERE user_id = u.id) as offered_count,
                 (SELECT COUNT(*) FROM user_skills_wanted WHERE user_id = u.id) as wanted_count,
                 (SELECT COALESCE(ROUND(AVG(rating), 1), 5.0) FROM ratings WHERE rated_user_id = u.id) as avg_rating
          FROM users u WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.major LIKE ? OR u.university LIKE ?)";
    $term = "%{$search}%";
    $params = array_merge($params, [$term, $term, $term, $term]);
}

if ($role_filter !== 'all') {
    $query .= " AND u.role = ?";
    $params[] = $role_filter;
}

if ($status_filter !== 'all') {
    $query .= " AND u.status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY u.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="app-container">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

  <main class="app-main">
    <header class="app-topbar">
      <div class="topbar-left">
        <button class="mobile-menu-toggle" id="mobileSidebarToggle" aria-label="Toggle menu">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <h1 class="page-title"><?= __('nav_user_directory') ?></h1>
      </div>
      <div class="topbar-right">
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <!-- Search & Filters Bar -->
      <div class="card" style="padding: 20px 24px; margin-bottom: 28px;">
        <form action="<?= base_url('admin/users.php') ?>" method="GET" style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center;">
          <div style="flex: 2; min-width: 240px;">
            <input type="text" name="q" class="form-control" placeholder="<?= $is_ar ? 'بحث بالاسم، البريد، التخصص، الجامعة...' : 'Search by name, email, major, university...' ?>" value="<?= e($search) ?>">
          </div>

          <div style="flex: 1; min-width: 140px;">
            <select name="role" class="form-control form-select">
              <option value="all"><?= $is_ar ? 'جميع الصلاحيات' : 'All Roles' ?></option>
              <option value="student" <?= ($role_filter === 'student') ? 'selected' : '' ?>><?= $is_ar ? 'طالب' : 'Student' ?></option>
              <option value="admin" <?= ($role_filter === 'admin') ? 'selected' : '' ?>><?= $is_ar ? 'مدير' : 'Admin' ?></option>
            </select>
          </div>

          <div style="flex: 1; min-width: 140px;">
            <select name="status" class="form-control form-select">
              <option value="all"><?= $is_ar ? 'جميع الحالات' : 'All Statuses' ?></option>
              <option value="active" <?= ($status_filter === 'active') ? 'selected' : '' ?>><?= $is_ar ? 'نشط' : 'Active' ?></option>
              <option value="blocked" <?= ($status_filter === 'blocked') ? 'selected' : '' ?>><?= $is_ar ? 'محظور' : 'Blocked' ?></option>
              <option value="pending" <?= ($status_filter === 'pending') ? 'selected' : '' ?>><?= $is_ar ? 'معلق' : 'Pending' ?></option>
            </select>
          </div>

          <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><?= __('btn_filter') ?></button>
            <?php if (!empty($search) || $role_filter !== 'all' || $status_filter !== 'all'): ?>
              <a href="<?= base_url('admin/users.php') ?>" class="btn btn-secondary"><?= __('btn_reset') ?></a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Users Table -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <?= $is_ar ? 'كافة الحسابات المسجلة' : 'All Registered Accounts' ?> (<?= count($users) ?>)
          </h3>
        </div>

        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th><?= $is_ar ? 'المستخدم / البريد' : 'User / Email' ?></th>
                <th><?= $is_ar ? 'الجامعة والتخصص' : 'University & Major' ?></th>
                <th><?= $is_ar ? 'الصلاحية' : 'Role' ?></th>
                <th><?= $is_ar ? 'الحالة' : 'Status' ?></th>
                <th><?= $is_ar ? 'المهارات (تدريس / تعلم)' : 'Skills (Teach / Learn)' ?></th>
                <th><?= $is_ar ? 'التقييم' : 'Rating' ?></th>
                <th><?= $is_ar ? 'الإجراءات' : 'Actions' ?></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td>
                    <div style="display: flex; align-items: center; gap: 14px;">
                      <img src="<?= get_avatar_url($u['profile_image']) ?>" alt="Avatar" style="width: 42px; height: 42px; border-radius: 50%; border: 2px solid var(--color-border);">
                      <div>
                        <div style="font-weight: 800; font-size: 0.98rem; color: var(--color-ink);"><?= e($u['full_name']) ?></div>
                        <div style="font-size: 0.8rem; color: var(--color-ink-muted);"><?= e($u['email']) ?></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div style="font-weight: 600; font-size: 0.9rem;"><?= e($u['major']) ?></div>
                    <div style="font-size: 0.8rem; color: var(--color-ink-muted);"><?= e($u['university']) ?></div>
                  </td>
                  <td>
                    <span class="badge badge-<?= ($u['role'] === 'admin') ? 'indigo' : 'neutral' ?>">
                      <?= ucfirst($u['role']) ?>
                    </span>
                  </td>
                  <td>
                    <span class="badge badge-<?= ($u['status'] === 'active') ? 'teal' : (($u['status'] === 'blocked') ? 'danger' : 'amber') ?>">
                      <?= ucfirst($u['status']) ?>
                    </span>
                  </td>
                  <td>
                    <span style="color: var(--color-teal); font-weight: 700; font-family: var(--font-mono);"><?= $u['offered_count'] ?> <?= $is_ar ? 'تدريس' : 'teach' ?></span> / 
                    <span style="color: var(--color-amber); font-weight: 700; font-family: var(--font-mono);"><?= $u['wanted_count'] ?> <?= $is_ar ? 'تعلم' : 'learn' ?></span>
                  </td>
                  <td>
                    <span style="color: #F59E0B; font-weight: 800; font-family: var(--font-mono);">★ <?= $u['avg_rating'] ?></span>
                  </td>
                  <td>
                    <?php if ($u['id'] != $admin['id']): ?>
                      <div style="display: flex; gap: 6px;">
                        <form action="<?= base_url('admin/users.php') ?>" method="POST" style="display: inline;">
                          <input type="hidden" name="action" value="toggle_status">
                          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                          <input type="hidden" name="status" value="<?= ($u['status'] === 'active') ? 'blocked' : 'active' ?>">
                          <button type="submit" class="btn btn-sm <?= ($u['status'] === 'active') ? 'btn-secondary' : 'btn-teal' ?>" title="Toggle Block/Active">
                            <?= ($u['status'] === 'active') ? ($is_ar ? 'حظر' : 'Block') : ($is_ar ? 'تنشيط' : 'Unblock') ?>
                          </button>
                        </form>

                        <form action="<?= base_url('admin/users.php') ?>" method="POST" style="display: inline;" onsubmit="return confirm('<?= $is_ar ? 'حذف حساب ' . e(addslashes($u['full_name'])) . ' نهائياً؟' : 'Permanently delete ' . e(addslashes($u['full_name'])) . '?' ?>');">
                          <input type="hidden" name="action" value="delete_user">
                          <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                          <button type="submit" class="btn btn-danger btn-sm" title="Delete User">&times;</button>
                        </form>
                      </div>
                    <?php else: ?>
                      <span style="font-size: 0.8rem; color: var(--color-ink-faint); font-style: italic;">
                        <?= $is_ar ? 'حسابك الحالي' : 'Current Admin' ?>
                      </span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
