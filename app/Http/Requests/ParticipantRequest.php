<?php

namespace App\Http\Requests;

use App\Models\Participant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Dipakai untuk tambah (store) dan ubah (update) Participant oleh staff. */
class ParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // hak akses sudah dijaga middleware role di route
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name'  => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')) ?: null,
        ]);
    }

    public function rules(): array
    {
        $participant = $this->route('participant');
        $ignoreId = $participant instanceof Participant ? $participant->id : $participant;

        return [
            'name'         => ['required', 'string', 'min:3', 'max:100'],
            'email'        => ['required', 'email', 'max:120', Rule::unique('participants', 'email')->ignore($ignoreId)],
            'phone'        => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]*$/'],
            'photo'        => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Nama wajib diisi.',
            'name.min'       => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email ini sudah dipakai participant lain.',
            'phone.regex'    => 'No. HP hanya boleh berisi angka, spasi, tanda + dan -.',
            'photo.image'    => 'Foto harus berupa gambar.',
            'photo.mimes'    => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
