<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DepartmentUserSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nik' => '201', 'name' => 'PIC AG', 'email' => 'ag@bbqshe.com'],
            ['nik' => '202', 'name' => 'PIC Engineering', 'email' => 'eng@bbqshe.com'],
            ['nik' => '203', 'name' => 'PIC HRGS', 'email' => 'hrgs@bbqshe.com'],
            ['nik' => '204', 'name' => 'PIC PRODUKSI', 'email' => 'prod@bbqshe.com'],
            ['nik' => '205', 'name' => 'PIC QA', 'email' => 'qa@bbqshe.com'],
            ['nik' => '206', 'name' => 'PIC Warehouse', 'email' => 'wh@bbqshe.com'],
            ['nik' => '207', 'name' => 'PIC Manajemen', 'email' => 'manajemen@bbqshe.com'],
        ];

        foreach ($data as $item) {
            User::updateOrCreate(
                ['nik' => $item['nik']],
                [
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'password' => Hash::make('dept123'),
                    'role' => 'department', 
                    'points' => 0,
                    'anonymous_code' => 'DEPT-' . $item['nik']
                ]
            );
        }
    }
}