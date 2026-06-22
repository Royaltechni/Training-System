<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\School;
use App\Models\Course;
use App\Models\Video;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Dynamic Permissions
        $defaultPermissions = [
            // Trainer Permissions
            ['role' => 'trainer', 'permission_name' => 'upload_videos', 'is_enabled' => true],
            ['role' => 'trainer', 'permission_name' => 'create_courses', 'is_enabled' => true],
            ['role' => 'trainer', 'permission_name' => 'create_quizzes', 'is_enabled' => true],

            // School Admin Permissions
            ['role' => 'school_admin', 'permission_name' => 'view_teachers', 'is_enabled' => true],
            ['role' => 'school_admin', 'permission_name' => 'track_progress', 'is_enabled' => true],
            ['role' => 'school_admin', 'permission_name' => 'download_certificates', 'is_enabled' => true],

            // Teacher Permissions
            ['role' => 'teacher', 'permission_name' => 'watch_videos', 'is_enabled' => true],
            ['role' => 'teacher', 'permission_name' => 'take_quizzes', 'is_enabled' => true],
            ['role' => 'teacher', 'permission_name' => 'view_certificates', 'is_enabled' => true],
        ];

        foreach ($defaultPermissions as $perm) {
            Permission::create($perm);
        }

        // 2. Seed Schools
        $school1 = School::create([
            'name' => 'مدرسة التميز النموذجية للبنين',
            'email' => 'excellence@schools.gov.sa',
        ]);

        $school2 = School::create([
            'name' => 'مدرسة المعرفة الأهلية للبنات',
            'email' => 'knowledge@schools.gov.sa',
        ]);

        // 3. Seed Users
        // Super Admin
        User::create([
            'name' => 'أحمد المدير العام (Super Admin)',
            'email' => 'admin@platform.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Trainers
        $trainer1 = User::create([
            'name' => 'د. خالد الحربي (Trainer)',
            'email' => 'trainer1@platform.com',
            'password' => Hash::make('password'),
            'role' => 'trainer',
        ]);

        $trainer2 = User::create([
            'name' => 'م. سارة المهتدي (Trainer)',
            'email' => 'trainer2@platform.com',
            'password' => Hash::make('password'),
            'role' => 'trainer',
        ]);

        // School Admins
        User::create([
            'name' => 'أ. عبد الرحمن السديري (مدير التميز)',
            'email' => 'school1@platform.com',
            'password' => Hash::make('password'),
            'role' => 'school_admin',
            'school_id' => $school1->id,
        ]);

        User::create([
            'name' => 'أ. فاطمة الرويلي (مديرة المعرفة)',
            'email' => 'school2@platform.com',
            'password' => Hash::make('password'),
            'role' => 'school_admin',
            'school_id' => $school2->id,
        ]);

        // Teachers (School 1)
        $teacher1 = User::create([
            'name' => 'يوسف العلي (معلم بالتميز)',
            'email' => 'teacher1@platform.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'school_id' => $school1->id,
        ]);

        $teacher2 = User::create([
            'name' => 'محمد القحطاني (معلم بالتميز)',
            'email' => 'teacher2@platform.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'school_id' => $school1->id,
        ]);

        // Teacher (School 2)
        $teacher3 = User::create([
            'name' => 'منى الشمري (معلمة بالمعرفة)',
            'email' => 'teacher3@platform.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'school_id' => $school2->id,
        ]);

        // 4. Seed Courses
        $course1 = Course::create([
            'title' => 'البرمجة بلغة PHP الحديثة ومفاهيم الـ OOP',
            'description' => 'دورة متكاملة تأخذك من الصفر للاحتراف في لغة PHP، مع شرح تفصيلي لمفاهيم البرمجة كائنية التوجه وكيفية تطبيقها عملياً.',
            'details' => "ستتعلم في هذه الدورة:\n- البنية الأساسية للغة PHP والتعامل مع المتغيرات والدوال.\n- مفاهيم البرمجة كائنية التوجه (Classes, Objects, Inheritance, Interfaces).\n- ربط قواعد البيانات ومعالجة المدخلات بأمان.\n- مفاهيم الحماية والأمان وتأمين الكود.",
            'duration_hours' => 12,
            'trainer_id' => $trainer1->id,
            'image_path' => null,
        ]);

        $course2 = Course::create([
            'title' => 'أساسيات تصميم واجهات المستخدم بالـ Tailwind CSS',
            'description' => 'تعلم كيفية بناء واجهات مستخدم مذهلة وسريعة الاستجابة باستخدام إطار العمل Tailwind CSS بدون كتابة أكواد CSS معقدة.',
            'details' => "المحتوى التدريبي:\n- إعداد بيئة العمل واستخدام الـ Utility Classes.\n- تصميم شبكات العرض والتخطيط المتجاوب (Grid & Flexbox).\n- تهيئة الألوان والخطوط والظلال والحواف الفاخرة.\n- بناء واجهات مخصصة مثل شريط التنقل والبطاقات ولوحات التحكم.",
            'duration_hours' => 8,
            'trainer_id' => $trainer2->id,
            'image_path' => null,
        ]);

        // 5. Course Permissions (Assign courses to schools)
        // School 1 can access Course 1 and Course 2
        $school1->allowedCourses()->attach([$course1->id, $course2->id]);
        // School 2 can access Course 2 only
        $school2->allowedCourses()->attach([$course2->id]);

        // 6. Seed Videos
        // Course 1 Videos
        Video::create([
            'course_id' => $course1->id,
            'title' => 'المحاضرة 1: مقدمة عامة وإعداد بيئة العمل',
            'video_path' => 'https://www.w3schools.com/html/mov_bbb.mp4',
            'duration_seconds' => 45,
            'sort_order' => 1,
        ]);

        Video::create([
            'course_id' => $course1->id,
            'title' => 'المحاضرة 2: أساسيات اللغة، المتغيرات والشروط',
            'video_path' => 'https://www.w3schools.com/html/movie.mp4',
            'duration_seconds' => 30,
            'sort_order' => 2,
        ]);

        Video::create([
            'course_id' => $course1->id,
            'title' => 'المحاضرة 3: البرمجة كائنية التوجه (OOP Basics)',
            'video_path' => 'https://www.w3schools.com/html/mov_bbb.mp4',
            'duration_seconds' => 55,
            'sort_order' => 3,
        ]);

        // Course 2 Videos
        Video::create([
            'course_id' => $course2->id,
            'title' => 'المحاضرة 1: مقدمة في Tailwind CSS والتثبيت',
            'video_path' => 'https://www.w3schools.com/html/movie.mp4',
            'duration_seconds' => 60,
            'sort_order' => 1,
        ]);

        Video::create([
            'course_id' => $course2->id,
            'title' => 'المحاضرة 2: التصميم المتجاوب وبناء البطاقات الفاخرة',
            'video_path' => 'https://www.w3schools.com/html/mov_bbb.mp4',
            'duration_seconds' => 40,
            'sort_order' => 2,
        ]);

        // 7. Seed Quizzes
        $quiz1 = Quiz::create([
            'course_id' => $course1->id,
            'passing_percentage' => 70,
        ]);

        $quiz2 = Quiz::create([
            'course_id' => $course2->id,
            'passing_percentage' => 70,
        ]);

        // 8. Seed Questions
        // Quiz 1 Questions (PHP Course)
        Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'كيف يتم تعريف المتغيرات في لغة PHP؟',
            'type' => 'multiple_choice',
            'options' => ['$x = 5;', 'let x = 5;', 'var x = 5;', 'int x = 5;'],
            'correct_answer' => '$x = 5;',
        ]);

        Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'تعتبر لغة PHP لغة برمجية تعمل بالكامل في جانب العميل (Client-Side).',
            'type' => 'true_false',
            'options' => ['صح', 'خطأ'],
            'correct_answer' => 'خطأ',
        ]);

        Question::create([
            'quiz_id' => $quiz1->id,
            'question_text' => 'أي من الدوال التالية تستخدم لطباعة نص أو متغير على الشاشة في PHP؟',
            'type' => 'multiple_choice',
            'options' => ['echo', 'print', 'كل من echo و print صحيحان', 'console.log'],
            'correct_answer' => 'كل من echo و print صحيحان',
        ]);

        // Quiz 2 Questions (Tailwind CSS Course)
        Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'ما هو الكلاس المساعد (Utility Class) في Tailwind لتغيير لون الخلفية إلى الأزرق بدرجة 500؟',
            'type' => 'multiple_choice',
            'options' => ['bg-blue-500', 'color-blue-500', 'background-blue', 'text-blue-500'],
            'correct_answer' => 'bg-blue-500',
        ]);

        Question::create([
            'quiz_id' => $quiz2->id,
            'question_text' => 'تدعم مكتبة Tailwind CSS تصميم المواقع التي تدعم اتجاه القراءة من اليمين إلى اليسار (RTL) بشكل مدمج وسهل.',
            'type' => 'true_false',
            'options' => ['صح', 'خطأ'],
            'correct_answer' => 'صح',
        ]);

        // 9. Seed Settings
        \App\Models\Setting::set('logo_path', '/uploads/logo.png');
        \App\Models\Setting::set('theme_colors', [
            'primary' => '#25aae2',
            'primary_hover' => '#1e8cb8',
            'sidebar_bg' => '#0f172a',
            'header_bg' => '#1e293b'
        ]);
        \App\Models\Setting::set('certificate_title_ar', 'شهادة إتمام برنامج تدريبي');
        \App\Models\Setting::set('certificate_title_en', 'Certificate of Course Completion');
        \App\Models\Setting::set('certificate_body_ar', 'تشهد إدارة منصة التدريب والتطوير المستمر بأن المعلم / المعلمة {student_name} التابع لمدرسة {school_name} قد أكمل بنجاح واجتاز كافة المتطلبات المقررة للدورة التدريبية بعنوان {course_name} بمعدل حضور دراسي بلغ {duration_hours} ساعة تدريبية معتمدة.');
        \App\Models\Setting::set('certificate_body_en', 'This is to certify that the teacher {student_name} from {school_name} has successfully completed all academic and practical requirements for the training course titled {course_name} with a duration of {duration_hours} credit hours.');
    }
}
