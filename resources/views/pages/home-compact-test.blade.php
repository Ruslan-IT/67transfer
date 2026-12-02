@extends('layouts.app')

@php
    $screen = app(\App\Support\FirstScreen::class)->data();
    $orderBackground = \App\Support\Media::url($screen['background'] ?? null);
    $media = fn (string $file) => asset('media/home-3/'.$file).'?v='.filemtime(public_path('media/home-3/'.$file));
    $homeTailTypes = [
        \App\Support\HomeBlockRegistry::HOW_IT_WORKS,
        \App\Support\HomeBlockRegistry::ABOUT,
        \App\Support\HomeBlockRegistry::FAQ,
        \App\Support\HomeBlockRegistry::CTA,
    ];
    $homeTailSections = app(\App\Support\HomeBlocks::class)
        ->visible()
        ->filter(fn (array $section): bool => in_array($section['type'], $homeTailTypes, true))
        ->sortBy(fn (array $section): int => (int) array_search($section['type'], $homeTailTypes, true))
        ->values();
@endphp

@section('header_nav')
    <nav class="h3-nav" aria-label="Разделы страницы">
        <a class="h3-nav__link" href="#how">Как это работает</a>
        <a class="h3-nav__link" href="#about">О сервисе</a>
        <a class="h3-nav__link" href="{{ route('contacts') }}">Вопросы</a>
    </nav>
    <details class="h3-nav-mobile" data-h3-nav-mobile>
        <summary class="h3-nav-mobile__toggle" aria-label="Разделы страницы">
            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M5 7h14M5 12h10M5 17h6"></path>
            </svg>
        </summary>
        <nav class="h3-nav-mobile__panel" aria-label="Разделы страницы">
            <a href="#how">Как это работает</a>
            <a href="#about">О сервисе</a>
            <a href="{{ route('contacts') }}">Вопросы</a>
        </nav>
    </details>
@endsection

@section('content')
    <link rel="preload" as="image" href="{{ $media('cabin-wall.webp') }}">
    <link rel="preload" as="image" href="{{ $media('sky.webp') }}">

    <div class="h3-flight h3-flight--compact" data-h3-flight style="--h3-land-static: url('{{ $media('europe-aerial-2048.jpg') }}')">
        <div class="h3-stage" data-h3-stage aria-hidden="true">
            <div class="h3-sky" data-h3-sky>
                <img class="h3-sky__photo" src="{{ $media('sky.webp') }}" alt="" decoding="async">
                <div class="h3-sky__band h3-sky__band--far" data-h3-band-far>
                    <div class="h3-sky__track">
                        <img src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async">
                        <img src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async">
                    </div>
                </div>
                <div class="h3-sky__band h3-sky__band--near" data-h3-band-near>
                    <div class="h3-sky__track">
                        <img src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async">
                        <img src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async">
                    </div>
                </div>
            </div>

            <div class="h3-land" data-h3-land>
                <div class="h3-land__camera" data-h3-land-camera>
                    <div class="h3-land__drift" data-h3-land-drift>
                        <img
                            class="h3-land__photo"
                            src="{{ $media('europe-aerial-2048.jpg') }}"
                            srcset="{{ $media('europe-aerial-2048.jpg') }} 2048w, {{ $media('europe-aerial-3840.jpg') }} 3840w"
                            sizes="(orientation: portrait) 190vh, 115vw"
                            alt=""
                            decoding="async"
                            fetchpriority="low"
                        >
                    </div>
                </div>
                <div class="h3-land__mist">
                    <img src="{{ $media('sky-deep.avif') }}" alt="" decoding="async" loading="lazy">
                </div>
                <div class="h3-land__haze" data-h3-land-haze></div>
            </div>

            <div class="h3-wisps" data-h3-wisps>
                <img src="{{ $media('sky-deep.avif') }}" alt="" decoding="async" loading="lazy">
            </div>

            <div class="h3-cabin" data-h3-cabin>
                <div class="h3-cabin__layer h3-cabin__pane">
                    <img src="{{ $media('window-pane.webp') }}" alt="" decoding="async">
                </div>
                <div class="h3-cabin__layer h3-cabin__window">
                    <div class="h3-cabin__window-fit">
                        <div class="h3-cabin__window-box">
                            <div class="h3-cabin__shade" data-h3-shade>
                                <div class="h3-cabin__shade-sheet"></div>
                                <img class="h3-cabin__shade-handle" src="{{ $media('shade-handle.webp') }}" alt="" decoding="async">
                                <img class="h3-cabin__shade-handle h3-cabin__shade-handle--lit" src="{{ $media('shade-handle-lit.webp') }}" alt="" decoding="async" data-h3-shade-lit>
                            </div>
                            <div class="h3-cabin__glass"></div>
                        </div>
                    </div>
                </div>
                <div class="h3-cabin__layer h3-cabin__wall">
                    <div class="h3-cabin__wall-fit" style="--h3-wall: url('{{ $media('cabin-wall.webp') }}')">
                        <img src="{{ $media('cabin-wall.webp') }}" alt="" decoding="async" fetchpriority="high">
                    </div>
                </div>
                <div class="h3-cabin__layer h3-cabin__glow" data-h3-glow>
                    <img src="{{ $media('cabin-wall-glow.webp') }}" alt="" decoding="async">
                </div>
            </div>

            <div class="h3-cloudwall" data-h3-cloudwall>
                <img class="h3-cloudwall__puff h3-cloudwall__puff--a" src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async" loading="lazy" data-h3-puff-a>
                <img class="h3-cloudwall__puff h3-cloudwall__puff--b" src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async" loading="lazy" data-h3-puff-b>
                <img class="h3-cloudwall__puff h3-cloudwall__puff--c" src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async" loading="lazy" data-h3-puff-c>
            </div>

            <div class="h3-deck" data-h3-deck>
                @foreach (range(1, 7) as $mass)
                    <div class="h3-deck__mass h3-deck__mass--{{ $mass }}" data-h3-mass="{{ $mass }}"></div>
                @endforeach
                <img class="h3-deck__texture h3-deck__texture--a" src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async" loading="lazy" data-h3-texture-a>
                <img class="h3-deck__texture h3-deck__texture--b" src="{{ $media('clouds-strip.webp') }}" alt="" decoding="async" loading="lazy" data-h3-texture-b>
                <img class="h3-deck__veils" src="{{ $media('sky-deep.avif') }}" alt="" decoding="async" loading="lazy" data-h3-deck-veils>
            </div>

            <div class="h3-stage__fog" data-h3-fog></div>
            <div class="h3-stage__vignette" data-h3-vignette></div>
            <div class="h3-stage__tint" data-h3-tint></div>
            <div class="h3-stage__haze" data-h3-haze></div>

            <div class="h3-stage__copy">
                <p class="h3-stage__title h3-stage__title--left" data-h3-left>
                    <span>Трансфер</span>
                    <span>по&nbsp;Европе</span>
                </p>
                <p class="h3-stage__title h3-stage__title--right" data-h3-right>
                    <span>Просто и</span>
                    <span> надежно</span>
                </p>
                <p class="h3-stage__hint" data-h3-hint>
                    <span class="h3-stage__hint-copy">Прокрутите вниз и&nbsp;начните поездку</span>
                    <span class="h3-stage__hint-arrows" aria-hidden="true">
                        <svg class="h3-stage__hint-chevron" viewBox="0 0 24 14" width="24" height="14" focusable="false">
                            <path fill="currentColor" stroke="rgba(6,24,44,0.35)" stroke-width="0.8" stroke-linejoin="round" d="M2.1 1.6 12 11.2 21.9 1.6 19.7 0 12 7.5 4.3 0z"/>
                        </svg>
                        <svg class="h3-stage__hint-chevron" viewBox="0 0 24 14" width="24" height="14" focusable="false">
                            <path fill="currentColor" stroke="rgba(6,24,44,0.35)" stroke-width="0.8" stroke-linejoin="round" d="M2.1 1.6 12 11.2 21.9 1.6 19.7 0 12 7.5 4.3 0z"/>
                        </svg>
                    </span>
                </p>
            </div>
        </div>

        <div class="h3-runway" data-h3-runway></div>

        <section class="h3-order" id="request" data-h3-order aria-labelledby="h3-order-title">
            @if ($orderBackground)
                <div class="h3-order__backdrop" data-h3-order-backdrop aria-hidden="true">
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
                <div class="h3-order__head" data-h3-head>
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

                <div class="h3-order__form" data-h3-form>
                    <div class="h3-order__form-home" data-h3-form-home>
                        @include('partials.transfer-search', ['embedded' => true])
                    </div>
                    <div class="h3-order__veil" data-h3-veil aria-hidden="true"></div>
                </div>
            </div>
        </section>

        <div class="h3-horizon" aria-hidden="true"></div>
    </div>

    <div class="h3-home-blocks">
        @foreach ($homeTailSections as $section)
            @include($section['partial'], ['section' => $section])
        @endforeach
    </div>

    {{-- Fixed CTA: вне .h3-flight, чтобы position:fixed не ломался isolation/overflow родителя. --}}
    <div class="h3-cta-layer" data-h3-cta-layer>
        <div class="h3-cta" data-h3-cta>
            <div class="h3-cta__magnet" data-h3-cta-magnet data-magnetic-strength="18">
                <a class="h3-cta__btn" href="#request" data-h3-cta-link data-h3-request-open aria-label="Заказать трансфер" aria-haspopup="dialog" aria-controls="h3-request-modal">
                    <span class="h3-cta__label" aria-hidden="true">
                        <span class="h3-cta__text" data-h3-cta-text>Заказать трансфер</span>
                        <span class="h3-cta__text h3-cta__text--alt" data-h3-cta-text>Заказать трансфер</span>
                    </span>
                    <span class="h3-cta__icon" aria-hidden="true">
                        <span class="h3-cta__plane" data-h3-cta-icon>
                            <svg viewBox="0 0 20 20" width="20" height="20" focusable="false">
                                <path fill="currentColor" d="M16.8336 6.29137C16.2298 6.00004 15.4795 5.9162 14.9375 5.89587C14.4581 5.87471 14 6.00004 13.5833 6.20837L10.521 7.60404L5.85474 6.16687C5.79208 6.14571 5.72942 6.14571 5.68791 6.18803L4.77158 6.6462C4.70892 6.6877 4.64625 6.75036 4.64625 6.83337C4.64625 6.91638 4.66741 6.97904 4.72926 7.0417L7.60447 9.12504L4.64635 10.6875L2.70868 9.39604C2.62567 9.35453 2.54185 9.35453 2.45885 9.39604L1.77118 9.8542C1.66701 9.91687 1.64585 10.0625 1.70852 10.1667L3.54202 12.875C3.58352 12.9377 3.66734 12.9792 3.75035 12.9792L5.79218 12.7497C5.81334 12.7497 5.83369 12.7497 5.85485 12.7285L9.10526 11.3117L8.43876 15.4369C8.4176 15.4996 8.43876 15.5622 8.48027 15.6241C8.52177 15.6656 8.58443 15.7071 8.6471 15.7071H9.83443C9.91744 15.7071 10.0013 15.6656 10.0428 15.5818L12.7298 9.74845L16.2715 8.20711C16.5425 8.1241 16.8135 7.91578 17.0633 7.64478C17.2717 7.41528 17.3547 7.29078 17.2928 6.99861C17.292 6.66657 17.1049 6.43709 16.8339 6.29143L16.8336 6.29137Z"/>
                            </svg>
                        </span>
                        <span class="h3-cta__plane h3-cta__plane--alt" data-h3-cta-icon>
                            <svg viewBox="0 0 20 20" width="20" height="20" focusable="false">
                                <path fill="currentColor" d="M16.8336 6.29137C16.2298 6.00004 15.4795 5.9162 14.9375 5.89587C14.4581 5.87471 14 6.00004 13.5833 6.20837L10.521 7.60404L5.85474 6.16687C5.79208 6.14571 5.72942 6.14571 5.68791 6.18803L4.77158 6.6462C4.70892 6.6877 4.64625 6.75036 4.64625 6.83337C4.64625 6.91638 4.66741 6.97904 4.72926 7.0417L7.60447 9.12504L4.64635 10.6875L2.70868 9.39604C2.62567 9.35453 2.54185 9.35453 2.45885 9.39604L1.77118 9.8542C1.66701 9.91687 1.64585 10.0625 1.70852 10.1667L3.54202 12.875C3.58352 12.9377 3.66734 12.9792 3.75035 12.9792L5.79218 12.7497C5.81334 12.7497 5.83369 12.7497 5.85485 12.7285L9.10526 11.3117L8.43876 15.4369C8.4176 15.4996 8.43876 15.5622 8.48027 15.6241C8.52177 15.6656 8.58443 15.7071 8.6471 15.7071H9.83443C9.91744 15.7071 10.0013 15.6656 10.0428 15.5818L12.7298 9.74845L16.2715 8.20711C16.5425 8.1241 16.8135 7.91578 17.0633 7.64478C17.2717 7.41528 17.3547 7.29078 17.2928 6.99861C17.292 6.66657 17.1049 6.43709 16.8339 6.29143L16.8336 6.29137Z"/>
                            </svg>
                        </span>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <div
        class="h3-request-modal"
        id="h3-request-modal"
        data-h3-request-modal
        hidden
    >
        <div class="h3-request-modal__backdrop" data-h3-request-close tabindex="-1" aria-hidden="true"></div>
        <div
            class="h3-request-modal__dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="h3-request-modal-title"
            data-h3-request-dialog
        >
            <button class="h3-request-modal__close" type="button" data-h3-request-close aria-label="Закрыть">
                <span></span>
                <span></span>
            </button>
            <div class="h3-request-modal__head">
                <p class="h3-request-modal__eyebrow">Заявка</p>
                <h2 id="h3-request-modal-title" class="h3-request-modal__title">Заказать трансфер</h2>
            </div>
            <div class="h3-request-modal__body" data-h3-request-mount></div>
        </div>
    </div>

    <script src="{{ asset('js/home-3-compact.js') }}?v={{ filemtime(public_path('js/home-3-compact.js')) }}" defer></script>
@endsection
