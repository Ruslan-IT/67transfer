<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\CookieConsent;
use App\Support\HomeBlockRegistry;
use App\Support\HomeBlocks;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class HomeCompactTestFiveController extends Controller
{
    public function __invoke(): Response
    {
        $path = public_path('jesko-port-5/index.html');

        abort_unless(File::exists($path), 404);

        $html = File::get($path);
        $draft = session('transfer.draft');
        $isPrimaryHome = request()->routeIs('home');

        $requestHtml = View::make('partials.jesko-port-5-request', [
            'draft' => is_array($draft) ? $draft : null,
        ])->render();

        $faqHtml = View::make('partials.jesko-port-5-questions', [
            'faq' => $this->faqPayload(),
        ])->render();

        $homeIntroHtml = View::make('partials.jesko-port-5-home-blocks', [
            'types' => [
                HomeBlockRegistry::HOW_IT_WORKS,
                HomeBlockRegistry::ABOUT,
            ],
        ])->render();

        $homeCtaHtml = View::make('partials.jesko-port-5-home-blocks', [
            'types' => [
                HomeBlockRegistry::CTA,
            ],
        ])->render();

        $footerHtml = View::make('partials.jesko-port-5-footer', [
            'cookieConsent' => app(CookieConsent::class)->publicConfig(),
        ])->render();

        $cssBlock = implode("\n", [
            '    <link rel="stylesheet" href="/css/transfer-search.css?v='.filemtime(public_path('css/transfer-search.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-request.css?v='.filemtime(public_path('jesko-port-5/css/tp-request.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-popup-form.css?v='.filemtime(public_path('jesko-port-5/css/tp-popup-form.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-faq.css?v='.filemtime(public_path('jesko-port-5/css/tp-faq.css')).'">',
            '    <link rel="stylesheet" href="/css/home.css?v='.filemtime(public_path('css/home.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-home-blocks.css?v='.filemtime(public_path('jesko-port-5/css/tp-home-blocks.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-layout.css?v='.filemtime(public_path('jesko-port-5/css/tp-layout.css')).'">',
            '    <link rel="stylesheet" href="/css/home-footer.css?v='.filemtime(public_path('css/home-footer.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-footer.css?v='.filemtime(public_path('jesko-port-5/css/tp-footer.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-theme.css?v='.filemtime(public_path('jesko-port-5/css/tp-theme.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-5/css/tp-mobile.css?v='.filemtime(public_path('jesko-port-5/css/tp-mobile.css')).'">',
            '    <link rel="preconnect" href="https://fonts.googleapis.com">',
            '    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>',
            '    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;800&display=swap" rel="stylesheet">',
        ]);

        // Same early theme bootstrap as layouts/app.blade.php (prevents light FOUC).
        $themeBootstrap = <<<'HTML'
    <script>
        (function () {
            var theme = "light";
            try {
                var stored = localStorage.getItem("transfer-theme");
                if (stored === "dark" || stored === "light") {
                    theme = stored;
                }
            } catch (e) {}
            document.documentElement.setAttribute("data-theme", theme);
            document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll("header.tp-header .logo-img").forEach(function (img) {
                    var lightSrc = img.getAttribute("data-logo-light") || "/logo.png";
                    var darkSrc = img.getAttribute("data-logo-dark") || "/logo-white.png";
                    img.setAttribute("src", theme === "dark" ? darkSrc : lightSrc);
                });
            });
        })();
    </script>
HTML;

        $csrfMeta = '    <meta name="csrf-token" content="'.e(csrf_token()).'">';

        if (! str_contains($html, 'transfer-theme')) {
            $html = preg_replace(
                '/<head(\s[^>]*)?>/i',
                '<head$1>'."\n".$themeBootstrap,
                $html,
                1
            ) ?? $html;
        }

        if (! str_contains($html, 'name="csrf-token"')) {
            $html = str_replace(
                '<meta content="width=device-width, initial-scale=1" name="viewport">',
                '<meta content="width=device-width, initial-scale=1" name="viewport">'."\n".$csrfMeta,
                $html
            );
        }

        if (! str_contains($html, 'tp-mobile.css')) {
            $html = str_replace(
                '<link href="/jesko-port-5/css/tp-header.css" rel="stylesheet" type="text/css">',
                '<link href="/jesko-port-5/css/tp-header.css" rel="stylesheet" type="text/css">'."\n".$cssBlock,
                $html
            );
        }

        $html = str_replace(
            'href="/jesko-port-5/css/tp-header.css"',
            'href="/jesko-port-5/css/tp-header.css?v='.filemtime(public_path('jesko-port-5/css/tp-header.css')).'"',
            $html
        );

        if (str_contains($html, '<!--TP_REQUEST_MOUNT-->')) {
            $html = str_replace('<!--TP_REQUEST_MOUNT-->', $requestHtml, $html);
        } else {
            abort(500, 'TP_REQUEST_MOUNT marker missing in jesko-port-5/index.html');
        }

        if (str_contains($html, '<!--TP_HOME_INTRO_MOUNT-->')) {
            $html = str_replace('<!--TP_HOME_INTRO_MOUNT-->', $homeIntroHtml, $html);
        } else {
            abort(500, 'TP_HOME_INTRO_MOUNT marker missing in jesko-port-5/index.html');
        }

        if (str_contains($html, '<!--TP_FAQ_MOUNT-->')) {
            $html = str_replace('<!--TP_FAQ_MOUNT-->', $faqHtml, $html);
        } else {
            abort(500, 'TP_FAQ_MOUNT marker missing in jesko-port-5/index.html');
        }

        if (str_contains($html, '<!--TP_HOME_CTA_MOUNT-->')) {
            $html = str_replace('<!--TP_HOME_CTA_MOUNT-->', $homeCtaHtml, $html);
        } else {
            abort(500, 'TP_HOME_CTA_MOUNT marker missing in jesko-port-5/index.html');
        }

        if (str_contains($html, '<!--TP_FOOTER_MOUNT-->')) {
            $html = str_replace('<!--TP_FOOTER_MOUNT-->', $footerHtml, $html);
        } else {
            abort(500, 'TP_FOOTER_MOUNT marker missing in jesko-port-5/index.html');
        }

        $html = str_replace(
            '<script type="module" src="/jesko-port-5/js/slater-entry.js"></script>',
            '<script src="/jesko-port-5/js/tp-popup-form.js?v='.filemtime(public_path('jesko-port-5/js/tp-popup-form.js')).'"></script>'."\n".
            '<script type="module" src="/jesko-port-5/js/slater-entry.js?v='.filemtime(public_path('jesko-port-5/js/slater-entry.js')).'"></script>',
            $html
        );

        $html = $this->applyHomeSeo($html, $isPrimaryHome);

        $headers = [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Cache-Control' => 'no-store, private',
        ];

        // Keep the experimental URL out of the index; the real home is /.
        if (! $isPrimaryHome) {
            $headers['X-Robots-Tag'] = 'noindex, nofollow';
        }

        return response($html, 200, $headers);
    }

    /**
     * Align Jesko shell meta with Transfer. homepage SEO (static HTML, no JS).
     */
    private function applyHomeSeo(string $html, bool $isPrimaryHome): string
    {
        $page = Page::query()->where('slug', 'home')->published()->first();

        $title = $page instanceof Page
            ? $page->seoTitle()
            : 'Transfer.';
        $description = $page instanceof Page
            ? $page->seoDescription()
            : 'Transfer. — сервис заказа трансферов. Комфортные поездки в аэропорты, между городами и по Европе. Надёжный трансфер под ваши задачи.';
        $canonical = rtrim(url('/'), '/').'/';
        // Local rebranded flying-plane preview (text: «Трансфер и точка»).
        $shareImage = url('/og-poster.png');
        $shareVideo = url('/og.mp4');

        $html = preg_replace(
            '/<title>.*?<\/title>/is',
            '<title>'.e($title).'</title>',
            $html,
            1
        ) ?? $html;

        $html = $this->replaceMetaTag($html, 'name', 'description', $description);
        $html = $this->replaceMetaTag($html, 'property', 'og:title', $title);
        $html = $this->replaceMetaTag($html, 'property', 'og:description', $description);
        $html = $this->replaceMetaTag($html, 'property', 'og:image', $shareImage);
        $html = $this->replaceMetaTag($html, 'property', 'og:type', 'website');
        $html = $this->replaceMetaTag($html, 'property', 'og:video', $shareVideo);
        $html = $this->replaceMetaTag($html, 'property', 'og:video:secure_url', $shareVideo);
        $html = $this->replaceMetaTag($html, 'name', 'twitter:title', $title);
        $html = $this->replaceMetaTag($html, 'name', 'twitter:description', $description);
        $html = $this->replaceMetaTag($html, 'name', 'twitter:image', $shareImage);
        $html = $this->replaceMetaTag($html, 'name', 'twitter:card', 'summary_large_image');

        if (! preg_match('/property=["\']og:url["\']/i', $html)) {
            $html = preg_replace(
                '/(<meta\b[^>]*property=["\']og:type["\'][^>]*>)/i',
                '$1'."\n    <meta property=\"og:url\" content=\"".e($canonical)."\">",
                $html,
                1
            ) ?? $html;
        } else {
            $html = $this->replaceMetaTag($html, 'property', 'og:url', $canonical);
        }

        // Replace Jesko aviation JSON-LD text; keep og:video tags (URLs rewritten above).
        $html = preg_replace(
            '/\s*<script type="application\/ld\+json">.*?<\/script>/is',
            "\n    <script type=\"application/ld+json\">".json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $title,
                'url' => $canonical,
                'description' => $description,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP).'</script>',
            $html,
            1
        ) ?? $html;

        // Drop Jesko alternate hreflang pointing at jeskojets.com.
        $html = preg_replace('/\s*<link rel="alternate" hreflang="[^"]+" href="[^"]+">/i', '', $html) ?? $html;

        if (! str_contains($html, 'rel="canonical"')) {
            $robots = $isPrimaryHome
                ? ''
                : "\n    <meta name=\"robots\" content=\"noindex, nofollow\">";
            $seoBlock = '    <link rel="canonical" href="'.e($canonical).'">'.$robots."\n";
            $html = preg_replace(
                '/<meta content="width=device-width, initial-scale=1" name="viewport">/i',
                '<meta content="width=device-width, initial-scale=1" name="viewport">'."\n".$seoBlock,
                $html,
                1
            ) ?? $html;
        }

        return $html;
    }

    /**
     * Replace a Jesko-style or already-normalized meta tag without duplicating it.
     */
    private function replaceMetaTag(string $html, string $keyName, string $keyValue, string $content): string
    {
        $pattern = '/<meta\b[^>]*(?:'
            .$keyName.'=["\']'.preg_quote($keyValue, '/').'["\'][^>]*content=["\'][^"\']*["\']'
            .'|content=["\'][^"\']*["\'][^>]*'.$keyName.'=["\']'.preg_quote($keyValue, '/').'["\']'
            .')[^>]*>/is';

        $attr = $keyName === 'property' ? 'property' : 'name';
        $replacement = '<meta '.$attr.'="'.e($keyValue).'" content="'.e($content).'">';

        $updated = preg_replace($pattern, $replacement, $html, 1);

        return is_string($updated) ? $updated : $html;
    }

    /**
     * Same FAQ payload as the main homepage (#questions), via HomeBlocks.
     *
     * @return array{kicker: string, heading: string, items: list<array{question: string, answer: string}>}
     */
    private function faqPayload(): array
    {
        $section = app(HomeBlocks::class)
            ->visible()
            ->firstWhere('type', HomeBlockRegistry::FAQ);

        if (is_array($section) && is_array($section['payload'] ?? null)) {
            return $section['payload'];
        }

        return HomeBlockRegistry::defaults(HomeBlockRegistry::FAQ);
    }
}
