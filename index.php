<?php
/**
 * SkillSwap — Public Landing Page (Modern SaaS & Bento Design with i18n)
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = __('app_name') . ' — ' . __('app_tagline');
$is_app = false;
$is_ar = (get_current_lang() === 'ar');

$stats = get_platform_stats($pdo);
$categories = get_all_categories($pdo);
$recent_skills = $pdo->query("SELECT s.*, (SELECT COUNT(*) FROM user_skills_offered WHERE skill_id = s.id) as count FROM skills s ORDER BY count DESC LIMIT 8")->fetchAll();
$testimonials = $pdo->query("SELECT r.*, u.full_name, u.major, u.university, u.profile_image 
                             FROM ratings r 
                             JOIN users u ON r.rated_by_id = u.id 
                             ORDER BY r.created_at DESC LIMIT 3")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<div class="landing-hero">
  <div class="hero-tag">
    <span>⚡</span> <?= __('hero_badge') ?>
  </div>
  
  <h1 class="hero-title">
    <?= __('hero_title_1') ?><br>
    <span class="highlight-teal"><?= __('hero_title_teal') ?></span> <span class="highlight-amber"><?= __('hero_title_amber') ?></span>
  </h1>
  
  <p class="hero-subtitle">
    <?= __('hero_subtitle') ?>
  </p>
  
  <div class="hero-cta-group">
    <a href="<?= base_url('auth/register.php') ?>" class="btn btn-teal btn-lg">
      <?= __('hero_cta_primary') ?> &rarr;
    </a>
    <a href="<?= base_url('auth/login.php') ?>" class="btn btn-secondary btn-lg">
      <?= __('hero_cta_demo') ?>
    </a>
  </div>

  <!-- Interactive Live Match Card Preview (Bento Showcase) -->
  <div style="max-width: 620px; margin: 0 auto 60px; text-align: <?= $is_ar ? 'right' : 'left' ?>;">
    <div class="match-card" style="box-shadow: var(--shadow-xl); border: 1px solid var(--color-indigo-border); background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);">
      <div class="mutual-match-tag">★ <?= __('two_way_match') ?></div>
      <div class="match-header">
        <img src="<?= base_url('assets/images/elena.svg') ?>" alt="Elena" class="match-avatar">
        <div class="match-user-meta">
          <div class="match-user-name">Elena Rostova</div>
          <div class="match-user-major"><?= $is_ar ? 'الفنون الرقمية وتصميم الواجهات' : 'Digital Arts & UI/UX Design' ?></div>
          <div class="match-user-univ"><?= $is_ar ? 'بوليتكنك الدولة' : 'State Polytechnic University' ?></div>
        </div>
        <div class="compatibility-badge">
          <span class="compatibility-score">94%</span>
          <span class="compatibility-label"><?= __('match_score') ?></span>
        </div>
      </div>

      <!-- Swap Meter -->
      <div class="swap-meter-wrapper">
        <div class="swap-meter-header">
          <span style="color: var(--color-teal);"><?= __('give') ?> (2)</span>
          <span style="color: var(--color-indigo); font-size: 0.72rem;"><?= __('swap_meter') ?></span>
          <span style="color: var(--color-amber);"><?= __('get') ?> (1)</span>
        </div>
        <div class="swap-meter-bar">
          <div class="swap-bar-give" style="width: 65%;"></div>
          <div class="swap-bar-get" style="width: 35%;"></div>
        </div>
      </div>

      <div class="match-skills-block">
        <div class="skill-list-heading teaching">
          <span>🎯</span> <?= __('can_teach_you') ?>
        </div>
        <div class="skills-pills">
          <span class="skill-pill pill-teal">UI/UX Design in Figma</span>
          <span class="skill-pill pill-teal">Graphic Design</span>
        </div>

        <div class="skill-list-heading learning">
          <span>💡</span> <?= __('wants_to_learn') ?>
        </div>
        <div class="skills-pills">
          <span class="skill-pill pill-amber">JavaScript &amp; React</span>
          <span class="skill-pill pill-amber">Python Programming</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Live Platform Stats -->
  <div class="stats-bar">
    <div class="stat-item">
      <div class="stat-number"><?= e($stats['total_students']) ?>+</div>
      <div class="stat-label"><?= __('stat_active_students') ?></div>
    </div>
    <div class="stat-item">
      <div class="stat-number"><?= e($stats['total_skills']) ?></div>
      <div class="stat-label"><?= __('stat_skills_catalog') ?></div>
    </div>
    <div class="stat-item">
      <div class="stat-number"><?= e($stats['total_swaps']) ?></div>
      <div class="stat-label"><?= __('stat_swaps_matched') ?></div>
    </div>
    <div class="stat-item">
      <div class="stat-number"><?= e($stats['avg_satisfaction']) ?> ★</div>
      <div class="stat-label"><?= __('stat_avg_satisfaction') ?></div>
    </div>
  </div>
</div>

<!-- How it works -->
<section class="features-section">
  <div class="section-header">
    <h2 class="section-title"><?= __('how_it_works_title') ?></h2>
    <p class="section-subtitle"><?= __('how_it_works_subtitle') ?></p>
  </div>

  <div class="steps-grid">
    <div class="step-card">
      <div class="step-number">1</div>
      <h3 style="margin-bottom: 12px; font-size: 1.25rem;"><?= __('step_1_title') ?></h3>
      <p style="color: var(--color-ink-muted); font-size: 0.95rem;">
        <?= __('step_1_desc') ?>
      </p>
    </div>

    <div class="step-card">
      <div class="step-number" style="background: linear-gradient(135deg, var(--color-teal-light) 0%, #CCFBF1 100%); color: var(--color-teal);">2</div>
      <h3 style="margin-bottom: 12px; font-size: 1.25rem;"><?= __('step_2_title') ?></h3>
      <p style="color: var(--color-ink-muted); font-size: 0.95rem;">
        <?= __('step_2_desc') ?>
      </p>
    </div>

    <div class="step-card">
      <div class="step-number" style="background: linear-gradient(135deg, var(--color-amber-light) 0%, #FEF3C7 100%); color: var(--color-amber);">3</div>
      <h3 style="margin-bottom: 12px; font-size: 1.25rem;"><?= __('step_3_title') ?></h3>
      <p style="color: var(--color-ink-muted); font-size: 0.95rem;">
        <?= __('step_3_desc') ?>
      </p>
    </div>
  </div>
</section>

<!-- Featured Skills Catalog Explorer -->
<section class="features-section" style="background-color: var(--color-surface); padding: 54px 36px; border-radius: var(--radius-xl); border: 1px solid var(--color-border); box-shadow: var(--shadow-sm);">
  <div class="section-header">
    <h2 class="section-title"><?= $is_ar ? 'المهارات الأكثر طلباً في الحرم الجامعي' : 'Popular Skills on Campus' ?></h2>
    <p class="section-subtitle"><?= $is_ar ? 'استكشف التخصصات والمهارات التي يتبادلها الطلاب حالياً.' : 'Explore the top disciplines students are sharing and mastering right now.' ?></p>
  </div>

  <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-bottom: 30px;">
    <?php foreach ($categories as $cat): ?>
      <span class="badge badge-indigo" style="font-size: 0.88rem; padding: 8px 16px;">
        <?= e($cat) ?>
      </span>
    <?php endforeach; ?>
  </div>

  <div class="skills-pills" style="justify-content: center; gap: 12px;">
    <?php foreach ($recent_skills as $s): ?>
      <span class="skill-pill pill-neutral" style="padding: 10px 16px; font-size: 0.92rem; box-shadow: var(--shadow-xs);">
        <strong style="color: var(--color-indigo);"><?= e($s['name']) ?></strong>
        <span style="color: var(--color-ink-faint); font-family: var(--font-mono); font-size: 0.75rem;">(<?= $s['count'] ?> mentors)</span>
      </span>
    <?php endforeach; ?>
  </div>
</section>

<!-- Student Testimonials -->
<section class="features-section" style="margin-top: 60px;">
  <div class="section-header">
    <h2 class="section-title"><?= $is_ar ? 'آراء وتجارب الطلاب' : 'Loved by Campus Learners' ?></h2>
    <p class="section-subtitle"><?= $is_ar ? 'تجارب حقيقية لتبادل المهارات بين طلاب الجامعات.' : 'Real feedback from peer skill exchanges across campus departments.' ?></p>
  </div>

  <div class="steps-grid">
    <?php foreach ($testimonials as $t): ?>
      <div class="step-card" style="text-align: <?= $is_ar ? 'right' : 'left' ?>;">
        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 16px;">
          <img src="<?= get_avatar_url($t['profile_image']) ?>" alt="Avatar" style="width: 48px; height: 48px; border-radius: 50%; border: 2px solid var(--color-border);">
          <div>
            <div style="font-weight: 800; font-size: 1rem; color: var(--color-ink);"><?= e($t['full_name']) ?></div>
            <div style="font-size: 0.82rem; color: var(--color-ink-muted);"><?= e($t['major']) ?></div>
          </div>
        </div>
        <div style="color: #F59E0B; margin-bottom: 12px; font-size: 1.1rem;">
          <?php for($i=0; $i<$t['rating']; $i++): ?>★<?php endfor; ?>
        </div>
        <p style="font-size: 0.92rem; color: var(--color-ink-muted); font-style: italic; line-height: 1.6;">
          "<?= e($t['comment']) ?>"
        </p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Footer Banner -->
<footer style="background-color: var(--color-ink); color: #FFFFFF; padding: 60px 24px; text-align: center; margin-top: auto;">
  <div style="max-width: 800px; margin: 0 auto;">
    <h3 style="color: #FFFFFF; font-size: 2rem; margin-bottom: 14px;"><?= $is_ar ? 'جاهز لبدء تبادل مهاراتك اليوم؟' : 'Ready to start exchanging skills?' ?></h3>
    <p style="color: var(--color-ink-faint); margin-bottom: 28px; font-size: 1.05rem;">
      <?= $is_ar ? 'انضم إلى زملائك في الحرم الجامعي وشارك المعرفة مجاناً.' : 'Join your university peers on SkillSwap today.' ?>
    </p>
    <a href="<?= base_url('auth/register.php') ?>" class="btn btn-teal btn-lg">
      <?= __('hero_cta_primary') ?>
    </a>
    <p style="margin-top: 40px; font-size: 0.82rem; color: var(--color-ink-faint); font-family: var(--font-mono);">
      SkillSwap &bull; University Peer Skill Exchange Platform &bull; Built with PHP &amp; MySQL
    </p>
  </div>
</footer>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
