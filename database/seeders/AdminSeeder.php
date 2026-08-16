<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Admin User
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@rtrw.local'],
            [
                'name' => 'Admin RT/RW',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // Seed Sample Items
        $items = [
            [
                'name' => 'Tenda Hajatan Besar 4x6m',
                'code' => 'INV-TND-001',
                'category' => 'Tenda & Kursi',
                'total_stock' => 3,
                'available_stock' => 3,
                'condition_good' => 3,
                'condition_damaged_light' => 0,
                'condition_damaged_heavy' => 0,
                'storage_location' => 'Gudang Balai Warga',
                'notes' => 'Tenda besi dengan terpal biru tebal.',
            ],
            [
                'name' => 'Kursi Lipat Chitose',
                'code' => 'INV-KRS-002',
                'category' => 'Tenda & Kursi',
                'total_stock' => 100,
                'available_stock' => 90, // 10 dipinjam
                'condition_good' => 95,
                'condition_damaged_light' => 5,
                'condition_damaged_heavy' => 0,
                'storage_location' => 'Gudang Balai Warga',
                'notes' => 'Kursi lipat warna merah.',
            ],
            [
                'name' => 'Sound System Portable 15 Inch',
                'code' => 'INV-SND-003',
                'category' => 'Elektronik',
                'total_stock' => 2,
                'available_stock' => 1, // 1 dipinjam
                'condition_good' => 2,
                'condition_damaged_light' => 0,
                'condition_damaged_heavy' => 0,
                'storage_location' => 'Pos Satpam Utama',
                'notes' => 'Termasuk 2 wireless microphone.',
            ],
            [
                'name' => 'Meja Lipat Kayu',
                'code' => 'INV-MJA-004',
                'category' => 'Tenda & Kursi',
                'total_stock' => 10,
                'available_stock' => 10,
                'condition_good' => 8,
                'condition_damaged_light' => 2,
                'condition_damaged_heavy' => 0,
                'storage_location' => 'Gudang Balai Warga',
                'notes' => 'Meja lipat kayu ukuran 120x60cm.',
            ],
        ];

        foreach ($items as $itemData) {
            $item = \App\Models\Item::updateOrCreate(['code' => $itemData['code']], $itemData);

            // Create some sample borrowings
            if ($item->code === 'INV-KRS-002') {
                \App\Models\Borrowing::create([
                    'borrower_name' => 'Budi Santoso',
                    'borrower_phone' => '081234567890',
                    'borrower_rt_rw' => 'RT 02 / RW 05',
                    'item_id' => $item->id,
                    'quantity' => 10,
                    'borrow_date' => now()->subDays(2)->format('Y-m-d'),
                    'return_date_plan' => now()->addDays(2)->format('Y-m-d'),
                    'status' => 'approved',
                    'notes' => 'Dipinjam untuk acara tasyakuran keluarga.',
                ]);
            }

            if ($item->code === 'INV-SND-003') {
                \App\Models\Borrowing::create([
                    'borrower_name' => 'Siti Aminah',
                    'borrower_phone' => '087788990011',
                    'borrower_rt_rw' => 'RT 04 / RW 05',
                    'item_id' => $item->id,
                    'quantity' => 1,
                    'borrow_date' => now()->subDays(1)->format('Y-m-d'),
                    'return_date_plan' => now()->addDays(1)->format('Y-m-d'),
                    'status' => 'pending',
                    'notes' => 'Dipinjam untuk arisan warga.',
                ]);
            }
        }
    }
}
