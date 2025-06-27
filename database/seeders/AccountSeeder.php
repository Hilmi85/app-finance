<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    public function run()
    {
        $accounts = [
            ['code' => '1001', 'name' => 'Kas', 'type' => 'asset'],
            ['code' => '1002', 'name' => 'Bank', 'type' => 'asset'],
            ['code' => '1101', 'name' => 'Piutang Usaha', 'type' => 'asset'],
            ['code' => '2001', 'name' => 'Utang Dagang', 'type' => 'liability'],
            ['code' => '3001', 'name' => 'Modal Pemilik', 'type' => 'equity'],
            ['code' => '4001', 'name' => 'Pendapatan Penjualan', 'type' => 'revenue'],
            ['code' => '5001', 'name' => 'Beban Operasional', 'type' => 'expense'],
            ['code' => '5002', 'name' => 'Beban Gaji', 'type' => 'expense'],
        ];

        foreach ($accounts as $acc) {
            Account::create($acc);
        }

            Account::withoutEvents(function () use ($accounts) {
        foreach ($accounts as $acc) {
            Account::create($acc);
        }
    });
    }
}
