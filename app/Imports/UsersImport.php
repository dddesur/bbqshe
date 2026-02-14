<?php

namespace App\Imports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class UsersImport implements ToModel
{
    public function model(array $row)
    {
        if (empty($row[0])) {
            return null;
        }

        // Handle Tanggal Lahir (Password)
        $tglLahir = $row[2];
        if (is_numeric($tglLahir)) {
            $tglLahir = Date::excelToDateTimeObject($tglLahir)->format('d-m-Y');
        }

        /**
         * GENERATE KODE ANONIM
         * Kita buat kode unik dari 5 karakter pertama MD5 NIK.
         */
        $anonim = 'SAVORIAN-' . strtoupper(substr(md5($row[0]), 0, 5));

        return new User([
            'nik'            => $row[0],
            'name'           => $row[1],      // Nama asli dari Excel (Kolom B)
            'anonymous_code' => $anonim,      // Otomatis terisi ke tabel anonymous_code
            'password'       => Hash::make($tglLahir),
            'role'           => 'employee',
            'points'         => 0,
        ]);
    }
}