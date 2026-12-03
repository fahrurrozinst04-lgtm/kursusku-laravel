<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Aturan pendaftaran course yang dipakai bersama oleh form staff dan form publik Visitor.
 * Semua pelanggaran dilempar sebagai ValidationException pada field "course_id".
 */
class EnrollmentService
{
    /**
     * Daftarkan participant yang sudah ada ke sebuah course.
     * Syarat: course open, kuota belum penuh, belum pernah mendaftar di course yang sama.
     */
    public function enroll(Participant $participant, Course $course): Enrollment
    {
        return DB::transaction(function () use ($participant, $course) {
            $course = Course::whereKey($course->getKey())->lockForUpdate()->firstOrFail();

            $this->assertAvailable($course);

            if (Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $course->id)->exists()) {
                $this->fail('Participant ini sudah terdaftar pada course tersebut.');
            }

            try {
                return Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);
            } catch (UniqueConstraintViolationException) {
                // Perlindungan terakhir bila dua request masuk bersamaan (unique index DB).
                $this->fail('Participant ini sudah terdaftar pada course tersebut.');
            }
        });
    }

    /**
     * Pendaftaran publik Visitor.
     * - email baru  -> Participant baru dibuat
     * - email lama  -> Participant lama dipakai (nama/HP/foto lama TIDAK ditimpa oleh visitor)
     * Semua dalam satu transaksi: bila course ditolak, tidak ada Participant yatim yang tertinggal.
     *
     * @return array{0: Participant, 1: bool, 2: Enrollment} [participant, baru dibuat?, enrollment]
     */
    public function registerVisitor(Course $course, string $name, string $email, ?string $phone): array
    {
        return DB::transaction(function () use ($course, $name, $email, $phone) {
            $participant = Participant::where('email', $email)->first();
            $created = false;

            if (! $participant) {
                $participant = Participant::create([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                ]);
                $created = true;
            }

            $enrollment = $this->enroll($participant, $course);

            return [$participant, $created, $enrollment];
        });
    }

    private function assertAvailable(Course $course): void
    {
        if ($course->status === 'closed') {
            $this->fail('Pendaftaran course ini sudah ditutup (closed).');
        }

        if ($course->status !== 'open') {
            $this->fail('Course ini belum dibuka untuk pendaftaran.');
        }

        if ($course->isFull()) {
            $this->fail('Kuota course ini sudah penuh.');
        }
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['course_id' => $message]);
    }
}
