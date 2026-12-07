<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        Admin::firstOrCreate(['admin_email' => 'admin@example.test'], [
            'admin_password' => Hash::make('Lab10Demo!2026'),
            'admin_name' => 'Quản trị viên Lab 10',
            'admin_phone' => '0900000010',
        ]);
    }
}
