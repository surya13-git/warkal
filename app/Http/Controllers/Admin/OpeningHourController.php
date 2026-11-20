<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OpeningHourRequest;
use App\Models\OpeningHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OpeningHourController extends Controller
{
    /**
     * Days ordered Monday through Sunday for the admin form.
     *
     * @var array<int, int>
     */
    private const DISPLAY_ORDER = [1, 2, 3, 4, 5, 6, 0];

    public function edit(): View
    {
        $existing = OpeningHour::query()->get()->keyBy('day_of_week');

        $hours = collect(self::DISPLAY_ORDER)->map(
            fn (int $day): OpeningHour => $existing->get($day) ?? new OpeningHour([
                'day_of_week' => $day,
                'open_time' => '08:00:00',
                'close_time' => '00:00:00',
                'is_closed' => false,
            ]),
        );

        return view('admin.hours.edit', [
            'hours' => $hours,
        ]);
    }

    public function update(OpeningHourRequest $request): RedirectResponse
    {
        /** @var array<int, array<string, mixed>> $days */
        $days = $request->validated('days');

        foreach ($days as $dayOfWeek => $day) {
            $isClosed = filter_var($day['is_closed'] ?? false, FILTER_VALIDATE_BOOLEAN);

            OpeningHour::query()->updateOrCreate(
                ['day_of_week' => (int) $dayOfWeek],
                [
                    'open_time' => $isClosed ? null : $this->normalizeTime($day['open_time'] ?? null),
                    'close_time' => $isClosed ? null : $this->normalizeTime($day['close_time'] ?? null),
                    'is_closed' => $isClosed,
                ],
            );
        }

        return redirect()
            ->route('admin.hours.edit')
            ->with('status', 'Jam buka berhasil diperbarui.');
    }

    private function normalizeTime(?string $time): ?string
    {
        if (blank($time)) {
            return null;
        }

        return strlen($time) === 5 ? $time.':00' : $time;
    }
}
