<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;

/** Kelola akun Admin / Operator. Seluruh route dijaga middleware role:admin. */
class StaffController extends Controller
{
    public function index()
    {
        $staff = User::whereIn('role', User::ROLES)
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        User::create($data);

        return to_route('staff.index')->with('success', 'Akun staff berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('staff.edit', ['staff' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $rules = $this->rules($user);

        // Admin tidak boleh mengubah role/status akunnya sendiri (mencegah terkunci dari sistem).
        $isSelf = $user->is($request->user());
        if ($isSelf) {
            unset($rules['role'], $rules['status']);
        }

        $data = $request->validate($rules, $this->messages());

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diubah
        }

        $user->fill($data)->save();

        return to_route('staff.index')->with('success', 'Akun staff berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return to_route('staff.index')->with('success', 'Akun staff berhasil dihapus.');
    }

    private function rules(?User $user = null): array
    {
        $password = PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols();

        return [
            'name'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:50', Rule::unique('users', 'username')->ignore($user?->id)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role'     => ['required', Rule::in(User::ROLES)],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif'])],
            'phone'    => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]*$/'],
            'jabatan'  => ['nullable', 'string', 'max:100'],
            'instansi' => ['nullable', 'string', 'max:100'],
            'password' => $user
                ? ['nullable', 'confirmed', $password]
                : ['required', 'confirmed', $password],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.alpha_dash'=> 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.unique'    => 'Username sudah dipakai.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah dipakai.',
            'role.required'      => 'Role wajib dipilih.',
            'role.in'            => 'Role hanya boleh admin atau operator.',
            'status.in'          => 'Status hanya boleh aktif atau nonaktif.',
            'phone.regex'        => 'No. HP hanya boleh berisi angka, spasi, tanda + dan -.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
