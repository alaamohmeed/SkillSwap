<?php
/**
 * SkillSwap — Admin Skills & Categories Management with Modern UI & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$admin = require_admin();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'دليل المهارات والتصنيفات' : 'Skills Catalog') . ' — ' . __('app_name');
$is_app = true;

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_skill') {
        $name     = sanitize($_POST['name'] ?? '');
        $category = sanitize($_POST['category'] ?? '');

        if (!empty($name) && !empty($category)) {
            $stmt = $pdo->prepare("INSERT INTO skills (name, category, created_by) VALUES (?, ?, ?)");
            $stmt->execute([$name, $category, $admin['id']]);
            log_admin_action($pdo, $admin['id'], "Added new skill: {$name} ({$category})");
            set_flash_message('success', $is_ar ? "تمت إضافة المهارة '{$name}' إلى الدليل." : "Skill '{$name}' added to catalog.");
        }
        header('Location: ' . base_url('admin/skills.php'));
        exit;
    }

    if ($action === 'delete_skill') {
        $skill_id = (int)($_POST['skill_id'] ?? 0);
        if ($skill_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
            $stmt->execute([$skill_id]);
            log_admin_action($pdo, $admin['id'], "Deleted skill #{$skill_id}");
            set_flash_message('info', $is_ar ? "تمت إزالة المهارة من الدليل." : "Skill removed from catalog.");
        }
        header('Location: ' . base_url('admin/skills.php'));
        exit;
    }
}

$category_filter = sanitize($_GET['category'] ?? 'all');
$skills = get_all_skills($pdo);
$categories = get_all_categories($pdo);

if ($category_filter !== 'all') {
    $skills = array_filter($skills, fn($s) => $s['category'] === $category_filter);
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
        <h1 class="page-title"><?= __('nav_skills_catalog') ?></h1>
      </div>
      <div class="topbar-right">
        <a href="?lang=<?= ($is_ar ? 'en' : 'ar') ?>" class="lang-switcher-btn">
          🌐 <?= ($is_ar ? 'English 🇬🇧' : 'العربية 🇸🇦') ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 28px; align-items: start;">
        
        <!-- Add Skill Card -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">+ <?= $is_ar ? 'إضافة مهارة جديدة' : 'Add New Catalog Skill' ?></h3>
          </div>

          <form action="<?= base_url('admin/skills.php') ?>" method="POST">
            <input type="hidden" name="action" value="add_skill">

            <div class="form-group">
              <label class="form-label"><?= $is_ar ? 'اسم المهارة' : 'Skill Name' ?></label>
              <input type="text" name="name" class="form-control" placeholder="<?= $is_ar ? 'مثال: Flutter Mobile Dev' : 'e.g. Flutter Mobile App Dev' ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label"><?= $is_ar ? 'التصنيف' : 'Category' ?></label>
              <input type="text" name="category" class="form-control" list="existingCategories" placeholder="<?= $is_ar ? 'اختر أو اكتب التصنيف' : 'Type or pick category' ?>" required>
              <datalist id="existingCategories">
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= e($cat) ?>"></option>
                <?php endforeach; ?>
              </datalist>
            </div>

            <button type="submit" class="btn btn-teal" style="width: 100%; padding: 12px;">
              <?= $is_ar ? 'إنشاء المهارة &larr;' : 'Create Skill &rarr;' ?>
            </button>
          </form>
        </div>

        <!-- Skills List & Filter -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><?= $is_ar ? 'كافة المهارات المدرجة' : 'All Listed Skills' ?> (<?= count($skills) ?>)</h3>
            
            <form action="<?= base_url('admin/skills.php') ?>" method="GET" style="display: flex; gap: 8px;">
              <select name="category" class="form-control form-select" style="font-size: 0.85rem; padding: 6px 30px 6px 12px;" onchange="this.form.submit()">
                <option value="all"><?= __('all_categories') ?></option>
                <?php foreach ($categories as $c): ?>
                  <option value="<?= e($c) ?>" <?= ($category_filter === $c) ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
              </select>
            </form>
          </div>

          <div class="table-responsive">
            <table class="custom-table">
              <thead>
                <tr>
                  <th><?= $is_ar ? 'اسم المهارة' : 'Skill Name' ?></th>
                  <th><?= $is_ar ? 'التصنيف' : 'Category' ?></th>
                  <th><?= $is_ar ? 'طلاب يُدرّسونها' : 'Students Teaching' ?></th>
                  <th><?= $is_ar ? 'طلاب يطلبونها' : 'Students Learning' ?></th>
                  <th><?= $is_ar ? 'الإجراء' : 'Actions' ?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($skills as $s): ?>
                  <tr>
                    <td>
                      <strong style="color: var(--color-ink);"><?= e($s['name']) ?></strong>
                    </td>
                    <td>
                      <span class="badge badge-indigo"><?= e($s['category']) ?></span>
                    </td>
                    <td>
                      <span style="color: var(--color-teal); font-weight: 800; font-family: var(--font-mono);"><?= $s['offered_count'] ?></span>
                    </td>
                    <td>
                      <span style="color: var(--color-amber); font-weight: 800; font-family: var(--font-mono);"><?= $s['wanted_count'] ?></span>
                    </td>
                    <td>
                      <form action="<?= base_url('admin/skills.php') ?>" method="POST" style="display: inline;" onsubmit="return confirm('<?= $is_ar ? 'حذف مهارة ' . e(addslashes($s['name'])) . '؟' : 'Delete skill ' . e(addslashes($s['name'])) . '?' ?>');">
                        <input type="hidden" name="action" value="delete_skill">
                        <input type="hidden" name="skill_id" value="<?= $s['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">&times;</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
