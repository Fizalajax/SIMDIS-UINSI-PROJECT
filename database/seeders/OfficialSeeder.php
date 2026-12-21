<?php

namespace Database\Seeders;

use App\Models\Official;
use Illuminate\Database\Seeder;

class OfficialSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [

            [
                'name' => '-.',
                'position' => 'Dekan',
            ],

            [
                'name' => '-.',
                'position' => 'Wakil Dekan I',
            ],

            [
                'name' => '-.',
                'position' => 'Wakil Dekan II',
            ],

            [
                'name' => '-.',
                'position' => 'Wakil Dekan III',
            ],

        ];

        foreach ($officials as $official) {

            Official::firstOrCreate(
                [
                    'name' => $official['name'],
                    'position' => $official['position'],
                ],
                [
                    'is_active' => true,
                ]
            );

        }
    }
}
