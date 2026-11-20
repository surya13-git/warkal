@props(['profile', 'hours'])

@php
    $dayNames = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    $openingHours = collect($hours)
        ->filter(fn ($hour): bool => ! $hour->is_closed && filled($hour->open_time) && filled($hour->close_time))
        ->map(fn ($hour): array => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => 'https://schema.org/'.$dayNames[$hour->day_of_week],
            'opens' => substr((string) $hour->open_time, 0, 5),
            // 00:00 means the shop closes at midnight, not that it opens around the clock.
            'closes' => substr((string) $hour->close_time, 0, 5) === '00:00'
                ? '23:59'
                : substr((string) $hour->close_time, 0, 5),
        ])
        ->values()
        ->all();

    $data = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'CafeOrCoffeeShop',
        '@id' => url('/').'#cafe',
        'name' => $profile->name,
        'identifier' => $profile->plusCode,
        'description' => $profile->metaDescription ?: $profile->tagline,
        'url' => url('/'),
        'hasMenu' => route('menu.index'),
        'image' => $profile->heroImageUrl() ? url($profile->heroImageUrl()) : null,
        'logo' => $profile->logoUrl() ? url($profile->logoUrl()) : null,
        'telephone' => $profile->phone,
        'email' => $profile->email,
        'hasMap' => $profile->mapsUrl,
        'sameAs' => array_values(array_filter([$profile->instagramUrl()])),
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $profile->address,
            'addressLocality' => 'Majenang',
            'addressRegion' => 'Jawa Tengah',
            'postalCode' => '53257',
            'addressCountry' => 'ID',
        ]),
        'openingHoursSpecification' => $openingHours,
    ], fn ($value): bool => ! blank($value));

    $json = json_encode(
        $data,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT,
    );
@endphp

<script type="application/ld+json">{!! $json !!}</script>
