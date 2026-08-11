<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            [
                'name'  => 'Kepala Lab',
                'level' => 1,
            ],
            [
                'name'  => 'Peneliti',
                'level' => 2,
            ],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['name'  => $position['name']], // Kunci pengecekan berdasarkan nama
                ['level' => $position['level']] // Tingkat hirarki
            );
        }
    }
}