<?php
/**
 * SkillSwap — Student Registration with Modern Design & i18n
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    header('Location: ' . (is_admin() ? base_url('admin/dashboard.php') : base_url('student/dashboard.php')));
    exit;
}

$is_ar = (get_current_lang() === 'ar');
$page_title = ($is_ar ? 'إنشاء حساب طالب' : 'Create Student Account') . ' — ' . __('app_name');
$is_app = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name  = sanitize($_POST['full_name'] ?? '');
    $email      = sanitize($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $university = sanitize($_POST['university'] ?? '');
    $major      = sanitize($_POST['major'] ?? '');
    $bio        = sanitize($_POST['bio'] ?? '');

    // Validation
    if (empty($full_name)) $errors[] = $is_ar ? "الاسم الكامل مطلوب." : "Full name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = $is_ar ? "يرجى إدخال بريد جامعي صحيح." : "A valid university email is required.";
    if (strlen($password) < 6) $errors[] = $is_ar ? "كلمة المرور يجب أن تتكون من 6 أحرف على الأقل." : "Password must be at least 6 characters.";
    if (empty($university)) $errors[] = $is_ar ? "اسم الجامعة مطلوب." : "University name is required.";
    if (empty($major)) $errors[] = $is_ar ? "التخصص الدراسي مطلوب." : "Major / Field of study is required.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = $is_ar ? "هذا البريد الإلكتروني مسجل بالفعل. يرجى تسجيل الدخول." : "This email is already registered. Please sign in instead.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $avatar = 'default_avatar.svg';

            $insert = $pdo->prepare("INSERT INTO users (full_name, email, password, university, major, bio, profile_image, role, status) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, 'student', 'active')");
            $insert->execute([$full_name, $email, $hash, $university, $major, $bio, $avatar]);
            $new_user_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$new_user_id]);
            $newUser = $stmt->fetch();
            login_user($newUser);

            $welcome = $is_ar ? "أهلاً بك في منصة تبادل المهارات، {$full_name}! لنبدأ بتحديد المهارات التي تتقنها وترغب بتعلمها." : "Welcome to SkillSwap, {$full_name}! Let's set up the skills you want to teach and learn.";
            set_flash_message('success', $welcome);
            header('Location: ' . base_url('student/profile.php'));
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
  <div class="auth-card" style="max-width: 560px;">
    <div style="text-align: center; margin-bottom: 28px;">
      <a href="<?= base_url() ?>" style="display: inline-block; margin-bottom: 14px;">
        <img src="<?= base_url('assets/images/logo.svg') ?>" alt="SkillSwap" style="height: 44px; margin: 0 auto;">
      </a>
      <h2 style="font-size: 1.65rem; margin-bottom: 6px; font-weight: 800;">
        <?= $is_ar ? 'انضم إلى مجتمع تبادل المهارات' : 'Join the Skill Exchange' ?>
      </h2>
      <p style="color: var(--color-ink-muted); font-size: 0.92rem;">
        <?= $is_ar ? 'تواصل مع زملائك وشارك المعرفة الأكاديمية والعملية' : 'Connect with students and share knowledge' ?>
      </p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="flash-alert flash-error" style="margin-bottom: 20px; animation: none; flex-direction: column; align-items: flex-start;">
        <?php foreach ($errors as $err): ?>
          <div>&bull; <?= e($err) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/register.php') ?>" method="POST">
      <div class="form-group">
        <label class="form-label" for="full_name"><?= __('full_name_label') ?></label>
        <input type="text" name="full_name" id="full_name" class="form-control" placeholder="<?= $is_ar ? 'مثال: أحمد المنصور' : 'e.g. Jordan Miller' ?>" required value="<?= e($_POST['full_name'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="email"><?= __('email_label') ?></label>
        <input type="email" name="email" id="email" class="form-control" placeholder="student@university.edu" required value="<?= e($_POST['email'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="password"><?= __('password_label') ?></label>
        <input type="password" name="password" id="password" class="form-control" placeholder="<?= $is_ar ? '٦ أحرف على الأقل' : 'At least 6 characters' ?>" required minlength="6">
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div class="form-group">
          <label class="form-label" for="university"><?= __('university_label') ?></label>
          <input type="text" name="university" id="university" class="form-control" placeholder="<?= $is_ar ? 'مثال: جامعة الملك سعود' : 'e.g. State University' ?>" required value="<?= e($_POST['university'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="major"><?= __('major_label') ?></label>
          <input type="text" name="major" id="major" class="form-control" placeholder="<?= $is_ar ? 'مثال: علوم الحاسب' : 'e.g. Computer Science' ?>" required value="<?= e($_POST['major'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="bio"><?= __('bio_label') ?></label>
        <textarea name="bio" id="bio" rows="3" class="form-control" placeholder="<?= $is_ar ? 'أخبر الطلاب بما تتقنه وما تتطلع لتعلمه...' : 'Tell other students what you are working on and what you\'d love to learn...' ?>"><?= e($_POST['bio'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn btn-teal" style="width: 100%; margin-top: 10px; padding: 13px;">
        <?= $is_ar ? 'إنشاء حساب طالب &larr;' : 'Create Student Profile &rarr;' ?>
      </button>
    </form>

    <div style="text-align: center; margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--color-border-light); font-size: 0.92rem; color: var(--color-ink-muted);">
      <?= $is_ar ? 'لديك حساب بالفعل؟' : 'Already have an account?' ?>
      <a href="<?= base_url('auth/login.php') ?>" style="font-weight: 700; color: var(--color-indigo);">
        <?= $is_ar ? 'تسجيل الدخول' : 'Sign In' ?>
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
