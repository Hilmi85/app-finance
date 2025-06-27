<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('accounts')->insert([
            // Kas dan Bank
            ['id' => 1, 'code' => '1000', 'name' => 'Kas', 'type' => 'asset', 'parent_id' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'code' => '1010', 'name' => 'Bank', 'type' => 'asset', 'parent_id' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],

            // Piutang
            ['id' => 3, 'code' => '1100', 'name' => 'Piutang Usaha', 'type' => 'asset', 'parent_id' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],

            // Pendapatan
            ['id' => 4, 'code' => '4000', 'name' => 'Pendapatan dari Klien', 'type' => 'revenue', 'parent_id' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],

            // Hutang
            ['id' => 5, 'code' => '2000', 'name' => 'Hutang Usaha', 'type' => 'liability', 'parent_id' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],

            // Beban
            ['id' => 6, 'code' => '5000', 'name' => 'Beban Operasional', 'type' => 'expense', 'parent_id' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
