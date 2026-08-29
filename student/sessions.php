<?php
/**
 * SkillSwap — Student Learning Sessions Management with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$user = require_student();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'جلسات التعلم' : 'Learning Sessions') . ' — ' . __('app_name');
$is_app = true;

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action     = $_POST['action'] ?? '';
    $session_id = (int)($_POST['session_id'] ?? 0);

    if ($action === 'create_session') {
        $swap_id          = (int)($_POST['swap_id'] ?? 0);
        $session_date     = sanitize($_POST['session_date'] ?? '');
        $session_time     = sanitize($_POST['session_time'] ?? '');
        $location_or_link = sanitize($_POST['location_or_link'] ?? '');
        $notes            = sanitize($_POST['notes'] ?? '');

        if ($swap_id > 0 && !empty($session_date) && !empty($session_time) && !empty($location_or_link)) {
            $stmt = $pdo->prepare("SELECT id FROM swap_requests WHERE id = ? AND (sender_id = ? OR receiver_id = ?) AND status = 'accepted'");
            $stmt->execute([$swap_id, $user['id'], $user['id']]);
            if ($stmt->fetch()) {
                $ins = $pdo->prepare("INSERT INTO sessions (swap_id, session_date, session_time, location_or_link, status, notes) 
                                      VALUES (?, ?, ?, ?, 'upcoming', ?)");
                $ins->execute([$swap_id, $session_date, $session_time, $location_or_link, $notes]);
                set_flash_message('success', $is_ar ? 'تمت جدولة الجلسة التعليمية بنجاح!' : 'Learning session scheduled successfully!');
            }
        }
        header('Location: ' . base_url('student/sessions.php'));
        exit;
    }

    if ($action === 'complete_session') {
        $stmt = $pdo->prepare("UPDATE sessions s 
                               JOIN swap_requests sr ON s.swap_id = sr.id 
                               SET s.status = 'completed' 
                               WHERE s.id = ? AND (sr.sender_id = ? OR sr.receiver_id = ?)");
        $stmt->execute([$session_id, $user['id'], $user['id']]);
        
        $stmt2 = $pdo->prepare("SELECT sr.id as swap_id, sr.sender_id, sr.receiver_id,
                                       IF(sr.sender_id = ?, sr.receiver_id, sr.sender_id) as partner_id
                                FROM sessions s
                                JOIN swap_requests sr ON s.swap_id = sr.id
                                WHERE s.id = ?");
        $stmt2->execute([$user['id'], $session_id]);
        $row = $stmt2->fetch();

        set_flash_message('success', $is_ar ? 'تم تحديد الجلسة كمكتملة! يرجى تقديم تقييمك لزميلك.' : 'Session marked as completed! Please take a moment to leave a peer review.');
        if ($row) {
            header('Location: ' . base_url('student/ratings.php?rate_swap=' . $row['swap_id'] . '&partner_id=' . $row['partner_id']));
            exit;
        }
        header('Location: ' . base_url('student/sessions.php'));
        exit;
    }

    if ($action === 'cancel_session') {
        $stmt = $pdo->prepare("UPDATE sessions s 
                               JOIN swap_requests sr ON s.swap_id = sr.id 
                               SET s.status = 'cancelled' 
                               WHERE s.id = ? AND (sr.sender_id = ? OR sr.receiver_id = ?)");
        $stmt->execute([$session_id, $user['id'], $user['id']]);
        set_flash_message('info', $is_ar ? 'تم إلغاء الجلسة.' : 'Session has been cancelled.');
        header('Location: ' . base_url('student/sessions.php'));
        exit;
    }
}

// Fetch sessions
$stmt = $pdo->prepare("SELECT s.*, 
                              sr.sender_id, sr.receiver_id,
                              u_sender.full_name as sender_name, u_sender.profile_image as sender_avatar,
                              u_recv.full_name as receiver_name, u_recv.profile_image as receiver_avatar,
                              s_off.name as offered_skill, s_wan.name as wanted_skill,
                              (SELECT COUNT(*) FROM ratings WHERE swap_id = sr.id AND rated_by_id = ?) as already_rated
                       FROM sessions s
                       JOIN swap_requests sr ON s.swap_id = sr.id
                       JOIN users u_sender ON sr.sender_id = u_sender.id
                       JOIN users u_recv ON sr.receiver_id = u_recv.id
                       JOIN skills s_off ON sr.offered_skill_id = s_off.id
                       JOIN skills s_wan ON sr.wanted_skill_id = s_wan.id
                       WHERE sr.sender_id = ? OR sr.receiver_id = ?
                       ORDER BY s.session_date ASC, s.session_time ASC");
$stmt->execute([$user['id'], $user['id'], $user['id']]);
$all_sessions = $stmt->fetchAll();

$upcoming_sessions  = array_filter($all_sessions, fn($s) => $s['status'] === 'upcoming');
$completed_sessions = array_filter($all_sessions, fn($s) => $s['status'] === 'completed');
$cancelled_sessions = array_filter($all_sessions, fn($s) => $s['status'] === 'cancelled');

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
        <h1 class="page-title"><?= __('nav_sessions') ?></h1>
      </div>
      <div class="topbar-right">
        <!-- Language Switcher in App Topbar -->
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>

        <a href="<?= base_url('student/requests.php') ?>" class="btn btn-secondary btn-sm">
          <?= $is_ar ? 'الطلبات المقبولة' : 'Accepted Swaps' ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <div class="tabs-container">
        <div class="tabs-nav">
          <button type="button" class="tab-btn active" onclick="switchTab(event, 'tab-upcoming')">
            <?= __('status_upcoming') ?> (<?= count($upcoming_sessions) ?>)
          </button>
          <button type="button" class="tab-btn" onclick="switchTab(event, 'tab-completed')">
            <?= __('status_completed') ?> (<?= count($completed_sessions) ?>)
          </button>
          <button type="button" class="tab-btn" onclick="switchTab(event, 'tab-cancelled')">
            <?= __('status_cancelled') ?> (<?= count($cancelled_sessions) ?>)
          </button>
        </div>

        <!-- 1. Upcoming Sessions -->
        <div id="tab-upcoming" class="tab-pane" style="display: block;">
          <?php if (empty($upcoming_sessions)): ?>
            <div class="card" style="text-align: center; padding: 56px;">
              <p style="color: var(--color-ink-muted); font-size: 1.05rem;">
                <?= $is_ar ? 'لا توجد جلسات تعليمية قادمة.' : 'No upcoming sessions scheduled.' ?>
              </p>
              <a href="<?= base_url('student/requests.php') ?>" class="btn btn-teal btn-sm" style="margin-top: 14px;">
                <?= $is_ar ? 'جدولة جلسة من الطلبات المقبولة' : 'Schedule from Accepted Requests' ?>
              </a>
            </div>
          <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 18px;">
              <?php foreach ($upcoming_sessions as $sess): 
                $is_sender = ($sess['sender_id'] == $user['id']);
                $partner_name = $is_sender ? $sess['receiver_name'] : $sess['sender_name'];
                $partner_avatar = $is_sender ? $sess['receiver_avatar'] : $sess['sender_avatar'];
                $partner_id = $is_sender ? $sess['receiver_id'] : $sess['sender_id'];
              ?>
                <div class="card" style="margin-bottom: 0; border-left: 4px solid var(--color-teal);">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; gap: 16px; align-items: center;">
                      <img src="<?= get_avatar_url($partner_avatar) ?>" alt="Avatar" style="width: 54px; height: 54px; border-radius: 50%; border: 2px solid var(--color-border);">
                      <div>
                        <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 2px;">
                          <?= $is_ar ? 'جلسة مع ' . e($partner_name) : 'Session with ' . e($partner_name) ?>
                        </h3>
                        <div style="font-size: 0.88rem; color: var(--color-teal); font-weight: 700;">
                          <?= e($sess['offered_skill']) ?> &harr; <?= e($sess['wanted_skill']) ?>
                        </div>
                      </div>
                    </div>

                    <div style="text-align: <?= $is_ar ? 'left' : 'right' ?>;">
                      <div style="font-family: var(--font-mono); font-weight: 800; font-size: 1.15rem; color: var(--color-indigo);">
                        <?= date('M j, Y', strtotime($sess['session_date'])) ?>
                      </div>
                      <div style="font-family: var(--font-mono); font-size: 0.88rem; color: var(--color-ink-muted);">
                        <?= date('g:i A', strtotime($sess['session_time'])) ?>
                      </div>
                    </div>
                  </div>

                  <div style="background: var(--color-bg-subtle); padding: 16px 20px; border-radius: var(--radius-md); margin: 18px 0; border: 1px solid var(--color-border);">
                    <div style="margin-bottom: 8px;">
                      <span style="font-size: 0.75rem; text-transform: uppercase; font-family: var(--font-mono); color: var(--color-ink-muted); font-weight: 800;">
                        <?= $is_ar ? 'المكان أو الرابط:' : 'Location / Link:' ?>
                      </span>
                      <div style="font-weight: 700; color: var(--color-ink); word-break: break-all; margin-top: 2px;">
                        <?php if (str_starts_with($sess['location_or_link'], 'http')): ?>
                          <a href="<?= e($sess['location_or_link']) ?>" target="_blank" rel="noopener noreferrer" style="color: var(--color-indigo); text-decoration: underline;">
                            <?= e($sess['location_or_link']) ?> &UpperRightArrow;
                          </a>
                        <?php else: ?>
                          <?= e($sess['location_or_link']) ?>
                        <?php endif; ?>
                      </div>
                    </div>

                    <?php if (!empty($sess['notes'])): ?>
                      <div style="font-size: 0.88rem; color: var(--color-ink-muted); border-top: 1px dashed var(--color-border); padding-top: 8px; margin-top: 8px;">
                        <strong><?= $is_ar ? 'ملاحظات:' : 'Notes:' ?></strong> <?= e($sess['notes']) ?>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center; border-top: 1px solid var(--color-border-light); padding-top: 16px;">
                    <form action="<?= base_url('student/sessions.php') ?>" method="POST" style="display: inline;">
                      <input type="hidden" name="action" value="cancel_session">
                      <input type="hidden" name="session_id" value="<?= $sess['id'] ?>">
                      <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('<?= $is_ar ? 'إلغاء هذه الجلسة؟' : 'Cancel this session?' ?>');">
                        <?= $is_ar ? 'إلغاء الجلسة' : 'Cancel Session' ?>
                      </button>
                    </form>

                    <form action="<?= base_url('student/sessions.php') ?>" method="POST" style="display: inline;">
                      <input type="hidden" name="action" value="complete_session">
                      <input type="hidden" name="session_id" value="<?= $sess['id'] ?>">
                      <button type="submit" class="btn btn-teal btn-sm">
                        <?= $is_ar ? 'تحديد كمكتملة ✓' : 'Mark as Completed &check;' ?>
                      </button>
                    </form>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- 2. Completed Sessions -->
        <div id="tab-completed" class="tab-pane" style="display: none;">
          <?php if (empty($completed_sessions)): ?>
            <div class="card" style="text-align: center; padding: 56px;">
              <p style="color: var(--color-ink-muted);"><?= $is_ar ? 'لا توجد جلسات مكتملة حتى الآن.' : 'No completed sessions yet.' ?></p>
            </div>
          <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <?php foreach ($completed_sessions as $sess): 
                $is_sender = ($sess['sender_id'] == $user['id']);
                $partner_name = $is_sender ? $sess['receiver_name'] : $sess['sender_name'];
                $partner_avatar = $is_sender ? $sess['receiver_avatar'] : $sess['sender_avatar'];
                $partner_id = $is_sender ? $sess['receiver_id'] : $sess['sender_id'];
              ?>
                <div class="card" style="margin-bottom: 0;">
                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; gap: 14px; align-items: center;">
                      <img src="<?= get_avatar_url($partner_avatar) ?>" alt="Avatar" style="width: 46px; height: 46px; border-radius: 50%; border: 2px solid var(--color-border);">
                      <div>
                        <div style="font-weight: 800; font-size: 1.05rem;"><?= e($partner_name) ?></div>
                        <div style="font-size: 0.82rem; color: var(--color-ink-muted);">
                          <?= date('M j, Y', strtotime($sess['session_date'])) ?> &bull; <?= e($sess['offered_skill']) ?> &harr; <?= e($sess['wanted_skill']) ?>
                        </div>
                      </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 12px;">
                      <span class="badge badge-teal"><?= __('status_completed') ?></span>
                      <?php if ($sess['already_rated'] > 0): ?>
                        <span class="badge badge-neutral">✓ <?= $is_ar ? 'تم التقييم' : 'Review Submitted' ?></span>
                      <?php else: ?>
                        <button type="button" class="btn btn-amber btn-sm" onclick="openRatingModal(<?= $sess['swap_id'] ?>, <?= $partner_id ?>, '<?= e(addslashes($partner_name)) ?>')">
                          ★ <?= __('btn_leave_review') ?>
                        </button>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- 3. Cancelled Sessions -->
        <div id="tab-cancelled" class="tab-pane" style="display: none;">
          <?php if (empty($cancelled_sessions)): ?>
            <div class="card" style="text-align: center; padding: 56px;">
              <p style="color: var(--color-ink-muted);"><?= $is_ar ? 'لا توجد جلسات ملغاة.' : 'No cancelled sessions.' ?></p>
            </div>
          <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 16px;">
              <?php foreach ($cancelled_sessions as $sess): ?>
                <div class="card" style="margin-bottom: 0; opacity: 0.8;">
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                      <div style="font-weight: 700;"><?= date('M j, Y', strtotime($sess['session_date'])) ?></div>
                      <div style="font-size: 0.82rem; color: var(--color-ink-muted);"><?= e($sess['location_or_link']) ?></div>
                    </div>
                    <span class="badge badge-danger"><?= __('status_cancelled') ?></span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
