<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Akun staff awal (password disimpan sebagai hash bcrypt):
     *   Admin    -> admin    / Admin#12345
     *   Operator -> operator / Operator#12345
     */
    public function run(): void
    {
        $accounts = [
            [
                'email'    => 'admin@kursusku.test',
                'name'     => 'Administrator KursusKu',
                'username' => 'admin',
                'password' => 'Admin#12345',
                'role'     => 'admin',
                'jabatan'  => 'Administrator Sistem',
            ],
            [
                'email'    => 'operator@kursusku.test',
                'name'     => 'Operator KursusKu',
                'username' => 'operator',
                'password' => 'Operator#12345',
                'role'     => 'operator',
                'jabatan'  => 'Operator Pendaftaran',
            ],
        ];

        foreach ($accounts as $a) {
            $user = User::firstOrNew(['email' => $a['email']]);

            $user->forceFill([
                'name'     => $a['name'],
                'username' => $a['username'],
                'password' => Hash::make($a['password']),
                'role'     => $a['role'],
                'status'   => 'aktif',
                'jabatan'  => $a['jabatan'],
                'instansi' => 'KursusKu',
            ])->save();
        }
    }
}
