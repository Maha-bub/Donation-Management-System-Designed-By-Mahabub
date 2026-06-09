<?php
/* ============================================================
   includes/lang.php — Multi-language Translation System
   Supported: en (English), bn (Bengali), ar (Arabic)
   ============================================================ */
if (session_status() === PHP_SESSION_NONE) session_start();

// Detect lang from GET, SESSION, or default 'en'
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en','bn','ar'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'en';
define('CURRENT_LANG', $LANG);

// RTL for Arabic
define('IS_RTL', $LANG === 'ar');

$TRANSLATIONS = [
  'en' => [
    'home'=>'Home','projects'=>'Projects','about'=>'About Us',
    'gallery'=>'Gallery','contact'=>'Contact Us','donate_now'=>'Donate Now',
    'choose_cause'=>'Choose a Cause to Support',
    'choose_cause_sub'=>'Every project is a step toward a stronger, kinder Bangladesh.',
    'see_all_projects'=>'See All Projects',
    'gallery_title'=>'Gallery of Impact',
    'gallery_sub'=>'Real moments. Real lives changed.',
    'see_more'=>'See More Photos',
    'donate_title'=>'Donate & Make a Difference',
    'raised'=>'Raised','goal'=>'Goal',
    'logout'=>'Logout','login'=>'Login','register'=>'Register',
    'guest'=>'Guest','welcome'=>'Welcome',
    'stats_families'=>'Families Helped','stats_raised'=>'Donations Raised',
    'stats_projects'=>'Projects Done','stats_donors'=>'Donors Worldwide',
    'footer_desc'=>'A non-profit initiative dedicated to uplifting lives in Bangladesh.',
    'quick_links'=>'Quick Links','our_projects'=>'Our Projects',
    'all_rights'=>'All rights reserved.',
    'select_lang'=>'Language',
  ],
  'bn' => [
    'home'=>'হোম','projects'=>'প্রকল্প','about'=>'আমাদের সম্পর্কে',
    'gallery'=>'গ্যালারি','contact'=>'যোগাযোগ','donate_now'=>'এখনই দান করুন',
    'choose_cause'=>'একটি কারণ বেছে নিন',
    'choose_cause_sub'=>'প্রতিটি প্রকল্প একটি শক্তিশালী বাংলাদেশের পথে একটি পদক্ষেপ।',
    'see_all_projects'=>'সব প্রকল্প দেখুন',
    'gallery_title'=>'প্রভাবের গ্যালারি',
    'gallery_sub'=>'বাস্তব মুহূর্ত। বাস্তব জীবন পরিবর্তিত।',
    'see_more'=>'আরো ছবি দেখুন',
    'donate_title'=>'দান করুন এবং পার্থক্য তৈরি করুন',
    'raised'=>'উত্থাপিত','goal'=>'লক্ষ্য',
    'logout'=>'লগআউট','login'=>'লগইন','register'=>'নিবন্ধন',
    'guest'=>'অতিথি','welcome'=>'স্বাগতম',
    'stats_families'=>'পরিবার সাহায্য পেয়েছে','stats_raised'=>'দান সংগৃহীত',
    'stats_projects'=>'প্রকল্প সম্পন্ন','stats_donors'=>'বিশ্বব্যাপী দাতা',
    'footer_desc'=>'বাংলাদেশে সুবিধাবঞ্চিতদের জীবন উন্নয়নে নিবেদিত একটি অলাভজনক উদ্যোগ।',
    'quick_links'=>'দ্রুত লিঙ্ক','our_projects'=>'আমাদের প্রকল্প',
    'all_rights'=>'সর্বস্বত্ব সংরক্ষিত।',
    'select_lang'=>'ভাষা',
  ],
  'ar' => [
    'home'=>'الرئيسية','projects'=>'المشاريع','about'=>'من نحن',
    'gallery'=>'معرض الصور','contact'=>'اتصل بنا','donate_now'=>'تبرع الآن',
    'choose_cause'=>'اختر قضية لدعمها',
    'choose_cause_sub'=>'كل مشروع هو خطوة نحو بنغلاديش أقوى وأكثر لطفًا.',
    'see_all_projects'=>'عرض جميع المشاريع',
    'gallery_title'=>'معرض التأثير',
    'gallery_sub'=>'لحظات حقيقية. أرواح تتغير.',
    'see_more'=>'عرض المزيد من الصور',
    'donate_title'=>'تبرع واصنع فرقًا',
    'raised'=>'تم جمع','goal'=>'الهدف',
    'logout'=>'تسجيل الخروج','login'=>'تسجيل الدخول','register'=>'التسجيل',
    'guest'=>'زائر','welcome'=>'مرحباً',
    'stats_families'=>'الأسر المساعدة','stats_raised'=>'التبرعات المجمعة',
    'stats_projects'=>'المشاريع المنجزة','stats_donors'=>'المتبرعون حول العالم',
    'footer_desc'=>'مبادرة غير ربحية مكرسة لرفع مستوى المعيشة في بنغلاديش.',
    'quick_links'=>'روابط سريعة','our_projects'=>'مشاريعنا',
    'all_rights'=>'جميع الحقوق محفوظة.',
    'select_lang'=>'اللغة',
  ],
];

function t(string $key): string {
    global $TRANSLATIONS, $LANG;
    return $TRANSLATIONS[$LANG][$key] ?? $TRANSLATIONS['en'][$key] ?? $key;
}
