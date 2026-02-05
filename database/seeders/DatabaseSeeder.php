<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@sekolah.com'],
            [
                'name' => 'Super Admin',
                'username' => 'admin_utama_krawang',
                'role' => 'superadmin',
                'password' => Hash::make('P@ssw0rd_Absen_2026!'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'osis@sekolah.com'],
            [
                'name' => 'Admin OSIS',
                'username' => 'osis_petugas_qr',
                'role' => 'admin',
                'password' => Hash::make('Q3_P3tug4s_2026#'),
            ]
        );

        // Create a dummy student with QR code generation
        $nis = '12345';
        $qrPath = 'qrcodes/' . $nis . '.svg';

        // Ensure qrcodes directory exists
        if (!file_exists(public_path('qrcodes'))) {
            mkdir(public_path('qrcodes'), 0777, true);
        }

        // Generate the QR code file
        QrCode::format('svg')->size(300)->generate($nis, public_path($qrPath));

        Student::updateOrCreate(
            ['nis' => $nis],
            [
                'name' => 'Budi Santoso',
                'class' => 'XII Ikhwan',
                'qr_code_path' => $qrPath,
            ]
        );
    }
}
