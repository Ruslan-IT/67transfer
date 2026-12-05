{{-- Request block for /home-compact-test-5 only. Same form as / #request. --}}
@php
    $screen = app(\App\Support\FirstScreen::class)->data();
    $orderBackground = \App\Support\Media::url($screen['background'] ?? null);
@endphp

<section class="h3-order tp-request tp-request--jet-slot" id="request" data-tp-request aria-labelledby="h3-order-title">
    @if ($orderBackground)
        <div class="h3-order__backdrop" aria-hidden="true">
            <img
                class="h3-order__backdrop-photo"
                src="{{ $orderBackground }}"
                alt=""
                decoding="async"
                fetchpriority="low"
            >
            <div class="h3-order__backdrop-scrim"></div>
        </div>
    @endif
    <div class="container h3-order__inner">
        <div class="h3-order__head">
            <p class="h3-order__eyebrow">{{ $screen['eyebrow'] }}</p>
            <h1 id="h3-order-title">{{ $screen['title'] }}</h1>
            <p class="h3-order__lead">{{ $screen['lead'] }}. {{ $screen['note'] }}</p>
            <ul class="h3-order__points">
                @foreach ($screen['blocks'] as $block)
                    <li>
                        <strong>{{ $block['title'] }}</strong>
                        <span>{{ $block['text'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="h3-order__form">
            @include('partials.transfer-search', [
                'embedded' => true,
                'draft' => $draft ?? null,
            ])
        </div>
    </div>
</section>
