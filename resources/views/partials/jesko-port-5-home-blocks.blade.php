{{-- Home info blocks for /home-compact-test-5. Same partials + payloads as /. --}}
@php
    /** @var list<\App\Support\HomeBlockRegistry::*|string> $types */
    $types = $types ?? [
        \App\Support\HomeBlockRegistry::HOW_IT_WORKS,
        \App\Support\HomeBlockRegistry::ABOUT,
        \App\Support\HomeBlockRegistry::CTA,
    ];

    $sections = app(\App\Support\HomeBlocks::class)
        ->visible()
        ->filter(fn (array $section): bool => in_array($section['type'], $types, true))
        ->sortBy(fn (array $section): int => (int) array_search($section['type'], $types, true))
        ->values();
@endphp

@if ($sections->isNotEmpty())
    <div class="tp-home-blocks h3-home-blocks">
        @foreach ($sections as $section)
            @include($section['partial'], ['section' => $section])
        @endforeach
    </div>
@endif
