<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $income = ['Uang Saku', 'Gaji', 'Bonus', 'Lainnya'];
        $expense = ['Makanan & Minuman', 'Transportasi', 'Belanja', 'Tagihan', 'Hiburan', 'Pendidikan', 'Kesehatan', 'Lainnya'];

        foreach ($income as $name) {
            Category::firstOrCreate(['name' => $name, 'type' => 'income']);
        }
        foreach ($expense as $name) {
            Category::firstOrCreate(['name' => $name, 'type' => 'expense']);
        }

        if (Transaction::exists()) {
            return;
        }

        // Data contoh agar dashboard langsung terisi
        $find = fn (string $name, string $type) => Category::where('name', $name)->where('type', $type)->value('id');

        $samples = [
            ['Uang Saku', 'income', 'Uang saku bulanan', 1500000, 0],
            ['Makanan & Minuman', 'expense', 'Makan siang kantin', 18000, 1],
            ['Transportasi', 'expense', 'Ongkos angkot', 12000, 1],
            ['Pendidikan', 'expense', 'Fotokopi modul praktikum', 25000, 2],
            ['Hiburan', 'expense', 'Nonton bioskop', 50000, 3],
            ['Tagihan', 'expense', 'Paket data internet', 75000, 4],
        ];

        foreach ($samples as [$cat, $type, $title, $amount, $daysAgo]) {
            Transaction::create([
                'category_id' => $find($cat, $type),
                'title' => $title,
                'amount' => $amount,
                'transaction_date' => now()->subDays($daysAgo)->toDateString(),
            ]);
        }
    }
}
