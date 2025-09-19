<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institution;
use Illuminate\Support\Str;

class InstitutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $institutions = [
            [
                'name' => 'LPPTKA BKPRMI Makassar',
                'address' => 'Jl. Contoh No. 123, Makassar',
                'phone' => '081234567890',
                'email' => 'lpptka@bkprmi-makassar.com',
                'status' => 'active',
                'description' => 'Lembaga Pembinaan dan Pengembangan TK Al-Qur’an BKPRMI Makassar.',
            ],
            [
                'name' => 'TPA Al-Hikmah',
                'address' => 'Jl. Pendidikan No. 45, Makassar',
                'phone' => '081298765432',
                'email' => 'tpa.alhikmah@bkprmi-makassar.com',
                'status' => 'active',
                'description' => 'Taman Pendidikan Al-Qur’an Al-Hikmah Makassar.',
            ],
            [
                'name' => 'TPA Nurul Iman',
                'address' => 'Jl. Masjid Raya No. 10, Makassar',
                'phone' => '081212345678',
                'email' => 'tpa.nuruliman@bkprmi-makassar.com',
                'status' => 'inactive',
                'description' => 'Taman Pendidikan Al-Qur’an Nurul Iman Makassar.',
            ],
        ];

        // Ambil user admin yang sudah ada
        $adminId = 1;
        $admin = \App\Models\User::where('email', 'admin@lpptka.id')->first();
        if ($admin) {
            $adminId = $admin->id;
        }

        foreach ($institutions as $data) {
            $data['user_id'] = $adminId;
            Institution::create($data);
        }
    }
}
