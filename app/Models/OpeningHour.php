<?php

namespace App\Models;

use Database\Factories\OpeningHourFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['day_of_week', 'open_time', 'close_time', 'is_closed'])]
class OpeningHour extends Model
{
    /** @use HasFactory<OpeningHourFactory> */
    use HasFactory;

    /**
     * Indonesian day names keyed by Carbon's dayOfWeek value.
     *
     * @var array<int, string>
     */
    public const DAY_NAMES = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    public function dayName(): string
    {
        return self::DAY_NAMES[$this->day_of_week] ?? '';
    }

    public function openLabel(): string
    {
        return $this->formatTime($this->open_time);
    }

    public function closeLabel(): string
    {
        return $this->formatTime($this->close_time);
    }

    private function formatTime(?string $time): string
    {
        if (blank($time)) {
            return '—';
        }

        [$hour, $minute] = explode(':', $time);

        return "{$hour}.{$minute}";
    }
}
