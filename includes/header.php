<?php
/**
 * SkillSwap — Global Header Template with Bilingual & RTL Support
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? __('app_name') . ' — ' . __('app_tagline');
$is_app = $is_app ?? false;
$current_user = is_logged_in() ? get_logged_in_user($pdo) : null;
$current_lang = get_current_lang();
$is_rtl_mode = is_rtl();
$switch_lang_target = ($current_lang === 'en') ? 'ar' : 'en';
$switch_lang_label  = ($current_lang === 'en') ? 'العربية 🇸🇦' : 'English 🇬🇧';
?>
<!DOCTYPE html>
<html lang="<?= e($current_lang) ?>" dir="<?= $is_rtl_mode ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  
  <!-- Google Fonts: Tajawal, IBM Plex Sans Arabic, Cairo, Sora, Plus Jakarta Sans, JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700;800&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<?= render_flash_messages() ?>

<?php if (!$is_app): ?>
<!-- Public Top Navigation -->
<nav class="public-navbar">
  <div class="public-nav-container">
    <a href="<?= base_url() ?>" class="public-nav-logo">
      <img src="<?= base_url('assets/images/logo.svg') ?>" alt="SkillSwap Logo">
    </a>
    
    <div class="public-nav-actions">
      <!-- Language Dropdown Switcher (Picture 2 Model) -->
      <div class="lang-picker-wrapper" id="publicLangPicker">
        <button type="button" class="lang-picker-btn" id="publicLangBtn" aria-haspopup="true" aria-expanded="false">
          <span class="lang-code-current"><?= strtoupper(get_current_lang()) ?></span>
          <svg class="lang-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>
        <div class="lang-picker-menu" id="publicLangMenu">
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

      <?php if (is_logged_in()): ?>
        <a href="<?= is_admin() ? base_url('admin/dashboard.php') : base_url('student/dashboard.php') ?>" class="btn btn-primary btn-sm nav-btn">
          <span><?= __('btn_dashboard') ?></span> &rarr;
        </a>
      <?php else: ?>
        <a href="<?= base_url('auth/login.php') ?>" class="btn btn-secondary btn-sm nav-btn nav-btn-signin">
          <?= __('btn_sign_in') ?>
        </a>
        <a href="<?= base_url('auth/register.php') ?>" class="btn btn-teal btn-sm nav-btn nav-btn-register">
          <?= __('btn_join_free') ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<?php endif; ?>
