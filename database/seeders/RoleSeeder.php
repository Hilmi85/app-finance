<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'admin',
                'description' => 'Administrator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );

        DB::table('roles')->updateOrInsert(
            ['id' => 2],
            [
                'name' => 'staff',
                'description' => 'Staf keuangan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }
}
