<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan foto Participant (disk "participants" -> public/uploads/participants).
 * Nama file dibuat acak (UUID) supaya foto baru tidak bentrok dengan cache foto lama.
 */
class ParticipantPhoto
{
    public static function store(UploadedFile $file): string
    {
        $name = Str::uuid()->toString().'.'.$file->extension();
        Storage::disk('participants')->putFileAs('', $file, $name);

        return $name;
    }

    public static function delete(?string $name): void
    {
        if ($name) {
            Storage::disk('participants')->delete($name);
        }
    }
}
