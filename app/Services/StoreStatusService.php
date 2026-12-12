<?php

namespace App\Services;

use App\Enums\StoreState;
use App\Models\OpeningHour;
use App\Models\SiteSetting;
use App\Support\StoreStatus;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Support\Collection;

final class StoreStatusService
{
    public const CLOSED_ORDER_MESSAGE = 'Mohon maaf toko sudah tutup, silakan pesan kembali nanti.';

    /**
     * Resolve the current opening status of the store.
     */
    public function current(?DateTimeInterface $now = null): StoreStatus
    {
        $timezone = (string) config('app.timezone');

        $now = $now
            ? CarbonImmutable::instance($now)->setTimezone($timezone)
            : CarbonImmutable::now($timezone);

        if (SiteSetting::isTemporarilyClosed()) {
            $note = SiteSetting::get(SiteSetting::CLOSED_NOTE);

            return new StoreStatus(
                StoreState::TemporarilyClosed,
                filled($note) ? "Tutup sementara — {$note}" : 'Tutup sementara',
            );
        }

        $schedules = OpeningHour::query()
            ->where('is_closed', false)
            ->whereNotNull('open_time')
            ->whereNotNull('close_time')
            ->get();

        $closesAt = $this->closingTime($now, $schedules);

        if ($closesAt instanceof CarbonImmutable) {
            return new StoreStatus(
                StoreState::Open,
                'Buka — sampai '.$closesAt->format('H.i'),
                closesAt: $closesAt->format('H.i'),
            );
        }

        $nextOpening = $this->nextOpening($now, $schedules);

        if ($nextOpening === null) {
            return new StoreStatus(StoreState::Closed, 'Tutup');
        }

        [$opensAt, $daysAhead] = $nextOpening;

        $prefix = match ($daysAhead) {
            0 => 'buka',
            1 => 'buka besok',
            default => 'buka '.$opensAt->locale('id')->translatedFormat('l'),
        };

        return new StoreStatus(
            StoreState::Closed,
            "Tutup — {$prefix} {$opensAt->format('H.i')}",
            opensAt: $opensAt->format('H.i'),
        );
    }

    /**
     * Find the closing time of the interval currently in progress, if any.
     *
     * @param  Collection<int, OpeningHour>  $schedules
     */
    private function closingTime(CarbonImmutable $now, Collection $schedules): ?CarbonImmutable
    {
        foreach ($schedules as $schedule) {
            foreach ([1, 0] as $daysAgo) {
                $date = $now->startOfDay()->subDays($daysAgo);

                if ($date->dayOfWeek !== $schedule->day_of_week) {
                    continue;
                }

                $opensAt = $date->setTimeFromTimeString((string) $schedule->open_time);
                $closesAt = $this->resolveCloseTime($date, (string) $schedule->close_time, $opensAt);

                if ($now->greaterThanOrEqualTo($opensAt) && $now->lessThan($closesAt)) {
                    return $closesAt;
                }
            }
        }

        return null;
    }

    /**
     * Resolve a close time into an absolute moment, handling midnight and overnight schedules.
     */
    private function resolveCloseTime(CarbonImmutable $date, string $closeTime, CarbonImmutable $opensAt): CarbonImmutable
    {
        if (in_array($closeTime, ['00:00:00', '24:00:00'], true)) {
            return $date->addDay()->startOfDay();
        }

        $closesAt = $date->setTimeFromTimeString($closeTime);

        return $closesAt->lessThanOrEqualTo($opensAt) ? $closesAt->addDay() : $closesAt;
    }

    /**
     * Find the next moment the store opens within the coming week.
     *
     * @param  Collection<int, OpeningHour>  $schedules
     * @return array{0: CarbonImmutable, 1: int}|null
     */
    private function nextOpening(CarbonImmutable $now, Collection $schedules): ?array
    {
        $byDay = $schedules->keyBy('day_of_week');

        for ($daysAhead = 0; $daysAhead <= 7; $daysAhead++) {
            $date = $now->startOfDay()->addDays($daysAhead);
            $schedule = $byDay->get($date->dayOfWeek);

            if ($schedule === null) {
                continue;
            }

            $opensAt = $date->setTimeFromTimeString((string) $schedule->open_time);

            if ($opensAt->lessThanOrEqualTo($now)) {
                continue;
            }

            return [$opensAt, $daysAhead];
        }

        return null;
    }
}
