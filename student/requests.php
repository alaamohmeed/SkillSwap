<?php
/**
 * SkillSwap — Student Swap Requests Management with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$user = require_student();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'طلبات التبادل' : 'Swap Requests') . ' — ' . __('app_name');
$is_app = true;

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action'] ?? '';
    $request_id = (int)($_POST['request_id'] ?? 0);

    if ($action === 'accept') {
        $stmt = $pdo->prepare("UPDATE swap_requests SET status = 'accepted' WHERE id = ? AND receiver_id = ?");
        $stmt->execute([$request_id, $user['id']]);
        set_flash_message('success', $is_ar ? 'تم قبول طلب التبادل! يمكنك الآن جدولة جلسة تعليمية.' : 'Swap request accepted! You can now schedule a learning session.');
        header('Location: ' . base_url('student/requests.php?tab=received'));
        exit;
    }

    if ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE swap_requests SET status = 'rejected' WHERE id = ? AND receiver_id = ?");
        $stmt->execute([$request_id, $user['id']]);
        set_flash_message('info', $is_ar ? 'تم رفض طلب التبادل.' : 'Swap request declined.');
        header('Location: ' . base_url('student/requests.php?tab=received'));
        exit;
    }

    if ($action === 'cancel') {
        $stmt = $pdo->prepare("UPDATE swap_requests SET status = 'cancelled' WHERE id = ? AND sender_id = ?");
        $stmt->execute([$request_id, $user['id']]);
        set_flash_message('info', $is_ar ? 'تم إلغاء الطلب.' : 'Swap request cancelled.');
        header('Location: ' . base_url('student/requests.php?tab=sent'));
        exit;
    }
}

// Fetch Received Requests
$stmt = $pdo->prepare("SELECT sr.*, 
                              u.full_name as sender_name, u.email as sender_email, u.major as sender_major, u.university as sender_univ, u.profile_image as sender_avatar,
                              s_off.name as offered_skill_name, s_wan.name as wanted_skill_name,
                              (SELECT COUNT(*) FROM sessions WHERE swap_id = sr.id) as session_count
                       FROM swap_requests sr
                       JOIN users u ON sr.sender_id = u.id
                       JOIN skills s_off ON sr.offered_skill_id = s_off.id
                       JOIN skills s_wan ON sr.wanted_skill_id = s_wan.id
                       WHERE sr.receiver_id = ?
                       ORDER BY sr.created_at DESC");
$stmt->execute([$user['id']]);
$received_requests = $stmt->fetchAll();

// Fetch Sent Requests
$stmt2 = $pdo->prepare("SELECT sr.*, 
                               u.full_name as receiver_name, u.email as receiver_email, u.major as receiver_major, u.university as receiver_univ, u.profile_image as receiver_avatar,
                               s_off.name as offered_skill_name, s_wan.name as wanted_skill_name,
                               (SELECT COUNT(*) FROM sessions WHERE swap_id = sr.id) as session_count
                        FROM swap_requests sr
                        JOIN users u ON sr.receiver_id = u.id
                        JOIN skills s_off ON sr.offered_skill_id = s_off.id
                        JOIN skills s_wan ON sr.wanted_skill_id = s_wan.id
                        WHERE sr.sender_id = ?
                        ORDER BY sr.created_at DESC");
$stmt2->execute([$user['id']]);
$sent_requests = $stmt2->fetchAll();

$active_tab = sanitize($_GET['tab'] ?? 'received');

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
        <h1 class="page-title"><?= __('nav_swap_requests') ?></h1>
      </div>
      <div class="topbar-right">
        <!-- Language Switcher in App Topbar -->
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>

        <a href="<?= base_url('student/dashboard.php') ?>" class="btn btn-primary btn-sm">
          + <?= $is_ar ? 'بحث عن شريك' : 'New Swap Match' ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <div class="tabs-container">
        <div class="tabs-nav">
          <button type="button" class="tab-btn <?= ($active_tab === 'received') ? 'active' : '' ?>" onclick="switchTab(event, 'tab-received')">
            <?= __('incoming_requests') ?> (<?= count(array_filter($received_requests, fn($r) => $r['status'] === 'pending')) ?>)
          </button>
          <button type="button" class="tab-btn <?= ($active_tab === 'sent') ? 'active' : '' ?>" onclick="switchTab(event, 'tab-sent')">
            <?= __('sent_requests') ?> (<?= count($sent_requests) ?>)
          </button>
        </div>

        <!-- 1. Received Requests Tab -->
        <div id="tab-received" class="tab-pane" style="<?= ($active_tab === 'received') ? 'display:block;' : 'display:none;' ?>">
          <?php if (empty($received_requests)): ?>
            <div class="card" style="text-align: center; padding: 56px;">
              <p style="color: var(--color-ink-muted); font-size: 1.05rem;">
                <?= $is_ar ? 'لا توجد طلبات تبادل واردة حالياً.' : 'No incoming swap requests at the moment.' ?>
              </p>
              <a href="<?= base_url('student/dashboard.php') ?>" class="btn btn-teal btn-sm" style="margin-top: 14px;">
                <?= $is_ar ? 'تصفح الطلاب للتواصل' : 'Browse Students to Connect' ?>
              </a>
            </div>
          <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 18px;">
              <?php foreach ($received_requests as $req): ?>
                <div class="card" style="margin-bottom: 0;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; gap: 16px; align-items: center;">
                      <img src="<?= get_avatar_url($req['sender_avatar']) ?>" alt="Avatar" style="width: 54px; height: 54px; border-radius: 50%; border: 2px solid var(--color-border);">
                      <div>
                        <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 2px;"><?= e($req['sender_name']) ?></h3>
                        <div style="font-size: 0.85rem; color: var(--color-ink-muted);">
                          <?= e($req['sender_major']) ?> &bull; <?= e($req['sender_univ']) ?>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-faint); font-family: var(--font-mono); margin-top: 2px;">
                          <?= time_ago($req['created_at']) ?>
                        </div>
                      </div>
                    </div>

                    <div>
                      <?php if ($req['status'] === 'pending'): ?>
                        <span class="badge badge-amber"><?= $is_ar ? 'في انتظار ردك' : 'Awaiting Your Response' ?></span>
                      <?php elseif ($req['status'] === 'accepted'): ?>
                        <span class="badge badge-teal"><?= __('status_accepted') ?></span>
                      <?php elseif ($req['status'] === 'rejected'): ?>
                        <span class="badge badge-danger"><?= __('status_rejected') ?></span>
                      <?php else: ?>
                        <span class="badge badge-neutral"><?= ucfirst($req['status']) ?></span>
                      <?php endif; ?>
                    </div>
                  </div>

                  <!-- Exchange Details Box -->
                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; background: var(--color-bg-subtle); padding: 16px 20px; border-radius: var(--radius-md); margin: 18px 0; border: 1px solid var(--color-border);">
                    <div>
                      <span style="font-size: 0.75rem; text-transform: uppercase; font-family: var(--font-mono); color: var(--color-teal); font-weight: 800; display: block; margin-bottom: 4px;">
                        <?= $is_ar ? 'سيقوم بتعليمك:' : 'They will teach you:' ?>
                      </span>
                      <strong style="color: var(--color-ink); font-size: 1rem;"><?= e($req['offered_skill_name']) ?></strong>
                    </div>
                    <div>
                      <span style="font-size: 0.75rem; text-transform: uppercase; font-family: var(--font-mono); color: var(--color-amber); font-weight: 800; display: block; margin-bottom: 4px;">
                        <?= $is_ar ? 'ستقوم بتعليمه:' : 'You will teach them:' ?>
                      </span>
                      <strong style="color: var(--color-ink); font-size: 1rem;"><?= e($req['wanted_skill_name']) ?></strong>
                    </div>
                  </div>

                  <?php if (!empty($req['message'])): ?>
                    <p style="font-size: 0.92rem; color: var(--color-ink-muted); font-style: italic; margin-bottom: 18px;">
                      "<?= e($req['message']) ?>"
                    </p>
                  <?php endif; ?>

                  <!-- Action Buttons -->
                  <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center; border-top: 1px solid var(--color-border-light); padding-top: 16px;">
                    <?php if ($req['status'] === 'pending'): ?>
                      <form action="<?= base_url('student/requests.php') ?>" method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="reject">
                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                        <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('<?= $is_ar ? 'رفض هذا الطلب؟' : 'Decline this swap request?' ?>');">
                          <?= $is_ar ? 'رفض الطلب' : 'Decline' ?>
                        </button>
                      </form>

                      <form action="<?= base_url('student/requests.php') ?>" method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="accept">
                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                        <button type="submit" class="btn btn-teal btn-sm">
                          <?= $is_ar ? 'قبول التبادل ✓' : 'Accept Swap &check;' ?>
                        </button>
                      </form>
                    <?php elseif ($req['status'] === 'accepted'): ?>
                      <button type="button" class="btn btn-primary btn-sm" onclick="openSessionModal(<?= $req['id'] ?>, '<?= e(addslashes($req['sender_name'])) ?>')">
                        📅 <?= __('btn_schedule_session') ?>
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- 2. Sent Requests Tab -->
        <div id="tab-sent" class="tab-pane" style="<?= ($active_tab === 'sent') ? 'display:block;' : 'display:none;' ?>">
          <?php if (empty($sent_requests)): ?>
            <div class="card" style="text-align: center; padding: 56px;">
              <p style="color: var(--color-ink-muted); font-size: 1.05rem;">
                <?= $is_ar ? 'لم ترسل أي عروض تبادل بعد.' : 'You have not sent any swap proposals yet.' ?>
              </p>
              <a href="<?= base_url('student/dashboard.php') ?>" class="btn btn-primary btn-sm" style="margin-top: 14px;">
                <?= $is_ar ? 'استكشاف الطلاب' : 'Discover Peers' ?>
              </a>
            </div>
          <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 18px;">
              <?php foreach ($sent_requests as $req): ?>
                <div class="card" style="margin-bottom: 0;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                    <div style="display: flex; gap: 16px; align-items: center;">
                      <img src="<?= get_avatar_url($req['receiver_avatar']) ?>" alt="Avatar" style="width: 54px; height: 54px; border-radius: 50%; border: 2px solid var(--color-border);">
                      <div>
                        <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 2px;">
                          <?= $is_ar ? 'مُرسل إلى ' . e($req['receiver_name']) : 'Sent to ' . e($req['receiver_name']) ?>
                        </h3>
                        <div style="font-size: 0.85rem; color: var(--color-ink-muted);">
                          <?= e($req['receiver_major']) ?> &bull; <?= e($req['receiver_univ']) ?>
                        </div>
                        <div style="font-size: 0.75rem; color: var(--color-ink-faint); font-family: var(--font-mono); margin-top: 2px;">
                          <?= time_ago($req['created_at']) ?>
                        </div>
                      </div>
                    </div>

                    <div>
                      <?php if ($req['status'] === 'pending'): ?>
                        <span class="badge badge-amber"><?= $is_ar ? 'قيد مراجعة الزميل' : 'Pending Peer Review' ?></span>
                      <?php elseif ($req['status'] === 'accepted'): ?>
                        <span class="badge badge-teal"><?= __('status_accepted') ?></span>
                      <?php elseif ($req['status'] === 'rejected'): ?>
                        <span class="badge badge-danger"><?= __('status_rejected') ?></span>
                      <?php else: ?>
                        <span class="badge badge-neutral"><?= ucfirst($req['status']) ?></span>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; background: var(--color-bg-subtle); padding: 16px 20px; border-radius: var(--radius-md); margin: 18px 0; border: 1px solid var(--color-border);">
                    <div>
                      <span style="font-size: 0.75rem; text-transform: uppercase; font-family: var(--font-mono); color: var(--color-teal); font-weight: 800; display: block; margin-bottom: 4px;">
                        <?= $is_ar ? 'عرضت تعليمه:' : 'You offered to teach:' ?>
                      </span>
                      <strong style="color: var(--color-ink); font-size: 1rem;"><?= e($req['offered_skill_name']) ?></strong>
                    </div>
                    <div>
                      <span style="font-size: 0.75rem; text-transform: uppercase; font-family: var(--font-mono); color: var(--color-amber); font-weight: 800; display: block; margin-bottom: 4px;">
                        <?= $is_ar ? 'طلبت تعلم:' : 'You requested to learn:' ?>
                      </span>
                      <strong style="color: var(--color-ink); font-size: 1rem;"><?= e($req['wanted_skill_name']) ?></strong>
                    </div>
                  </div>

                  <div style="display: flex; gap: 10px; justify-content: flex-end; align-items: center; border-top: 1px solid var(--color-border-light); padding-top: 16px;">
                    <?php if ($req['status'] === 'pending'): ?>
                      <form action="<?= base_url('student/requests.php') ?>" method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="cancel">
                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                        <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('<?= $is_ar ? 'إلغاء هذا الطلب؟' : 'Cancel this request?' ?>');">
                          <?= $is_ar ? 'إلغاء الطلب' : 'Cancel Request' ?>
                        </button>
                      </form>
                    <?php elseif ($req['status'] === 'accepted'): ?>
                      <button type="button" class="btn btn-primary btn-sm" onclick="openSessionModal(<?= $req['id'] ?>, '<?= e(addslashes($req['receiver_name'])) ?>')">
                        📅 <?= __('btn_schedule_session') ?>
                      </button>
                    <?php endif; ?>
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
