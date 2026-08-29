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
  
  <!-- Google Fonts: Sora, Plus Jakarta Sans, Cairo (Arabic), JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<?= render_flash_messages() ?>

<?php if (!$is_app): ?>
<!-- Public Top Navigation -->
<nav style="background: var(--color-surface-glass); backdrop-filter: blur(12px); border-bottom: 1px solid var(--color-border); padding: 14px 28px; position: sticky; top: 0; z-index: 100;">
  <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between;">
    <a href="<?= base_url() ?>" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
      <img src="<?= base_url('assets/images/logo.svg') ?>" alt="SkillSwap Logo" style="height: 38px;">
    </a>
    
    <div style="display: flex; align-items: center; gap: 14px;">
      <!-- Language Switcher -->
      <a href="?lang=<?= $switch_lang_target ?>" class="lang-switcher-btn" title="Change Language">
        🌐 <?= $switch_lang_label ?>
      </a>

      <?php if (is_logged_in()): ?>
        <a href="<?= is_admin() ? base_url('admin/dashboard.php') : base_url('student/dashboard.php') ?>" class="btn btn-primary btn-sm">
          <?= __('btn_dashboard') ?> &rarr;
        </a>
      <?php else: ?>
        <a href="<?= base_url('auth/login.php') ?>" class="btn btn-secondary btn-sm">
          <?= __('btn_sign_in') ?>
        </a>
        <a href="<?= base_url('auth/register.php') ?>" class="btn btn-teal btn-sm">
          <?= __('btn_join_free') ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<?php endif; ?>
