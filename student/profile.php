<?php
/**
 * SkillSwap — Student Profile & Skills Manager with Avatar Upload & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$user = require_student();
$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'مهاراتي والملف الشخصي' : 'Profile & Skills') . ' — ' . __('app_name');
$is_app = true;

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $full_name  = sanitize($_POST['full_name'] ?? '');
        $university = sanitize($_POST['university'] ?? '');
        $major      = sanitize($_POST['major'] ?? '');
        $bio        = sanitize($_POST['bio'] ?? '');
        $avatar_to_save = $user['profile_image'];

        // Handle Profile Image Upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_image'];
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
            $file_info = pathinfo($file['name']);
            $ext = strtolower($file_info['extension'] ?? '');

            // Size validation (Max 4MB)
            if ($file['size'] > 4 * 1024 * 1024) {
                set_flash_message('error', $is_ar ? 'حجم الصورة كبير جداً (الحد الأقصى 4 ميغابايت).' : 'Image size is too large (max 4MB).');
                header('Location: ' . base_url('student/profile.php'));
                exit;
            }

            if (in_array($ext, $allowed_exts)) {
                $upload_dir = __DIR__ . '/../assets/images/uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $new_filename = 'avatar_' . $user['id'] . '_' . time() . '.' . $ext;
                $target_path = $upload_dir . $new_filename;

                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    $avatar_to_save = $new_filename;
                    $_SESSION['user_avatar'] = $new_filename;
                }
            } else {
                set_flash_message('error', $is_ar ? 'نوع الملف غير مدعوم. يرجى رفع صورة (JPG, PNG, WEBP, SVG).' : 'Invalid file format. Please upload an image (JPG, PNG, WEBP, SVG).');
                header('Location: ' . base_url('student/profile.php'));
                exit;
            }
        }

        if (!empty($full_name) && !empty($university) && !empty($major)) {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, university = ?, major = ?, bio = ?, profile_image = ? WHERE id = ?");
            $stmt->execute([$full_name, $university, $major, $bio, $avatar_to_save, $user['id']]);
            
            $_SESSION['user_name'] = $full_name;
            set_flash_message('success', $is_ar ? 'تم تحديث بيانات الملف الشخصي والصورة بنجاح!' : 'Profile information and photo updated successfully!');
        } else {
            set_flash_message('error', $is_ar ? 'يرجى تعبئة كافة الحقول المطلوبة.' : 'Please fill in all required profile fields.');
        }
        header('Location: ' . base_url('student/profile.php'));
        exit;
    }

    if ($action === 'add_offered_skill') {
        $skill_id = (int)($_POST['skill_id'] ?? 0);
        $level    = sanitize($_POST['level'] ?? 'intermediate');

        if ($skill_id > 0) {
            $stmt = $pdo->prepare("INSERT IGNORE INTO user_skills_offered (user_id, skill_id, level) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], $skill_id, $level]);
            set_flash_message('success', $is_ar ? 'تمت إضافة المهارة إلى قائمة التدريس الخاصة بك.' : 'Offered skill added to your teaching list.');
        }
        header('Location: ' . base_url('student/profile.php'));
        exit;
    }

    if ($action === 'remove_offered_skill') {
        $offered_id = (int)($_POST['offered_id'] ?? 0);
        if ($offered_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM user_skills_offered WHERE id = ? AND user_id = ?");
            $stmt->execute([$offered_id, $user['id']]);
            set_flash_message('info', $is_ar ? 'تمت إزالة المهارة من قائمة التدريس.' : 'Skill removed from your teaching list.');
        }
        header('Location: ' . base_url('student/profile.php'));
        exit;
    }

    if ($action === 'add_wanted_skill') {
        $skill_id = (int)($_POST['skill_id'] ?? 0);
        if ($skill_id > 0) {
            $stmt = $pdo->prepare("INSERT IGNORE INTO user_skills_wanted (user_id, skill_id) VALUES (?, ?)");
            $stmt->execute([$user['id'], $skill_id]);
            set_flash_message('success', $is_ar ? 'تمت إضافة المهارة إلى أهدافك التعليمية.' : 'Skill added to your learning goals.');
        }
        header('Location: ' . base_url('student/profile.php'));
        exit;
    }

    if ($action === 'remove_wanted_skill') {
        $wanted_id = (int)($_POST['wanted_id'] ?? 0);
        if ($wanted_id > 0) {
            $stmt = $pdo->prepare("DELETE FROM user_skills_wanted WHERE id = ? AND user_id = ?");
            $stmt->execute([$wanted_id, $user['id']]);
            set_flash_message('info', $is_ar ? 'تمت إزالة المهارة من أهدافك التعليمية.' : 'Skill removed from your learning goals.');
        }
        header('Location: ' . base_url('student/profile.php'));
        exit;
    }

    if ($action === 'suggest_new_skill') {
        $name     = sanitize($_POST['skill_name'] ?? '');
        $category = sanitize($_POST['category'] ?? '');

        if (!empty($name) && !empty($category)) {
            $stmt = $pdo->prepare("INSERT INTO skills (name, category, created_by) VALUES (?, ?, ?)");
            $stmt->execute([$name, $category, $user['id']]);
            set_flash_message('success', $is_ar ? "تمت إضافة المهارة الجديدة '{$name}' إلى الدليل العام!" : "New skill '{$name}' created and added to catalog!");
        }
        header('Location: ' . base_url('student/profile.php'));
        exit;
    }
}

// Reload user & skills
$user = get_logged_in_user($pdo);
$my_offered = get_user_offered_skills($pdo, $user['id']);
$my_wanted  = get_user_wanted_skills($pdo, $user['id']);
$all_skills = get_all_skills($pdo);
$categories = get_all_categories($pdo);

$offered_skill_ids = array_column($my_offered, 'id');
$wanted_skill_ids  = array_column($my_wanted, 'id');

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
        <h1 class="page-title"><?= __('nav_my_skills') ?></h1>
      </div>
      <div class="topbar-right">
        <a href="<?= base_url('student/dashboard.php') ?>" class="btn btn-teal btn-sm">
          <?= $is_ar ? 'استعراض المطابقات &larr;' : 'View Matches &rarr;' ?>
        </a>
      </div>
    </header>

    <div class="content-wrapper">
      <div class="profile-layout-grid">
        
        <!-- Left: Student Info Card & Photo Upload -->
        <div class="card">
          <div class="card-header">
            <h2 class="card-title">
              <svg style="width: 20px; height: 20px; color: var(--color-indigo);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
              <?= $is_ar ? 'الملف الشخصي والصورة' : 'Profile & Photo' ?>
            </h2>
          </div>

          <form action="<?= base_url('student/profile.php') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_profile">

            <!-- Avatar Preview & Upload Trigger -->
            <div style="text-align: center; margin-bottom: 24px;">
              <div style="position: relative; width: 100px; height: 100px; margin: 0 auto 14px;">
                <img id="avatarPreviewImg" src="<?= get_avatar_url($user['profile_image']) ?>" alt="Avatar" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--color-border); box-shadow: var(--shadow-md);">
                <label for="profile_image_input" style="position: absolute; bottom: 0; right: 0; background: var(--color-indigo); color: #FFFFFF; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: var(--shadow-md); border: 2px solid #FFFFFF;" title="<?= $is_ar ? 'تغيير الصورة' : 'Change photo' ?>">
                  <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </label>
              </div>

              <input type="file" name="profile_image" id="profile_image_input" accept="image/*" style="display: none;" onchange="previewAvatar(event)">
              
              <div style="margin-bottom: 8px;">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('profile_image_input').click()">
                  📷 <?= $is_ar ? 'رفع صورة جديدة' : 'Upload New Photo' ?>
                </button>
              </div>

              <span class="badge badge-teal user-email" dir="ltr" style="font-size: 0.82rem; unicode-bidi: isolate;"><?= e($user['email']) ?></span>
            </div>

            <div class="form-group">
              <label class="form-label"><?= __('full_name_label') ?></label>
              <input type="text" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label"><?= __('university_label') ?></label>
              <input type="text" name="university" class="form-control" value="<?= e($user['university']) ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label"><?= __('major_label') ?></label>
              <input type="text" name="major" class="form-control" value="<?= e($user['major']) ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label"><?= __('bio_label') ?></label>
              <textarea name="bio" rows="4" class="form-control"><?= e($user['bio'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 13px;">
              <?= __('btn_save') ?>
            </button>
          </form>
        </div>

        <!-- Right: Dual Skills Manager -->
        <div>
          <!-- 1. Skills Offered (Teal) -->
          <div class="card" style="border-top: 4px solid var(--color-teal);">
            <div class="card-header">
              <h2 class="card-title" style="color: var(--color-teal);">
                <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <?= __('skills_offered_teaching') ?> (<?= count($my_offered) ?>)
              </h2>
            </div>

            <!-- Current Offered List -->
            <div class="skills-pills" style="margin-bottom: 20px;">
              <?php if (empty($my_offered)): ?>
                <p style="color: var(--color-ink-muted); font-size: 0.9rem; font-style: italic;">
                  <?= $is_ar ? 'لم تتم إضافة أي مهارات تدريس بعد. أضف مهارة أدناه!' : 'No teaching skills added yet. Add at least one below!' ?>
                </p>
              <?php else: ?>
                <?php foreach ($my_offered as $s): ?>
                  <div class="skill-pill pill-teal" style="padding: 6px 12px; display: inline-flex; align-items: center; gap: 8px;">
                    <strong><?= e($s['name']) ?></strong>
                    <span style="font-size: 0.75rem; font-family: var(--font-mono); opacity: 0.85;">(<?= e($s['level']) ?>)</span>
                    <form action="<?= base_url('student/profile.php') ?>" method="POST" style="display: inline;" onsubmit="return confirm('<?= $is_ar ? 'حذف هذه المهارة؟' : 'Remove this skill?' ?>');">
                      <input type="hidden" name="action" value="remove_offered_skill">
                      <input type="hidden" name="offered_id" value="<?= $s['offered_id'] ?>">
                      <button type="submit" style="background: none; border: none; color: var(--color-teal); font-weight: bold; cursor: pointer; padding: 0 4px; font-size: 1.1rem;">&times;</button>
                    </form>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <!-- Add Offered Skill Form -->
            <form action="<?= base_url('student/profile.php') ?>" method="POST" class="skill-add-container">
              <input type="hidden" name="action" value="add_offered_skill">
              <div class="skill-add-header">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span><?= $is_ar ? 'إضافة مهارة إلى قائمة التدريس' : 'Add Skill to Teach' ?></span>
              </div>
              <div class="skill-add-form-row">
                <div class="skill-input-group skill-select-grow">
                  <label class="form-label" for="offered_skill_select"><?= $is_ar ? 'المهارة' : 'Skill' ?></label>
                  <select name="skill_id" id="offered_skill_select" class="form-control form-select skill-select-field custom-dropdown-select" required>
                    <option value="">-- <?= $is_ar ? 'اختر المهارة' : 'Choose Skill' ?> --</option>
                    <?php foreach ($all_skills as $s): ?>
                      <?php if (!in_array($s['id'], $offered_skill_ids)): ?>
                        <option value="<?= $s['id'] ?>" dir="ltr"><?= e($s['name']) ?> (<?= e($s['category']) ?>)</option>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="skill-input-group skill-level-group">
                  <label class="form-label" for="offered_level_select"><?= $is_ar ? 'المستوى' : 'Level' ?></label>
                  <select name="level" id="offered_level_select" class="form-control form-select custom-dropdown-select" required>
                    <option value="beginner"><?= __('proficiency_beginner') ?></option>
                    <option value="intermediate" selected><?= __('proficiency_intermediate') ?></option>
                    <option value="advanced"><?= __('proficiency_advanced') ?></option>
                  </select>
                </div>

                <div class="skill-input-group skill-action-btn-group">
                  <button type="submit" class="btn btn-teal skill-action-btn"><?= $is_ar ? '+ إضافة' : '+ Add' ?></button>
                </div>
              </div>
            </form>
          </div>

          <!-- 2. Skills Wanted (Amber) -->
          <div class="card" style="border-top: 4px solid var(--color-amber);">
            <div class="card-header">
              <h2 class="card-title" style="color: var(--color-amber);">
                <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                <?= __('skills_wanted_learning') ?> (<?= count($my_wanted) ?>)
              </h2>
            </div>

            <!-- Current Wanted List -->
            <div class="skills-pills" style="margin-bottom: 20px;">
              <?php if (empty($my_wanted)): ?>
                <p style="color: var(--color-ink-muted); font-size: 0.9rem; font-style: italic;">
                  <?= $is_ar ? 'لم تحدد أهدافاً تعليمية بعد. أضف ما ترغب بتعلمه!' : 'No learning goals added yet. Add what you wish to learn!' ?>
                </p>
              <?php else: ?>
                <?php foreach ($my_wanted as $s): ?>
                  <div class="skill-pill pill-amber" style="padding: 6px 12px; display: inline-flex; align-items: center; gap: 8px;">
                    <strong><?= e($s['name']) ?></strong>
                    <form action="<?= base_url('student/profile.php') ?>" method="POST" style="display: inline;" onsubmit="return confirm('<?= $is_ar ? 'حذف هذه المهارة؟' : 'Remove this learning goal?' ?>');">
                      <input type="hidden" name="action" value="remove_wanted_skill">
                      <input type="hidden" name="wanted_id" value="<?= $s['wanted_id'] ?>">
                      <button type="submit" style="background: none; border: none; color: var(--color-amber); font-weight: bold; cursor: pointer; padding: 0 4px; font-size: 1.1rem;">&times;</button>
                    </form>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <!-- Add Wanted Skill Form -->
            <form action="<?= base_url('student/profile.php') ?>" method="POST" class="skill-add-container">
              <input type="hidden" name="action" value="add_wanted_skill">
              <div class="skill-add-header" style="color: var(--color-amber);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span><?= $is_ar ? 'إضافة مهارة إلى قائمة التعلم' : 'Add Skill to Learn' ?></span>
              </div>
              <div class="skill-add-form-row skill-wanted-row">
                <div class="skill-input-group skill-select-grow">
                  <label class="form-label" for="wanted_skill_select"><?= $is_ar ? 'المهارة المطلوبة' : 'Wanted Skill' ?></label>
                  <select name="skill_id" id="wanted_skill_select" class="form-control form-select skill-select-field custom-dropdown-select" required>
                    <option value="">-- <?= $is_ar ? 'اختر المهارة المطلوبة' : 'Choose Skill to Learn' ?> --</option>
                    <?php foreach ($all_skills as $s): ?>
                      <?php if (!in_array($s['id'], $wanted_skill_ids)): ?>
                        <option value="<?= $s['id'] ?>" dir="ltr"><?= e($s['name']) ?> (<?= e($s['category']) ?>)</option>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="skill-input-group skill-action-btn-group">
                  <button type="submit" class="btn btn-amber skill-action-btn"><?= $is_ar ? '+ إضافة هدف' : '+ Add Goal' ?></button>
                </div>
              </div>
            </form>
          </div>

          <!-- 3. Suggest New Skill -->
          <div class="card" style="border-top: 4px solid var(--color-indigo);">
            <div class="card-header">
              <h2 class="card-title" style="font-size: 1rem; color: var(--color-indigo);">
                💡 <?= __('add_custom_skill') ?>
              </h2>
            </div>
            <form action="<?= base_url('student/profile.php') ?>" method="POST" class="skill-add-container" style="margin-top: 0;">
              <input type="hidden" name="action" value="suggest_new_skill">
              <div class="skill-add-form-row">
                <div class="skill-input-group skill-select-grow">
                  <label class="form-label" for="suggest_skill_name"><?= $is_ar ? 'اسم المهارة' : 'Skill Name' ?></label>
                  <input type="text" name="skill_name" id="suggest_skill_name" class="form-control" placeholder="<?= $is_ar ? 'مثال: Flutter Mobile Dev' : 'e.g. Flutter Mobile Dev' ?>" required>
                </div>
                <div class="skill-input-group skill-level-group">
                  <label class="form-label" for="suggest_category"><?= $is_ar ? 'التصنيف' : 'Category' ?></label>
                  <select name="category" id="suggest_category" class="form-control form-select custom-dropdown-select" required>
                    <option value="">-- <?= $is_ar ? 'التصنيف' : 'Category' ?> --</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                    <?php endforeach; ?>
                    <option value="General & Other"><?= $is_ar ? 'عام وأخرى' : 'General & Other' ?></option>
                  </select>
                </div>
                <div class="skill-input-group skill-action-btn-group">
                  <button type="submit" class="btn btn-primary skill-action-btn"><?= $is_ar ? '+ إدراج' : '+ List' ?></button>
                </div>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>
  </main>
</div>

<!-- Avatar Live Preview Script -->
<script>
function previewAvatar(event) {
  const input = event.target;
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('avatarPreviewImg').src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
