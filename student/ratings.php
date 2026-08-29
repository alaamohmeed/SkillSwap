<?php
/**
 * SkillSwap — Student Ratings & Reviews Hub with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$user = require_student();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'التقييمات والسمعة' : 'Reviews & Reputation') . ' — ' . __('app_name');
$is_app = true;

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action        = $_POST['action'] ?? '';
    $swap_id       = (int)($_POST['swap_id'] ?? 0);
    $rated_user_id = (int)($_POST['rated_user_id'] ?? 0);
    $rating        = (int)($_POST['rating'] ?? 5);
    $comment       = sanitize($_POST['comment'] ?? '');

    if ($action === 'submit_rating' && $swap_id > 0 && $rated_user_id > 0) {
        $rating = max(1, min(5, $rating));

        $check = $pdo->prepare("SELECT id FROM ratings WHERE swap_id = ? AND rated_by_id = ?");
        $check->execute([$swap_id, $user['id']]);
        if (!$check->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO ratings (swap_id, rated_user_id, rated_by_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$swap_id, $rated_user_id, $user['id'], $rating, $comment]);
            set_flash_message('success', $is_ar ? 'شكراً لك! تم نشر تقييمك بنجاح.' : 'Thank you! Your peer review has been posted.');
        } else {
            set_flash_message('info', $is_ar ? 'لقد قمت بتقييم هذا التبادل مسبقاً.' : 'You have already submitted a rating for this swap.');
        }
        header('Location: ' . base_url('student/ratings.php'));
        exit;
    }
}

// User Rating Stats
$rating_summary = get_user_rating_summary($pdo, $user['id']);
$my_reviews = get_user_reviews($pdo, $user['id']);

$stmt = $pdo->prepare("SELECT sr.id as swap_id, 
                              IF(sr.sender_id = ?, sr.receiver_id, sr.sender_id) as partner_id,
                              u.full_name as partner_name, u.profile_image as partner_avatar,
                              s_off.name as offered_name, s_wan.name as wanted_name
                       FROM swap_requests sr
                       JOIN users u ON u.id = IF(sr.sender_id = ?, sr.receiver_id, sr.sender_id)
                       JOIN skills s_off ON sr.offered_skill_id = s_off.id
                       JOIN skills s_wan ON sr.wanted_skill_id = s_wan.id
                       WHERE (sr.sender_id = ? OR sr.receiver_id = ?) 
                         AND sr.status = 'accepted'
                         AND (SELECT COUNT(*) FROM ratings WHERE swap_id = sr.id AND rated_by_id = ?) = 0
                       ORDER BY sr.created_at DESC");
$stmt->execute([$user['id'], $user['id'], $user['id'], $user['id'], $user['id']]);
$pending_reviews = $stmt->fetchAll();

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
        <h1 class="page-title"><?= __('nav_reviews') ?></h1>
      </div>
      <div class="topbar-right">
        <!-- Language Switcher in App Topbar -->
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>

        <a href="<?= base_url('student/sessions.php') ?>" class="btn btn-secondary btn-sm">
          <?= __('nav_sessions') ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <!-- Reputation Overview Hero -->
      <div class="card" style="background: linear-gradient(135deg, #FFFFFF 0%, var(--color-bg-subtle) 100%); padding: 36px; border: 1px solid var(--color-border); box-shadow: var(--shadow-md);">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px;">
          <div style="display: flex; align-items: center; gap: 20px;">
            <div style="width: 84px; height: 84px; background: linear-gradient(135deg, var(--color-amber-light), #FEF3C7); border: 2px solid var(--color-amber-border); border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; font-family: var(--font-mono); box-shadow: var(--shadow-sm);">
              <span style="font-size: 1.9rem; font-weight: 800; color: var(--color-amber); line-height: 1;">
                <?= $rating_summary['average'] ?>
              </span>
              <span style="font-size: 0.65rem; text-transform: uppercase; color: var(--color-ink-muted); font-weight: 700;">/ 5.0</span>
            </div>
            <div>
              <h2 style="font-size: 1.4rem; font-weight: 800; margin-bottom: 4px; color: var(--color-ink);">
                <?= $is_ar ? 'مؤشر السمعة الأكاديمية والتقييم' : 'Student Reputation Score' ?>
              </h2>
              <div style="color: #F59E0B; font-size: 1.25rem; margin-bottom: 4px;">
                <?php 
                  $stars = round($rating_summary['average']);
                  for ($i = 0; $i < 5; $i++) {
                    echo ($i < $stars) ? '★' : '<span style="color:var(--color-border);">★</span>';
                  }
                ?>
              </div>
              <p style="font-size: 0.88rem; color: var(--color-ink-muted);">
                <?= $is_ar ? "مبني على <strong>" . $rating_summary['count'] . " تقييمات طلابية موثقة</strong>." : "Based on <strong>" . $rating_summary['count'] . " verified peer evaluations</strong>." ?>
              </p>
            </div>
          </div>

          <div>
            <span class="badge badge-teal" style="font-size: 0.88rem; padding: 8px 16px;">
              ✓ <?= $is_ar ? 'مشارك معتمد وموثق في المنصة' : 'Verified Campus Exchanger' ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Pending Reviews to Give -->
      <?php if (!empty($pending_reviews)): ?>
        <div class="card" style="border-top: 4px solid var(--color-amber);">
          <div class="card-header">
            <h3 class="card-title" style="color: var(--color-amber);">
              ⭐ <?= $is_ar ? 'تقييمات تنتظر مشاركتك' : 'Pending Peer Reviews' ?> (<?= count($pending_reviews) ?>)
            </h3>
          </div>
          <div style="display: flex; flex-direction: column; gap: 14px;">
            <?php foreach ($pending_reviews as $pr): ?>
              <div style="display: flex; justify-content: space-between; align-items: center; background: var(--color-bg-subtle); padding: 14px 20px; border-radius: var(--radius-md); border: 1px solid var(--color-border);">
                <div style="display: flex; align-items: center; gap: 14px;">
                  <img src="<?= get_avatar_url($pr['partner_avatar']) ?>" alt="Avatar" style="width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--color-border);">
                  <div>
                    <div style="font-weight: 800; font-size: 0.98rem;"><?= e($pr['partner_name']) ?></div>
                    <div style="font-size: 0.82rem; color: var(--color-ink-muted);">
                      <?= e($pr['offered_name']) ?> &harr; <?= e($pr['wanted_name']) ?>
                    </div>
                  </div>
                </div>

                <button type="button" class="btn btn-amber btn-sm" onclick="openRatingModal(<?= $pr['swap_id'] ?>, <?= $pr['partner_id'] ?>, '<?= e(addslashes($pr['partner_name'])) ?>')">
                  <?= __('btn_leave_review') ?> <?= $is_ar ? '&larr;' : '&rarr;' ?>
                </button>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Reviews Received -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <svg style="width: 20px; height: 20px; color: var(--color-indigo);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
            <?= $is_ar ? 'التقييمات والملاحظات المستلمة من زملائك' : 'Feedback From Your Partners' ?> (<?= count($my_reviews) ?>)
          </h3>
        </div>

        <?php if (empty($my_reviews)): ?>
          <div style="text-align: center; padding: 56px 20px;">
            <p style="color: var(--color-ink-muted); font-size: 1.05rem;">
              <?= $is_ar ? 'لا توجد تقييمات مستلمة بعد. أكمل جلسة تعليمية للحصول على أول تقييم!' : 'No reviews received yet. Complete a learning session to receive your first rating!' ?>
            </p>
          </div>
        <?php else: ?>
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <?php foreach ($my_reviews as $rev): ?>
              <div style="padding: 18px 20px; border: 1px solid var(--color-border); border-radius: var(--radius-md); background: var(--color-surface); box-shadow: var(--shadow-xs);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                  <div style="display: flex; align-items: center; gap: 14px;">
                    <img src="<?= get_avatar_url($rev['author_avatar']) ?>" alt="Avatar" style="width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--color-border);">
                    <div>
                      <div style="font-weight: 800; font-size: 1rem; color: var(--color-ink);"><?= e($rev['author_name']) ?></div>
                      <div style="font-size: 0.82rem; color: var(--color-ink-muted);"><?= e($rev['author_major']) ?></div>
                    </div>
                  </div>

                  <div style="text-align: <?= $is_ar ? 'left' : 'right' ?>;">
                    <div style="color: #F59E0B; font-size: 1.1rem;">
                      <?php for ($i = 0; $i < $rev['rating']; $i++): ?>★<?php endfor; ?>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-faint); font-family: var(--font-mono); margin-top: 2px;">
                      <?= time_ago($rev['created_at']) ?>
                    </div>
                  </div>
                </div>

                <p style="font-size: 0.94rem; color: var(--color-ink); line-height: 1.6; background: var(--color-bg-subtle); padding: 14px 16px; border-radius: var(--radius-sm);">
                  <?= e($rev['comment']) ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
