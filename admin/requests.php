<?php
/**
 * SkillSwap — Admin Swap Requests Audit with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$admin = require_admin();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'سجل عمليات التبادل' : 'Swap Requests Audit') . ' — ' . __('app_name');
$is_app = true;

$status_filter = sanitize($_GET['status'] ?? 'all');

$query = "SELECT sr.*, 
                 u_sender.full_name as sender_name, u_sender.email as sender_email,
                 u_recv.full_name as receiver_name, u_recv.email as receiver_email,
                 s_off.name as offered_skill,
                 s_wan.name as wanted_skill,
                 (SELECT COUNT(*) FROM sessions WHERE swap_id = sr.id) as sessions_count
          FROM swap_requests sr
          JOIN users u_sender ON sr.sender_id = u_sender.id
          JOIN users u_recv ON sr.receiver_id = u_recv.id
          JOIN skills s_off ON sr.offered_skill_id = s_off.id
          JOIN skills s_wan ON sr.wanted_skill_id = s_wan.id
          WHERE 1=1";
$params = [];

if ($status_filter !== 'all') {
    $query .= " AND sr.status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY sr.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll();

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
        <h1 class="page-title"><?= __('nav_swap_audit') ?></h1>
      </div>
      <div class="topbar-right">
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"><?= $is_ar ? 'سجل طلبات التبادل في المنصة' : 'All Platform Swaps' ?> (<?= count($requests) ?>)</h3>

          <form action="<?= base_url('admin/requests.php') ?>" method="GET">
            <select name="status" class="form-control form-select" style="font-size: 0.85rem; padding: 6px 30px 6px 12px;" onchange="this.form.submit()">
              <option value="all"><?= $is_ar ? 'جميع الحالات' : 'All Statuses' ?></option>
              <option value="pending" <?= ($status_filter === 'pending') ? 'selected' : '' ?>><?= __('status_pending') ?></option>
              <option value="accepted" <?= ($status_filter === 'accepted') ? 'selected' : '' ?>><?= __('status_accepted') ?></option>
              <option value="rejected" <?= ($status_filter === 'rejected') ? 'selected' : '' ?>><?= __('status_rejected') ?></option>
              <option value="cancelled" <?= ($status_filter === 'cancelled') ? 'selected' : '' ?>><?= __('status_cancelled') ?></option>
            </select>
          </form>
        </div>

        <div class="table-responsive">
          <table class="custom-table">
            <thead>
              <tr>
                <th>ID</th>
                <th><?= $is_ar ? 'مقدم الطلب' : 'Sender' ?></th>
                <th><?= $is_ar ? 'المستلم' : 'Receiver' ?></th>
                <th><?= $is_ar ? 'التبادل (معروض &harr; مطلوب)' : 'Trade (Offered &harr; Wanted)' ?></th>
                <th><?= $is_ar ? 'الحالة' : 'Status' ?></th>
                <th><?= $is_ar ? 'الجلسات' : 'Sessions' ?></th>
                <th><?= $is_ar ? 'التاريخ' : 'Date' ?></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($requests as $r): ?>
                <tr>
                  <td style="font-family: var(--font-mono); font-size: 0.85rem; color: var(--color-ink-muted);">#<?= $r['id'] ?></td>
                  <td>
                    <div style="font-weight: 800;"><?= e($r['sender_name']) ?></div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-faint);"><?= e($r['sender_email']) ?></div>
                  </td>
                  <td>
                    <div style="font-weight: 800;"><?= e($r['receiver_name']) ?></div>
                    <div style="font-size: 0.75rem; color: var(--color-ink-faint);"><?= e($r['receiver_email']) ?></div>
                  </td>
                  <td>
                    <div style="font-size: 0.85rem; color: var(--color-teal); font-weight: 700;"><?= $is_ar ? 'تدريس: ' : 'Teaches: ' ?><?= e($r['offered_skill']) ?></div>
                    <div style="font-size: 0.85rem; color: var(--color-amber); font-weight: 700;"><?= $is_ar ? 'تعلم: ' : 'Learns: ' ?><?= e($r['wanted_skill']) ?></div>
                  </td>
                  <td>
                    <span class="badge badge-<?= ($r['status'] === 'accepted') ? 'teal' : (($r['status'] === 'pending') ? 'amber' : 'neutral') ?>">
                      <?= ucfirst($r['status']) ?>
                    </span>
                  </td>
                  <td>
                    <span style="font-family: var(--font-mono); font-weight: 800;"><?= $r['sessions_count'] ?></span>
                  </td>
                  <td style="font-family: var(--font-mono); font-size: 0.8rem; color: var(--color-ink-faint);">
                    <?= time_ago($r['created_at']) ?>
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
