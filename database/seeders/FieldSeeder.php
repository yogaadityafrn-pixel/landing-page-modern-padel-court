<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Field; // Mengimpor model Field agar bisa dipakai

class FieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data Contoh Lapangan Padel 1
        Field::create([
            'name' => 'Padel Court Pro A (Indoor)',
            'price_per_hour' => 150000,
            'field_type' => 'Indoor',
            'description' => 'Lapangan padel indoor dengan karpet standar internasional, lampu LED terang, dan full AC ruangan.',
        ]);

        // Data Contoh Lapangan Padel 2
        Field::create([
            'name' => 'Padel Court Arena B (Outdoor)',
            'price_per_hour' => 120000,
            'field_type' => 'Outdoor',
            'description' => 'Lapangan padel outdoor dengan pemandangan terbuka, cocok untuk main sore atau malam hari. Sudah termasuk free sewa raket.',
        ]);
    }
}