{{-- FAQ accordion for /home-compact-test-5. Replaces benefits-s_content + synced media. --}}
@php
    /** @var array{kicker?: string, heading?: string, items?: list<array{question?: string, answer?: string}>} $faq */
    $kicker = (string) ($faq['kicker'] ?? 'Вопросы и ответы');
    $heading = (string) ($faq['heading'] ?? 'Перед отправкой заявки');
    $items = is_array($faq['items'] ?? null) ? $faq['items'] : [];

    $photos = [
        [
            'src' => '/jesko-port-5/images/faq/benefit-1.webp',
            'alt' => 'FAQ visual 1',
        ],
        [
            'src' => '/jesko-port-5/images/faq/benefit-2.webp',
            'alt' => 'FAQ visual 2',
        ],
        [
            'src' => '/jesko-port-5/images/faq/benefit-3.webp',
            'alt' => 'FAQ visual 3',
        ],
        [
            'src' => '/jesko-port-5/images/faq/benefit-4.webp',
            'alt' => 'FAQ visual 4',
        ],
    ];

    $plusIcon = '<svg width="100%" height="100%" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 11V13H5V11H19Z" fill="currentColor"></path></svg>';
    $crossIcon = '<svg width="100%" height="100%" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13 19L11 19L11 5L13 5L13 19Z" fill="currentColor"></path></svg>';
@endphp

<div id="w-node-_0dfc4014-b80c-1edb-7359-805b18118b69-9b251e8a" class="benefits-s_content">
    <div class="benefits-s_content_title">
        <div class="line-h"></div>
        <div class="unit-12"></div>
        <div class="benefits-s_content_title_label">
            @if ($kicker !== '')
                <p class="p7 text-gray">{{ $kicker }}</p>
                <div class="unit-12"></div>
            @endif
            <h2 class="l1">{{ $heading }}</h2>
        </div>
        <div class="unit-60"></div>
    </div>
    <div class="grid _4-columns">
        <div id="w-node-_03cc4d8d-5f58-13de-7b19-b04a7a9b9a1e-9b251e8a" class="benefits-s_content_cms">
            <div class="benefits-cms w-dyn-list">
                <div role="list" class="benefits-cms_list w-dyn-items">
                    @foreach ($items as $index => $item)
                        @php
                            $key = 'faq-'.$index;
                            $question = (string) ($item['question'] ?? '');
                            $answer = (string) ($item['answer'] ?? '');
                            $photo = $photos[$index % count($photos)];
                        @endphp
                        <div role="listitem" class="benefits-cms_list_item w-dyn-item">
                            <div class="line-h"></div>
                            <div benefits-btn="{{ $key }}" class="benefits-card">
                                <div class="benefits-card_header">
                                    <h3 class="p5">{{ $question }}</h3>
                                    <div class="benefits-card_btn">
                                        <div class="ico-24 w-embed">{!! $plusIcon !!}</div>
                                        <div benefits-icon-2="{{ $key }}" class="ico-24 is-2 w-embed">{!! $crossIcon !!}</div>
                                    </div>
                                </div>
                                <div benefits-desc="{{ $key }}" class="benefits-card_desc">
                                    <div class="unit-96"></div>
                                    <div class="grid _6-columns">
                                        <div id="w-node-e5269156-e23f-065c-91b5-31c5d6d81b91-9b251e8a" class="benefits-card_desc_w">
                                            <p class="p7" data-split-text="lines" data-reveal-text="{{ $key }}">{{ $answer }}</p>
                                        </div>
                                    </div>
                                    <div class="b-mobile">
                                        <div class="unit-24"></div>
                                        <div class="benefits-card_desc_img">
                                            <div class="img">
                                                <img
                                                    alt="{{ $photo['alt'] }}"
                                                    loading="eager"
                                                    src="{{ $photo['src'] }}"
                                                    class="img-p"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="unit-24"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="line-h"></div>
        </div>
    </div>
    <div class="unit-36 b-desktop"></div>
</div>
<div id="w-node-_37fd9e58-8687-d09a-0da4-999ded9cd48b-9b251e8a" class="benefits-s_media b-desktop">
    <div class="benefits-media-cms w-dyn-list">
        <div role="list" class="benefits-media-cms_list w-dyn-items">
            @foreach ($items as $index => $item)
                @php
                    $key = 'faq-'.$index;
                    $photo = $photos[$index % count($photos)];
                    $zStyle = $index === 0 ? ' style="z-index: 2;"' : '';
                @endphp
                <div benefits-media-item="{{ $key }}" role="listitem" class="benefits-media-cms_list_item w-dyn-item"{!! $zStyle !!}>
                    <div benefits-img-w="{{ $key }}" class="benefits-media"@if ($index === 0) style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px);"@endif>
                        <div benefits-img="{{ $key }}" parallax="w" class="img-w"@if ($index === 0) style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px);"@endif>
                            <img
                                parallax="img"
                                alt="{{ $photo['alt'] }}"
                                src="{{ $photo['src'] }}"
                                loading="eager"
                                class="img-p"
                                style="translate: none; rotate: none; scale: none; transform: translate(0%, -30%);"
                            >
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
