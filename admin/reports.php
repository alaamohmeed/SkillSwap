<?php
/**
 * SkillSwap — Admin Reviews & Reports Moderation with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$admin = require_admin();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'التقارير والتقييمات' : 'Reviews & Reports') . ' — ' . __('app_name');
$is_app = true;

// Handle Review Moderation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $rating_id = (int)($_POST['rating_id'] ?? 0);

    if ($action === 'delete_rating' && $rating_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM ratings WHERE id = ?");
        $stmt->execute([$rating_id]);
        log_admin_action($pdo, $admin['id'], "Deleted inappropriate rating #{$rating_id}");
        set_flash_message('info', $is_ar ? 'تم حذف التقييم بنجاح.' : 'Rating review deleted.');
        header('Location: ' . base_url('admin/reports.php'));
        exit;
    }
}

$rating_filter = (int)($_GET['rating'] ?? 0);

$query = "SELECT r.*,
                 u_rated.full_name as rated_user_name,
                 u_by.full_name as reviewer_name,
                 sr.offered_skill_id, sr.wanted_skill_id
          FROM ratings r
          JOIN users u_rated ON r.rated_user_id = u_rated.id
          JOIN users u_by ON r.rated_by_id = u_by.id
          JOIN swap_requests sr ON r.swap_id = sr.id
          WHERE 1=1";
$params = [];

if ($rating_filter > 0 && $rating_filter <= 5) {
    $query .= " AND r.rating = ?";
    $params[] = $rating_filter;
}

$query .= " ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

$counts = [];
for ($i = 1; $i <= 5; $i++) {
    $c_stmt = $pdo->prepare("SELECT COUNT(*) FROM ratings WHERE rating = ?");
    $c_stmt->execute([$i]);
    $counts[$i] = (int)$c_stmt->fetchColumn();
}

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
        <h1 class="page-title"><?= __('nav_reports_reviews') ?></h1>
      </div>
      <div class="topbar-right">
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <!-- Ratings Breakdown Row -->
      <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 28px;">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <a href="<?= base_url('admin/reports.php?rating=' . $i) ?>" style="text-decoration: none;">
            <div class="card" style="margin-bottom: 0; padding: 16px; text-align: center; border: 1px solid <?= ($rating_filter === $i) ? 'var(--color-indigo)' : 'var(--color-border)' ?>; box-shadow: var(--shadow-sm);">
              <div style="color: #F59E0B; font-weight: 800; font-size: 1.1rem;"><?= str_repeat('★', $i) ?></div>
              <div style="font-family: var(--font-mono); font-weight: 800; font-size: 1.4rem; margin-top: 4px; color: var(--color-ink);"><?= $counts[$i] ?></div>
              <div style="font-size: 0.75rem; color: var(--color-ink-muted); font-weight: 600;"><?= __('reviews_count') ?></div>
            </div>
          </a>
        <?php endfor; ?>
      </div>

      <!-- Reviews Table -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"><?= $is_ar ? 'تقييمات الطلاب المسجلة' : 'Submitted Peer Reviews' ?> (<?= count($reviews) ?>)</h3>
          <?php if ($rating_filter > 0): ?>
            <a href="<?= base_url('admin/reports.php') ?>" class="btn btn-secondary btn-sm"><?= __('btn_reset') ?></a>
          <?php endif; ?>
        </div>

        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th><?= $is_ar ? 'التقييم' : 'Rating' ?></th>
                <th><?= $is_ar ? 'الطالب المقيم' : 'Student Being Evaluated' ?></th>
                <th><?= $is_ar ? 'الكاتب' : 'Reviewer' ?></th>
                <th><?= $is_ar ? 'الملاحظة والتعليق' : 'Comment' ?></th>
                <th><?= $is_ar ? 'التاريخ' : 'Date' ?></th>
                <th><?= $is_ar ? 'الإجراء' : 'Action' ?></th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($reviews)): ?>
                <tr>
                  <td colspan="6" style="text-align: center; color: var(--color-ink-muted); padding: 40px;"><?= $is_ar ? 'لا توجد تقييمات مطابقة.' : 'No reviews found.' ?></td>
                </tr>
              <?php else: ?>
                <?php foreach ($reviews as $rev): ?>
                  <tr>
                    <td>
                      <div style="color: #F59E0B; font-size: 1rem;">
                        <?php for ($i = 0; $i < $rev['rating']; $i++): ?>★<?php endfor; ?>
                      </div>
                    </td>
                    <td>
                      <strong style="color: var(--color-ink);"><?= e($rev['rated_user_name']) ?></strong>
                    </td>
                    <td>
                      <span style="color: var(--color-ink-muted);"><?= e($rev['reviewer_name']) ?></span>
                    </td>
                    <td style="max-width: 320px;">
                      <div style="font-size: 0.92rem; font-style: italic; color: var(--color-ink);">
                        "<?= e($rev['comment']) ?>"
                      </div>
                    </td>
                    <td style="font-family: var(--font-mono); font-size: 0.8rem; color: var(--color-ink-faint);">
                      <?= time_ago($rev['created_at']) ?>
                    </td>
                    <td>
                      <form action="<?= base_url('admin/reports.php') ?>" method="POST" style="display: inline;" onsubmit="return confirm('<?= $is_ar ? 'حذف هذا التقييم؟' : 'Delete this review?' ?>');">
                        <input type="hidden" name="action" value="delete_rating">
                        <input type="hidden" name="rating_id" value="<?= $rev['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm" title="Remove Review">&times;</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
