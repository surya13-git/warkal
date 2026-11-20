<?php

namespace Tests\Feature;

use App\Enums\StoreState;
use App\Models\OpeningHour;
use App\Models\SiteSetting;
use App\Services\StoreStatusService;
use App\Support\StoreStatus;
use Carbon\CarbonImmutable;
use Database\Seeders\OpeningHourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(OpeningHourSeeder::class);
    }

    public function test_store_is_closed_before_opening_on_a_weekday(): void
    {
        $status = $this->statusAt('2026-11-16 07:59:00');

        $this->assertSame(StoreState::Closed, $status->state);
        $this->assertSame('Tutup — buka 08.00', $status->label);
        $this->assertSame('08.00', $status->opensAt);
    }

    public function test_store_opens_exactly_at_opening_time(): void
    {
        $status = $this->statusAt('2026-11-16 08:00:00');

        $this->assertSame(StoreState::Open, $status->state);
        $this->assertSame('Buka — sampai 00.00', $status->label);
        $this->assertSame('00.00', $status->closesAt);
    }

    public function test_store_is_still_open_late_at_night(): void
    {
        $status = $this->statusAt('2026-11-16 23:59:00');

        $this->assertSame(StoreState::Open, $status->state);
    }

    public function test_store_closes_exactly_at_midnight_instead_of_staying_open_24_hours(): void
    {
        $status = $this->statusAt('2026-11-17 00:00:00');

        $this->assertSame(StoreState::Closed, $status->state);
        $this->assertSame('Tutup — buka 08.00', $status->label);
    }

    public function test_sunday_opens_at_half_past_one(): void
    {
        $beforeOpening = $this->statusAt('2026-11-22 13:29:00');
        $atOpening = $this->statusAt('2026-11-22 13:30:00');

        $this->assertSame(StoreState::Closed, $beforeOpening->state);
        $this->assertSame('Tutup — buka 13.30', $beforeOpening->label);
        $this->assertSame(StoreState::Open, $atOpening->state);
    }

    public function test_opening_status_uses_jakarta_timezone(): void
    {
        // 00:59 UTC is 07:59 in Jakarta, before the store opens.
        $status = app(StoreStatusService::class)->current(
            CarbonImmutable::parse('2026-11-16 00:59:00', 'UTC'),
        );

        $this->assertSame(StoreState::Closed, $status->state);
        $this->assertSame('Tutup — buka 08.00', $status->label);
    }

    public function test_temporary_closure_overrides_the_weekly_schedule(): void
    {
        SiteSetting::put(SiteSetting::IS_TEMPORARILY_CLOSED, '1');
        SiteSetting::put(SiteSetting::CLOSED_NOTE, 'libur nasional');

        $status = $this->statusAt('2026-11-16 10:00:00');

        $this->assertSame(StoreState::TemporarilyClosed, $status->state);
        $this->assertSame('Tutup sementara — libur nasional', $status->label);
    }

    public function test_overnight_schedule_stays_open_after_midnight(): void
    {
        OpeningHour::query()->delete();

        OpeningHour::query()->create([
            'day_of_week' => 1,
            'open_time' => '18:00:00',
            'close_time' => '02:00:00',
            'is_closed' => false,
        ]);

        $status = $this->statusAt('2026-11-17 01:00:00');

        $this->assertSame(StoreState::Open, $status->state);
        $this->assertSame('Buka — sampai 02.00', $status->label);
    }

    public function test_next_opening_is_shown_with_the_day_name_when_not_tomorrow(): void
    {
        OpeningHour::query()->delete();

        OpeningHour::query()->create([
            'day_of_week' => 1,
            'open_time' => '18:00:00',
            'close_time' => '02:00:00',
            'is_closed' => false,
        ]);

        $status = $this->statusAt('2026-11-17 03:00:00');

        $this->assertSame(StoreState::Closed, $status->state);
        $this->assertSame('Tutup — buka Senin 18.00', $status->label);
    }

    public function test_store_reports_closed_when_there_are_no_schedules(): void
    {
        OpeningHour::query()->delete();

        $status = $this->statusAt('2026-11-16 10:00:00');

        $this->assertSame(StoreState::Closed, $status->state);
        $this->assertSame('Tutup', $status->label);
    }

    private function statusAt(string $dateTime): StoreStatus
    {
        return app(StoreStatusService::class)->current(
            CarbonImmutable::parse($dateTime, 'Asia/Jakarta'),
        );
    }
}
