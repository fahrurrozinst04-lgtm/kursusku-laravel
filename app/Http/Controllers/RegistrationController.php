<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicRegistrationRequest;
use App\Models\Course;
use App\Services\EnrollmentService;
use App\Support\ParticipantPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Pendaftaran publik Visitor (tanpa login). */
class RegistrationController extends Controller
{
    public function create(Request $request)
    {
        // Course draft tidak ditampilkan. Course closed tetap tampil (berlabel) dan
        // ditolak oleh server bila dipilih, sehingga aturan "closed ditolak" terlihat jelas.
        $courses = Course::whereIn('status', ['open', 'closed'])
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        $selected = old('course_id', $request->query('course'));

        return view('registration.create', compact('courses', 'selected'));
    }

    public function store(PublicRegistrationRequest $request, EnrollmentService $service): RedirectResponse
    {
        $data = $request->validated();
        $course = Course::findOrFail($data['course_id']);

        // Aturan course open / kuota / duplikasi dan "email lama atau baru" ada di service.
        [$participant, $created] = $service->registerVisitor(
            $course,
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
        );

        $note = '';

        if ($request->hasFile('photo')) {
            if ($participant->photo) {
                // Visitor tidak boleh menimpa foto participant lama. Penggantian foto lewat staff.
                $note = ' Foto yang sudah tersimpan tidak diganti; hubungi staff bila ingin menggantinya.';
            } else {
                $participant->update(['photo' => ParticipantPhoto::store($request->file('photo'))]);
            }
        }

        $message = $created
            ? "Pendaftaran berhasil. Peserta baru dibuat dan didaftarkan ke {$course->name}."
            : "Pendaftaran berhasil ke {$course->name}. Email sudah terdaftar sebelumnya, data peserta lama digunakan.";

        return redirect()->route('registration.create')->with('success', $message.$note);
    }
}
