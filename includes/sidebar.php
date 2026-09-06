<?php
/**
 * SkillSwap — App Sidebar Navigation with Bilingual & RTL Support
 */
require_once __DIR__ . '/functions.php';

$current_script = basename($_SERVER['SCRIPT_NAME']);
$current_dir = basename(dirname($_SERVER['SCRIPT_NAME']));

$pending_req_count = 0;
$upcoming_session_count = 0;

if (is_student() && isset($pdo)) {
    $uid = current_user_id();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM swap_requests WHERE receiver_id = ? AND status = 'pending'");
    $stmt->execute([$uid]);
    $pending_req_count = (int)$stmt->fetchColumn();

    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM sessions s 
                            JOIN swap_requests sr ON s.swap_id = sr.id 
                            WHERE (sr.sender_id = ? OR sr.receiver_id = ?) AND s.status = 'upcoming'");
    $stmt2->execute([$uid, $uid]);
    $upcoming_session_count = (int)$stmt2->fetchColumn();
}

$switch_lang_target = (get_current_lang() === 'en') ? 'ar' : 'en';
$switch_lang_label  = (get_current_lang() === 'en') ? 'العربية 🇸🇦' : 'English 🇬🇧';
?>

<aside class="app-sidebar" id="appSidebar">
  <div class="sidebar-header">
    <a href="<?= base_url() ?>" class="sidebar-logo">
      <img src="<?= base_url('assets/images/logo.svg') ?>" alt="SkillSwap">
    </a>
    <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Close sidebar">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
  </div>

  <nav class="sidebar-nav">
    <?php if (is_student()): ?>
      <span class="nav-category-label"><?= (get_current_lang() === 'ar') ? 'تبادل المهارات' : 'Skill Exchange' ?></span>
      
      <a href="<?= base_url('student/dashboard.php') ?>" class="nav-link <?= ($current_script === 'dashboard.php' && $current_dir === 'student') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        <span><?= __('nav_find_matches') ?></span>
      </a>

      <a href="<?= base_url('student/profile.php') ?>" class="nav-link <?= ($current_script === 'profile.php') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        <span><?= __('nav_my_skills') ?></span>
      </a>

      <a href="<?= base_url('student/requests.php') ?>" class="nav-link <?= ($current_script === 'requests.php' && $current_dir === 'student') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
        <span><?= __('nav_swap_requests') ?></span>
        <?php if ($pending_req_count > 0): ?>
          <span class="nav-badge"><?= $pending_req_count ?></span>
        <?php endif; ?>
      </a>

      <a href="<?= base_url('student/sessions.php') ?>" class="nav-link <?= ($current_script === 'sessions.php') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        <span><?= __('nav_sessions') ?></span>
        <?php if ($upcoming_session_count > 0): ?>
          <span class="nav-badge" style="background: var(--color-teal);"><?= $upcoming_session_count ?></span>
        <?php endif; ?>
      </a>

      <a href="<?= base_url('student/ratings.php') ?>" class="nav-link <?= ($current_script === 'ratings.php') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
        <span><?= __('nav_reviews') ?></span>
      </a>

    <?php elseif (is_admin()): ?>
      <span class="nav-category-label"><?= (get_current_lang() === 'ar') ? 'الإدارة' : 'Administration' ?></span>

      <a href="<?= base_url('admin/dashboard.php') ?>" class="nav-link <?= ($current_script === 'dashboard.php' && $current_dir === 'admin') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        <span><?= __('nav_admin_overview') ?></span>
      </a>

      <a href="<?= base_url('admin/users.php') ?>" class="nav-link <?= ($current_script === 'users.php') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        <span><?= __('nav_user_directory') ?></span>
      </a>

      <a href="<?= base_url('admin/skills.php') ?>" class="nav-link <?= ($current_script === 'skills.php') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
        <span><?= __('nav_skills_catalog') ?></span>
      </a>

      <a href="<?= base_url('admin/requests.php') ?>" class="nav-link <?= ($current_script === 'requests.php' && $current_dir === 'admin') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span><?= __('nav_swap_audit') ?></span>
      </a>

      <a href="<?= base_url('admin/reports.php') ?>" class="nav-link <?= ($current_script === 'reports.php') ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        <span><?= __('nav_reports_reviews') ?></span>
      </a>
    <?php endif; ?>

    <span class="nav-category-label"><?= (get_current_lang() === 'ar') ? 'خيارات' : 'Preferences' ?></span>
    
    <!-- Language Selector Dropdown inside Sidebar -->
    <div class="sidebar-lang-container">
      <div class="sidebar-lang-label">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
        <span><?= (get_current_lang() === 'ar') ? 'اللغة' : 'Language' ?></span>
      </div>

      <div class="lang-picker-wrapper sidebar-picker" id="sidebarLangPicker">
        <button type="button" class="lang-picker-btn sidebar-lang-btn" id="sidebarLangBtn" aria-haspopup="true" aria-expanded="false">
          <span class="lang-code-current"><?= strtoupper(get_current_lang()) ?></span>
          <svg class="lang-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>

        <div class="lang-picker-menu sidebar-lang-menu" id="sidebarLangMenu">
          <a href="<?= get_lang_switch_url('ar') ?>" class="lang-picker-option <?= get_current_lang() === 'ar' ? 'active' : '' ?>">
            <span class="lang-name">العربية</span>
            <span class="lang-tag">AR</span>
          </a>
          <a href="<?= get_lang_switch_url('en') ?>" class="lang-picker-option <?= get_current_lang() === 'en' ? 'active' : '' ?>">
            <span class="lang-name">English</span>
            <span class="lang-tag">EN</span>
          </a>
        </div>
      </div>
    </div>

    <a href="<?= base_url() ?>" class="nav-link">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
      <span><?= __('nav_public_home') ?></span>
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="user-snippet">
      <img src="<?= get_avatar_url($_SESSION['user_avatar'] ?? '') ?>" alt="Avatar" class="user-avatar">
      <div class="user-info">
        <div class="user-name"><?= e($_SESSION['user_name'] ?? 'User') ?></div>
        <div class="user-role-badge"><?= e($_SESSION['user_role'] ?? 'Student') ?></div>
      </div>
      <a href="<?= base_url('auth/logout.php') ?>" title="<?= __('btn_logout') ?>" style="color: var(--color-ink-muted);">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
      </a>
    </div>
  </div>
</aside>
<!-- Slidebar Backdrop Overlay for iPad & Phone -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
