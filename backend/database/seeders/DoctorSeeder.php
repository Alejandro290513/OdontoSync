<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'doctor@clinica.com'],
            [
                'name' => 'Dr. Nombre del Odontólogo',
                'telefono' => '3001234567',
                'password' => Hash::make('AdminSeguro2026!'),
                'rol' => 'doctor',
            ]
        );
    }
}