<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Akun admin awal. Login: admin / Admin#12345
     * Password disimpan sebagai hash bcrypt, bukan teks biasa.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@kursusku.test']);

        $admin->forceFill([
            'name'     => 'Administrator KursusKu',
            'username' => 'admin',
            'password' => Hash::make('Admin#12345'),
            'role'     => 'admin',
            'status'   => 'aktif',
            'jabatan'  => 'Administrator Sistem',
            'instansi' => 'KursusKu',
        ])->save();
    }
}
