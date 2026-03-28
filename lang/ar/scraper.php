<?php

return [

    'meta' => [
        'title' => 'YouTube Course Scraper',
    ],

    'nav' => [
        'brand' => 'YouTube Course Scraper',
        'language_label' => 'اللغة',
        'lang_en' => 'English',
        'lang_ar' => 'العربية',
    ],

    'hero' => [
        'title' => 'جمع الدورات التعليمية من يوتيوب',
        'lead' => 'أدخل التصنيفات (سطر لكل تصنيف) ثم ابدأ الجمع.',
    ],

    'alert' => [
        'close' => 'إغلاق',
        'error_title' => 'تعذّر إرسال الطلب',
    ],

    'queue' => [
        'note_title' => 'تذكير تشغيل الطابور',
        'note_before' => 'في مجلد المشروع نفّذ',
        'note_after' => 'ثم حدّث الصفحة بعد انتهاء المهمة.',
    ],

    'form' => [
        'categories' => 'التصنيفات',
        'placeholder' => "Marketing\nProgramming\nGraphic Design",
        'help' => 'سطر واحد = تصنيف واحد. لا تفصل بفواصل على نفس السطر. احذف الأسطر الفارغة قبل الإرسال.',
        'start' => 'ابدأ الجمع',
        'sending' => 'جاري الإرسال…',
    ],

    'help' => [
        'title' => 'تعليمات التشغيل وتقليل الأخطاء',
        'items' => [
            '<strong>المفاتيح:</strong> عيّن <code>GROQ_API_KEY</code> و <code>YOUTUBE_DATA_API_KEY</code> في <code>.env</code> ثم نفّذ <code>php artisan config:clear</code>.',
            '<strong>المجلد:</strong> شغّل الأوامر من نفس مجلد المشروع الذي يعمل فيه <code>php artisan serve</code>.',
            '<strong>الطابور:</strong> عند <code>QUEUE_CONNECTION=database</code> يجب ترك <code>php artisan queue:work</code> يعملاً أثناء الجمع.',
            '<strong>بدون طابور:</strong> للاختبار السريع استخدم <code>QUEUE_CONNECTION=sync</code> في <code>.env</code> ثم <code>config:clear</code>.',
            '<strong>بعد التنفيذ:</strong> حدّث الصفحة. إن بقيت العدّة 0، راجع <code>storage/logs/laravel.log</code> أو <code>php artisan queue:failed</code>.',
            '<strong>الحدود:</strong> لا تُرسل أكثر من 8 طلبات جمع في الدقيقة (حد معدل).',
        ],
    ],

    'courses' => [
        'title' => 'الدورات المكتشفة',
        'filter_hint' => 'اضغط على التبويبات لتصفية النتائج',
        'all' => 'الكل (:count)',
        'lessons' => ':count دروس',
        'playlist' => 'قائمة تشغيل',
        'empty_title' => 'لا توجد دورات بعد',
        'empty_body' => 'أرسل التصنيفات أعلاه، ثم إن كنت تستخدم طابور قاعدة البيانات تأكد من تشغيل عامل الطابور، وبعدها حدّث الصفحة.',
    ],

    'footer' => [
        'env' => 'البيئة',
    ],

    'flash' => [
        'sync_done' => 'تم تنفيذ جمع الدورات (تنفيذ فوري). حدّث الصفحة إن لم تظهر النتائج بعد.',
    ],

    'validation' => [
        'categories_required' => 'يجب إدخال تصنيف واحد على الأقل (سطر غير فارغ).',
        'too_many_categories' => 'عدد التصنيفات كبير جداً (الحد الأقصى: :max تصنيفاً).',
        'line_too_long' => 'التصنيف في السطر :line يتجاوز :max حرفاً.',
        'groq_missing' => 'GROQ_API_KEY غير معيّن في ملف .env — أنشئ مفتاحاً من console.groq.com ثم نفّذ: php artisan config:clear',
        'groq_prefix' => 'مفتاح Groq يجب أن يبدأ بـ gsk_ — انسخ المفتاح كاملاً من console.groq.com (Keys).',
        'youtube_missing' => 'YOUTUBE_DATA_API_KEY غير معيّن في ملف .env — من Google Cloud → Credentials → Create credentials → API key ثم: php artisan config:clear',
        'youtube_short' => 'مفتاح YouTube يبدو قصيراً جداً — تأكد من نسخ المفتاح كاملاً.',
    ],

];
