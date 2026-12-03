<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    public function create(Request $request)
    {
        $participants = Participant::orderBy('name')->get();

        // Status course adalah draft|open|closed. Yang bisa didaftarkan hanya "open".
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request, EnrollmentService $service)
    {
        $data = $request->validate(
            [
                'participant_id' => ['required', 'exists:participants,id'],
                'course_id'      => ['required', 'exists:courses,id'],
            ],
            [
                'participant_id.required' => 'Participant wajib dipilih.',
                'participant_id.exists'   => 'Participant tidak ditemukan.',
                'course_id.required'      => 'Course wajib dipilih.',
                'course_id.exists'        => 'Course tidak ditemukan.',
            ]
        );

        // Cek open / kuota / duplikasi dilakukan di service (sama dengan form publik).
        $service->enroll(
            Participant::findOrFail($data['participant_id']),
            Course::findOrFail($data['course_id']),
        );

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }
}
