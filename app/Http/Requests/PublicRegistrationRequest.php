<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi SERVER untuk form pendaftaran publik Visitor.
 * (Atribut HTML required hanyalah bantuan tampilan, bukan pengaman.)
 */
class PublicRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // publik, tanpa login
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            // Email dinormalkan agar "Budi@Mail.com" dan "budi@mail.com" dianggap satu participant.
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'name'      => ['required', 'string', 'min:3', 'max:100'],
            'email'     => ['required', 'email', 'max:120'],
            'phone'     => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]*$/'],
            'photo'     => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.integer'  => 'Course tidak valid.',
            'course_id.exists'   => 'Course tidak ditemukan.',
            'name.required'      => 'Nama wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'name.max'           => 'Nama maksimal 100 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.max'          => 'Email maksimal 120 karakter.',
            'phone.max'          => 'No. HP maksimal 20 karakter.',
            'phone.regex'        => 'No. HP hanya boleh berisi angka, spasi, tanda + dan -.',
            'photo.file'         => 'Foto harus berupa berkas.',
            'photo.image'        => 'Foto harus berupa gambar.',
            'photo.mimes'        => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded'     => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
