<?php

namespace App\Http\Controllers;

class CourseController extends Controller
{
    private function courses(): array
    {
        return [
            1 => [
                'id' => 1, 'title' => 'أساسيات HTML وCSS', 'category' => 'web',
                'hours' => 12, 'price' => 35, 'level' => 'مبتدئ',
                'description' => 'إنشاء صفحة ويب تتناسب مع حجم الشاشة.',
            ],
            2 => [
                'id' => 2, 'title' => 'تصميم الواجهات', 'category' => 'design',
                'hours' => 16, 'price' => 60, 'level' => 'مبتدئ',
                'description' => 'تصميم واجهة تطبيق باستخدام Figma.',
            ],
            3 => [
                'id' => 3, 'title' => 'Flutter', 'category' => 'mobile',
                'hours' => 24, 'price' => 85, 'level' => 'متوسط',
                'description' => 'إنشاء تطبيق بسيط لحساب المصروفات.',
            ],
            4 => [
                'id' => 4, 'title' => 'Laravel', 'category' => 'web',
                'hours' => 18, 'price' => 45, 'level' => 'متوسط',
                'description' => 'إنشاء موقع باستخدام المسارات والمتحكمات وBlade.',
            ],
            5 => [
                'id' => 5, 'title' => 'أساسيات التصميم', 'category' => 'design',
                'hours' => 10, 'price' => 40, 'level' => 'مبتدئ',
                'description' => 'اختيار الألوان والخطوط المناسبة للتصميم.',
            ],
            6 => [
                'id' => 6, 'title' => 'Kotlin', 'category' => 'mobile',
                'hours' => 20, 'price' => 70, 'level' => 'متوسط',
                'description' => 'إنشاء تطبيق أندرويد لتنظيم المهام.',
            ],
        ];
    }

    public function index()
    {
        return view('courses.index', ['courses' => $this->courses(), 'category' => null]);
    }

    public function category(string $name)
    {
        $courses = [];

        foreach ($this->courses() as $course) {
            if ($course['category'] === $name) {
                $courses[] = $course;
            }
        }

        return view('courses.index', ['courses' => $courses, 'category' => $name]);
    }

    public function show(string $course)
    {
        $courses = $this->courses();

        if (!isset($courses[$course])) {
            abort(404);
        }

        return view('courses.show', ['course' => $courses[$course]]);
    }
}
