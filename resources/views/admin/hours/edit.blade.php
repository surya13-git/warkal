@extends('layouts.admin')

@section('title', 'Jam Buka')
@section('heading', 'Jam buka')
@section('subheading', 'Atur jadwal mingguan. Status buka/tutup dihitung otomatis.')

@section('content')
    <form method="POST" action="{{ route('admin.hours.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="rounded-card border border-line bg-paper">
            <ul class="divide-y divide-line">
                @foreach ($hours as $hour)
                    @php
                        $day = $hour->day_of_week;
                        $isClosed = (bool) old("days.{$day}.is_closed", $hour->is_closed);
                        $openTime = old("days.{$day}.open_time", $hour->open_time ? substr((string) $hour->open_time, 0, 5) : '08:00');
                        $closeTime = old("days.{$day}.close_time", $hour->close_time ? substr((string) $hour->close_time, 0, 5) : '00:00');
                        $rowError = $errors->first("days.{$day}.open_time") ?: $errors->first("days.{$day}.close_time");
                    @endphp

                    <li class="p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <label for="closed-{{ $day }}" class="flex cursor-pointer items-center gap-2">
                                    <input
                                        id="closed-{{ $day }}"
                                        type="checkbox"
                                        name="days[{{ $day }}][is_closed]"
                                        value="1"
                                        @checked($isClosed)
                                        class="size-4 rounded border-line text-terracotta focus:ring-terracotta/30"
                                    >
                                    <span class="text-sm text-muted">Libur</span>
                                </label>

                                <p class="w-20 font-display text-lg leading-none">{{ $hour->dayName() }}</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <div>
                                    <label for="open-{{ $day }}" class="sr-only">Jam buka {{ $hour->dayName() }}</label>
                                    <input
                                        id="open-{{ $day }}"
                                        type="time"
                                        name="days[{{ $day }}][open_time]"
                                        value="{{ $openTime }}"
                                        class="h-11 w-32 rounded-input border border-line bg-cream/60 px-3 text-sm tabular-nums focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
                                    >
                                </div>

                                <span class="text-sm text-muted">&ndash;</span>

                                <div>
                                    <label for="close-{{ $day }}" class="sr-only">Jam tutup {{ $hour->dayName() }}</label>
                                    <input
                                        id="close-{{ $day }}"
                                        type="time"
                                        name="days[{{ $day }}][close_time]"
                                        value="{{ $closeTime }}"
                                        class="h-11 w-32 rounded-input border border-line bg-cream/60 px-3 text-sm tabular-nums focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
                                    >
                                </div>
                            </div>
                        </div>

                        @if ($rowError)
                            <p class="mt-2 text-xs font-medium text-terracotta-ink sm:text-right">{{ $rowError }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="rounded-card border border-line bg-cream/60 p-4 text-sm leading-relaxed text-espresso-soft">
            <p class="font-semibold text-espresso">Cara mengisi jam tutup</p>
            <ul class="mt-1 list-inside list-disc space-y-0.5">
                <li>Gunakan <span class="font-semibold tabular-nums">00:00</span> untuk tutup tepat tengah malam, bukan buka 24 jam.</li>
                <li>Jam tutup lebih kecil dari jam buka berarti jadwal melewati tengah malam, misalnya 18:00&ndash;02:00.</li>
                <li>Centang <span class="font-semibold">Libur</span> untuk menutup satu hari penuh.</li>
            </ul>
        </div>

        <x-admin.form-actions :cancel="route('admin.dashboard')" submit="Simpan jam buka" />
    </form>
@endsection
