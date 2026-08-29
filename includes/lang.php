<?php
/**
 * SkillSwap — Internationalization & Localization (i18n)
 * Supports English (en) and Arabic (ar - RTL)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language switch via query param ?lang=ar or ?lang=en
if (isset($_GET['lang'])) {
    $requested_lang = strtolower(trim($_GET['lang']));
    if (in_array($requested_lang, ['en', 'ar'])) {
        $_SESSION['lang'] = $requested_lang;
        setcookie('skillswap_lang', $requested_lang, time() + (86400 * 30), '/'); // 30 days
        
        // Redirect back to clean URL without the lang query parameter
        $cleanUrl = strtok($_SERVER["REQUEST_URI"], '?');
        $params = $_GET;
        unset($params['lang']);
        if (!empty($params)) {
            $cleanUrl .= '?' . http_build_query($params);
        }
        header('Location: ' . $cleanUrl);
        exit;
    }
}

// Get active language (Priority: Session > Cookie > Default 'en')
function get_current_lang() {
    if (isset($_SESSION['lang']) && in_array($_SESSION['lang'], ['en', 'ar'])) {
        return $_SESSION['lang'];
    }
    if (isset($_COOKIE['skillswap_lang']) && in_array($_COOKIE['skillswap_lang'], ['en', 'ar'])) {
        return $_COOKIE['skillswap_lang'];
    }
    return 'en';
}

function is_rtl() {
    return get_current_lang() === 'ar';
}

/**
 * Translations Dictionary
 */
$GLOBALS['translations'] = [
    // Global Navigation & Common
    'app_name' => [
        'en' => 'SkillSwap',
        'ar' => 'تبادل المهارات'
    ],
    'app_tagline' => [
        'en' => 'University Peer Skill Exchange',
        'ar' => 'منصة التبادل الطلابي للمهارات'
    ],
    'language' => [
        'en' => 'Language',
        'ar' => 'اللغة'
    ],
    'switch_lang_btn' => [
        'en' => 'العربية 🇸🇦',
        'ar' => 'English 🇬🇧'
    ],
    'switch_lang_target' => [
        'en' => 'ar',
        'ar' => 'en'
    ],
    'nav_find_matches' => [
        'en' => 'Find Matches',
        'ar' => 'استكشاف الشركاء'
    ],
    'nav_my_skills' => [
        'en' => 'My Skills & Bio',
        'ar' => 'مهاراتي والملف الشخصي'
    ],
    'nav_swap_requests' => [
        'en' => 'Swap Requests',
        'ar' => 'طلبات التبادل'
    ],
    'nav_sessions' => [
        'en' => 'Sessions',
        'ar' => 'جلسات التعلم'
    ],
    'nav_reviews' => [
        'en' => 'Reviews & Ratings',
        'ar' => 'التقييمات والسمعة'
    ],
    'nav_admin_overview' => [
        'en' => 'Platform Overview',
        'ar' => 'نظرة عامة على المنصة'
    ],
    'nav_user_directory' => [
        'en' => 'User Directory',
        'ar' => 'دليل المستخدمين'
    ],
    'nav_skills_catalog' => [
        'en' => 'Skills Catalog',
        'ar' => 'دليل المهارات'
    ],
    'nav_swap_audit' => [
        'en' => 'Swap Requests Audit',
        'ar' => 'سجل عمليات التبادل'
    ],
    'nav_reports_reviews' => [
        'en' => 'Reviews & Reports',
        'ar' => 'التقارير والملاحظات'
    ],
    'nav_public_home' => [
        'en' => 'Home Page',
        'ar' => 'الصفحة الرئيسية'
    ],
    'btn_sign_in' => [
        'en' => 'Sign In',
        'ar' => 'تسجيل الدخول'
    ],
    'btn_join_free' => [
        'en' => 'Join Free',
        'ar' => 'انضم مجاناً'
    ],
    'btn_dashboard' => [
        'en' => 'Go to Dashboard',
        'ar' => 'لوحة التحكم'
    ],
    'btn_logout' => [
        'en' => 'Log Out',
        'ar' => 'تسجيل الخروج'
    ],
    'btn_cancel' => [
        'en' => 'Cancel',
        'ar' => 'إلغاء'
    ],
    'btn_filter' => [
        'en' => 'Filter',
        'ar' => 'تصفية'
    ],
    'btn_reset' => [
        'en' => 'Reset',
        'ar' => 'إعادة ضبط'
    ],
    'btn_save' => [
        'en' => 'Save Changes',
        'ar' => 'حفظ التغييرات'
    ],
    'btn_propose_swap' => [
        'en' => 'Propose Swap',
        'ar' => 'طلب تبادل'
    ],
    'btn_schedule_session' => [
        'en' => 'Schedule Session',
        'ar' => 'جدولة جلسة'
    ],
    'btn_leave_review' => [
        'en' => 'Leave Review',
        'ar' => 'كتابة تقييم'
    ],

    // Landing Page Hero & Stats
    'hero_badge' => [
        'en' => 'Zero Money &bull; 100% Peer Knowledge Exchange',
        'ar' => 'بدون أي تكلفة &bull; تبادل معرفي طلابي ١٠٠٪'
    ],
    'hero_title_1' => [
        'en' => 'Exchange skills with peers.',
        'ar' => 'تبادل مهاراتك مع زملائك.'
    ],
    'hero_title_teal' => [
        'en' => 'Teach what you know.',
        'ar' => 'علّم ما تتقنه.'
    ],
    'hero_title_amber' => [
        'en' => 'Learn what you need.',
        'ar' => 'وتعلّم ما تحتاجه.'
    ],
    'hero_subtitle' => [
        'en' => 'SkillSwap connects university students through smart compatibility algorithms. Exchange programming, graphic design, foreign languages, and creative arts directly with fellow campus learners.',
        'ar' => 'منصة ذكية تربط طلاب الجامعات بناءً على توافق المهارات المتبادلة. تبادل البرمجة، التصميم، اللغات، والفنون مباشرة مع زملائك في الحرم الجامعي.'
    ],
    'hero_cta_primary' => [
        'en' => 'Get Started with University Email',
        'ar' => 'ابدأ الآن ببريدك الجامعي'
    ],
    'hero_cta_demo' => [
        'en' => 'Explore 1-Click Demo Accounts',
        'ar' => 'استكشف الحسابات التجريبية'
    ],
    'stat_active_students' => [
        'en' => 'Active Students',
        'ar' => 'طالب جامعي نشط'
    ],
    'stat_skills_catalog' => [
        'en' => 'Skills in Catalog',
        'ar' => 'مهارة متاحة'
    ],
    'stat_swaps_matched' => [
        'en' => 'Swaps Matched',
        'ar' => 'عملية تبادل ناجحة'
    ],
    'stat_avg_satisfaction' => [
        'en' => 'Student Satisfaction',
        'ar' => 'نسبة رضا الطلاب'
    ],

    // How It Works
    'how_it_works_title' => [
        'en' => 'How SkillSwap Works',
        'ar' => 'كيف تعمل المنصة؟'
    ],
    'how_it_works_subtitle' => [
        'en' => 'A seamless 3-step cycle designed specifically for collegiate peer collaboration.',
        'ar' => 'ثلاث خطوات بسيطة ومباشرة مصممة خصيصاً للتعاون والتبادل الطلابي.'
    ],
    'step_1_title' => [
        'en' => '1. Define Your Skills',
        'ar' => '١. حدد مهاراتك'
    ],
    'step_1_desc' => [
        'en' => 'List the skills you can teach (Teaching) and the skills you want to master (Learning).',
        'ar' => 'أضف المهارات التي تتقنها وقادر على تعليمها، والمهارات التي ترغب في تعلمها.'
    ],
    'step_2_title' => [
        'en' => '2. Smart Compatibility Match',
        'ar' => '٢. المطابقة الذكية'
    ],
    'step_2_desc' => [
        'en' => 'Our algorithm computes two-way skill overlaps and generates your live Swap Meter score.',
        'ar' => 'تقوم الخوارزمية بحساب التوافق الثنائي بينك وبين الطلاب وتوليد مقياس التبادل الفوري.'
    ],
    'step_3_title' => [
        'en' => '3. Connect & Level Up',
        'ar' => '٣. تواصل وتعلّم'
    ],
    'step_3_desc' => [
        'en' => 'Schedule library or video sessions, complete swaps, and earn verified peer reputation.',
        'ar' => 'حدد موعد جلسة دراسية في المكتبة أو عبر الإنترنت، وأكمل التبادل واكسب تقييمات موثوقة.'
    ],

    // Match Card & Swap Meter
    'swap_meter' => [
        'en' => 'SWAP METER',
        'ar' => 'مقياس التبادل'
    ],
    'give' => [
        'en' => 'Give (Teach)',
        'ar' => 'ستُعلّم'
    ],
    'get' => [
        'en' => 'Get (Learn)',
        'ar' => 'ستتعلّم'
    ],
    'can_teach_you' => [
        'en' => 'Can Teach You:',
        'ar' => 'يستطيع تعليمك:'
    ],
    'wants_to_learn' => [
        'en' => 'Wants to Learn:',
        'ar' => 'يرغب بتعلّم:'
    ],
    'two_way_match' => [
        'en' => 'Two-Way Match',
        'ar' => 'توافق متبادل ممتاز'
    ],
    'match_score' => [
        'en' => 'Match',
        'ar' => 'توافق'
    ],
    'reviews_count' => [
        'en' => 'reviews',
        'ar' => 'تقييم'
    ],

    // Dashboard & Profile
    'find_partners_heading' => [
        'en' => 'Recommended Skill Partners',
        'ar' => 'شركاء المهارات المقترحون'
    ],
    'search_placeholder' => [
        'en' => 'Search by student name, major, or skill...',
        'ar' => 'ابحث باسم الطالب، التخصص، أو اسم المهارة...'
    ],
    'all_categories' => [
        'en' => 'All Skill Categories',
        'ar' => 'جميع تصنيفات المهارات'
    ],
    'skills_offered_teaching' => [
        'en' => 'Skills I Can Teach',
        'ar' => 'مهارات أستطيع تعليمها'
    ],
    'skills_wanted_learning' => [
        'en' => 'Skills I Want to Learn',
        'ar' => 'مهارات أرغب بتعلمها'
    ],
    'proficiency_beginner' => [
        'en' => 'Beginner',
        'ar' => 'مبتدئ'
    ],
    'proficiency_intermediate' => [
        'en' => 'Intermediate',
        'ar' => 'متوسط'
    ],
    'proficiency_advanced' => [
        'en' => 'Advanced',
        'ar' => 'متقدم'
    ],
    'add_custom_skill' => [
        'en' => 'Add custom skill to catalog',
        'ar' => 'إضافة مهارة جديدة للدليل'
    ],

    // Requests & Sessions
    'incoming_requests' => [
        'en' => 'Incoming Requests',
        'ar' => 'الطلبات الواردة'
    ],
    'sent_requests' => [
        'en' => 'Sent Requests',
        'ar' => 'الطلبات المرسلة'
    ],
    'status_pending' => [
        'en' => 'Pending',
        'ar' => 'قيد الانتظار'
    ],
    'status_accepted' => [
        'en' => 'Accepted',
        'ar' => 'تم القبول'
    ],
    'status_rejected' => [
        'en' => 'Declined',
        'ar' => 'مرفوض'
    ],
    'status_cancelled' => [
        'en' => 'Cancelled',
        'ar' => 'ملغي'
    ],
    'status_upcoming' => [
        'en' => 'Upcoming',
        'ar' => 'قادمة'
    ],
    'status_completed' => [
        'en' => 'Completed',
        'ar' => 'مكتملة'
    ],

    // Auth & Demo
    'demo_login_title' => [
        'en' => '⚡ Quick 1-Click Demo Login (Presentation Mode)',
        'ar' => '⚡ تسجيل دخول تجريبي بنقرة واحدة (لوضع العرض)'
    ],
    'demo_student_alex' => [
        'en' => '👤 Student (Alex - Computer Science)',
        'ar' => '👤 طالب (أليكس - علوم حاسب)'
    ],
    'demo_student_elena' => [
        'en' => '🎨 Student (Elena - Design & Arts)',
        'ar' => '🎨 طالبة (إلينا - تصميم وفنون)'
    ],
    'demo_admin' => [
        'en' => '🛡️ Admin Account',
        'ar' => '🛡️ حساب المدير'
    ],
    'email_label' => [
        'en' => 'University Email',
        'ar' => 'البريد الإلكتروني الجامعي'
    ],
    'password_label' => [
        'en' => 'Password',
        'ar' => 'كلمة المرور'
    ],
    'full_name_label' => [
        'en' => 'Full Name',
        'ar' => 'الاسم الكامل'
    ],
    'university_label' => [
        'en' => 'University / College',
        'ar' => 'الجامعة / الكلية'
    ],
    'major_label' => [
        'en' => 'Major / Program',
        'ar' => 'التخصص الدراسي'
    ],
    'bio_label' => [
        'en' => 'Short Bio & Study Goals',
        'ar' => 'نبذة تعريفية وأهداف التعلم'
    ],

    // Admin Dashboard
    'admin_overview' => [
        'en' => 'Platform Administration',
        'ar' => 'لوحة إدارة المنصة'
    ],
    'total_users' => [
        'en' => 'Total Users',
        'ar' => 'إجمالي المستخدمين'
    ],
    'active_students' => [
        'en' => 'Active Students',
        'ar' => 'الطلاب النشطون'
    ],
    'recent_swaps' => [
        'en' => 'Recent Swap Proposals',
        'ar' => 'أحدث طلبات التبادل'
    ],
    'system_audit_trail' => [
        'en' => 'System Audit Trail',
        'ar' => 'سجل النشاط الإداري'
    ]
];

/**
 * Translation function
 */
function __($key, $default = '') {
    $lang = get_current_lang();
    if (isset($GLOBALS['translations'][$key][$lang])) {
        return $GLOBALS['translations'][$key][$lang];
    }
    if (isset($GLOBALS['translations'][$key]['en'])) {
        return $GLOBALS['translations'][$key]['en'];
    }
    return ($default !== '') ? $default : $key;
}
