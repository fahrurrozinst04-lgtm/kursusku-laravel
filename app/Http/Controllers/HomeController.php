<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        $stats = [
            'total_courses' => Course::count(),
            'open_courses' => Course::where('status', 'open')->count(),
            'total_participants' => Participant::count(),
            'total_enrollments' => Enrollment::count(),
        ];

        // Kursus yang sedang dibuka, diambil dari database (bukan data statis).
        $openCourses = Course::where('status', 'open')
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        return view('home', compact('siteName', 'openCourses', 'stats'));
    }
}
