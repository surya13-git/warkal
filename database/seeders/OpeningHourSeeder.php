<?php

namespace Database\Seeders;

use App\Models\OpeningHour;
use Illuminate\Database\Seeder;

class OpeningHourSeeder extends Seeder
{
    /**
     * Seed the weekly opening hours.
     *
     * A close time of 00:00 means the store closes at midnight,
     * not that it stays open for 24 hours.
     */
    public function run(): void
    {
        $schedule = [
            1 => ['08:00:00', '00:00:00'],
            2 => ['08:00:00', '00:00:00'],
            3 => ['08:00:00', '00:00:00'],
            4 => ['08:00:00', '00:00:00'],
            5 => ['08:00:00', '00:00:00'],
            6 => ['08:00:00', '00:00:00'],
            0 => ['13:30:00', '00:00:00'],
        ];

        foreach ($schedule as $dayOfWeek => [$openTime, $closeTime]) {
            OpeningHour::query()->updateOrCreate(
                ['day_of_week' => $dayOfWeek],
                [
                    'open_time' => $openTime,
                    'close_time' => $closeTime,
                    'is_closed' => false,
                ],
            );
        }
    }
}
