<?php
/**
 * SkillSwap — Student Dashboard (Match Discovery Hub with Modern Bento Design & i18n)
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$user = require_student();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'استكشاف الشركاء' : 'Match Discovery') . ' — ' . __('app_name');
$is_app = true;

$category_filter = sanitize($_GET['category'] ?? 'all');
$search_query    = sanitize($_GET['q'] ?? '');
$min_match       = (int)($_GET['min_match'] ?? 0);

$my_offered = get_user_offered_skills($pdo, $user['id']);
$my_wanted  = get_user_wanted_skills($pdo, $user['id']);
$categories = get_all_categories($pdo);

$matches = getMatchesForUser($pdo, $user['id'], $category_filter, $search_query, $min_match);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="app-container">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

  <main class="app-main">
    <!-- Topbar -->
    <header class="app-topbar">
      <div class="topbar-left">
        <button class="mobile-menu-toggle" id="mobileSidebarToggle" aria-label="Toggle menu">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <h1 class="page-title"><?= __('nav_find_matches') ?></h1>
      </div>
      <div class="topbar-right">
        <!-- Language Switcher in App Topbar -->
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>

        <a href="<?= base_url('student/profile.php') ?>" class="btn btn-secondary btn-sm">
          + <?= $is_ar ? 'إدارة مهاراتي' : 'Manage My Skills' ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <!-- Profile Status Warning if incomplete -->
      <?php if (empty($my_offered) || empty($my_wanted)): ?>
        <div class="card" style="background: linear-gradient(135deg, #FFFFFF 0%, var(--color-teal-light) 100%); border-color: var(--color-teal-border); box-shadow: var(--shadow-md);">
          <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
              <h3 style="color: var(--color-teal); margin-bottom: 4px;">
                <?= $is_ar ? 'أكمل ملف مهاراتك للحصول على نتائج مطابقة أدق!' : 'Complete your skill profile to unlock better matches!' ?>
              </h3>
              <p style="font-size: 0.92rem; color: var(--color-ink-muted);">
                <?= $is_ar ? "لديك حالياً <strong>" . count($my_offered) . " مهارات معروضة</strong> و <strong>" . count($my_wanted) . " مهارات مطلوبة</strong>." : "You currently have <strong>" . count($my_offered) . " skills offered</strong> and <strong>" . count($my_wanted) . " skills wanted</strong>." ?>
              </p>
            </div>
            <a href="<?= base_url('student/profile.php') ?>" class="btn btn-teal">
              <?= $is_ar ? 'إضافة المهارات الآن &larr;' : 'Add Skills Now &rarr;' ?>
            </a>
          </div>
        </div>
      <?php endif; ?>

      <!-- Filter & Search Controls -->
      <div class="card" style="padding: 20px 24px; margin-bottom: 28px;">
        <form action="<?= base_url('student/dashboard.php') ?>" method="GET" style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center;">
          <div style="flex: 2; min-width: 240px;">
            <input type="text" name="q" class="form-control" placeholder="<?= __('search_placeholder') ?>" value="<?= e($search_query) ?>">
          </div>

          <div style="flex: 1; min-width: 190px;">
            <select name="category" class="form-control form-select">
              <option value="all"><?= __('all_categories') ?></option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat) ?>" <?= ($category_filter === $cat) ? 'selected' : '' ?>>
                  <?= e($cat) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><?= __('btn_filter') ?></button>
            <?php if (!empty($search_query) || $category_filter !== 'all'): ?>
              <a href="<?= base_url('student/dashboard.php') ?>" class="btn btn-secondary"><?= __('btn_reset') ?></a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Results Heading -->
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--color-ink);">
          <?= __('find_partners_heading') ?> 
          <span style="color: var(--color-ink-muted); font-size: 0.9rem; font-family: var(--font-mono); font-weight: 600;">
            (<?= count($matches) ?> <?= $is_ar ? 'شريك متاح' : 'partners found' ?>)
          </span>
        </h2>
      </div>

      <!-- Matches Grid -->
      <?php if (empty($matches)): ?>
        <div class="card" style="text-align: center; padding: 70px 20px;">
          <div style="font-size: 3.5rem; margin-bottom: 14px;">🔍</div>
          <h3 style="font-size: 1.35rem; margin-bottom: 8px;">
            <?= $is_ar ? 'لم يتم العثور على شركاء متوافقين حالياً' : 'No matching students found' ?>
          </h3>
          <p style="color: var(--color-ink-muted); max-width: 500px; margin: 0 auto 24px;">
            <?= $is_ar ? 'جرب تغيير خيارات البحث أو أضف المزيد من المهارات التي ترغب بتعلمها في ملفك الشخصي.' : 'Try adjusting your search criteria or add more skills you want to learn in your profile.' ?>
          </p>
          <a href="<?= base_url('student/profile.php') ?>" class="btn btn-teal">
            <?= $is_ar ? 'تحديث مهاراتي' : 'Update My Skills' ?>
          </a>
        </div>
      <?php else: ?>
        <div class="matches-grid">
          <?php foreach ($matches as $match): 
            $c_user = $match['user'];
            $they_teach_json = htmlspecialchars(json_encode(get_user_offered_skills($pdo, $c_user['id'])), ENT_QUOTES, 'UTF-8');
            $my_offered_json = htmlspecialchars(json_encode($my_offered), ENT_QUOTES, 'UTF-8');
          ?>
            <div class="match-card">
              <?php if ($match['is_mutual']): ?>
                <div class="mutual-match-tag">★ <?= __('two_way_match') ?></div>
              <?php endif; ?>

              <div class="match-header">
                <img src="<?= get_avatar_url($c_user['profile_image']) ?>" alt="<?= e($c_user['full_name']) ?>" class="match-avatar">
                <div class="match-user-meta">
                  <div class="match-user-name"><?= e($c_user['full_name']) ?></div>
                  <div class="match-user-major"><?= e($c_user['major']) ?></div>
                  <div class="match-user-univ"><?= e($c_user['university']) ?></div>
                </div>

                <div class="compatibility-badge">
                  <span class="compatibility-score"><?= $match['compatibility'] ?>%</span>
                  <span class="compatibility-label"><?= __('match_score') ?></span>
                </div>
              </div>

              <!-- Signature Swap Meter -->
              <div class="swap-meter-wrapper">
                <div class="swap-meter-header">
                  <span style="color: var(--color-teal);"><?= __('give') ?> (<?= count($match['i_teach_them']) ?>)</span>
                  <span style="color: var(--color-indigo); font-size: 0.72rem;"><?= __('swap_meter') ?></span>
                  <span style="color: var(--color-amber);"><?= __('get') ?> (<?= count($match['they_teach_me']) ?>)</span>
                </div>
                <div class="swap-meter-bar">
                  <div class="swap-bar-give" style="width: <?= $match['give_weight'] ?>%;"></div>
                  <div class="swap-bar-get" style="width: <?= $match['get_weight'] ?>%;"></div>
                </div>
              </div>

              <!-- Skills Offered (What they can teach you) -->
              <div class="match-skills-block">
                <div class="skill-list-heading teaching">
                  <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                  <?= __('can_teach_you') ?>
                </div>
                <div class="skills-pills">
                  <?php if (empty($match['they_teach_me'])): ?>
                    <span style="font-size: 0.8rem; color: var(--color-ink-faint); font-style: italic;">
                      <?= $is_ar ? 'تصفح كافة مهاراته بالأسفل' : 'Browse full catalog below' ?>
                    </span>
                  <?php else: ?>
                    <?php foreach ($match['they_teach_me'] as $s): ?>
                      <span class="skill-pill pill-teal">
                        <?= e($s['name']) ?>
                        <small style="opacity: 0.8; font-family: var(--font-mono);">(<?= e($s['level']) ?>)</small>
                      </span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>

                <!-- Skills Wanted (What you can teach them) -->
                <div class="skill-list-heading learning">
                  <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                  <?= __('wants_to_learn') ?>
                </div>
                <div class="skills-pills">
                  <?php if (empty($match['i_teach_them'])): ?>
                    <span style="font-size: 0.8rem; color: var(--color-ink-faint); font-style: italic;">
                      <?= $is_ar ? 'متاح لأي اقتراح تبادل مناسب' : 'Open to any peer offer' ?>
                    </span>
                  <?php else: ?>
                    <?php foreach ($match['i_teach_them'] as $s): ?>
                      <span class="skill-pill pill-amber">
                        <?= e($s['name']) ?>
                      </span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Match Card Footer -->
              <div class="match-actions">
                <div style="display: flex; align-items: center; gap: 4px;">
                  <span style="color: #F59E0B; font-weight: 800; font-size: 0.95rem;">★ <?= $match['rating'] ?></span>
                  <span style="color: var(--color-ink-faint); font-size: 0.78rem;">(<?= $match['rating_count'] ?> <?= __('reviews_count') ?>)</span>
                </div>

                <button type="button" class="btn btn-primary btn-sm" 
                        onclick="openSwapModal(<?= $c_user['id'] ?>, '<?= e(addslashes($c_user['full_name'])) ?>', <?= $my_offered_json ?>, <?= $they_teach_json ?>)">
                  <?= __('btn_propose_swap') ?> <?= $is_ar ? '&larr;' : '&rarr;' ?>
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
