<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class HomeCompactTestFourController extends Controller
{
    public function __invoke(): Response
    {
        $path = public_path('jesko-port-4/index.html');

        abort_unless(File::exists($path), 404);

        $html = File::get($path);
        $draft = session('transfer.draft');

        $requestHtml = View::make('partials.jesko-port-4-request', [
            'draft' => is_array($draft) ? $draft : null,
        ])->render();

        $cssBlock = implode("\n", [
            '    <link rel="stylesheet" href="/css/transfer-search.css?v='.filemtime(public_path('css/transfer-search.css')).'">',
            '    <link rel="stylesheet" href="/jesko-port-4/css/tp-request.css?v='.filemtime(public_path('jesko-port-4/css/tp-request.css')).'">',
        ]);

        $csrfMeta = '    <meta name="csrf-token" content="'.e(csrf_token()).'">';

        if (! str_contains($html, 'name="csrf-token"')) {
            $html = str_replace(
                '<meta content="width=device-width, initial-scale=1" name="viewport">',
                '<meta content="width=device-width, initial-scale=1" name="viewport">'."\n".$csrfMeta,
                $html
            );
        }

        if (! str_contains($html, 'tp-request.css')) {
            $html = str_replace(
                '<link href="/jesko-port-4/css/tp-header.css" rel="stylesheet" type="text/css">',
                '<link href="/jesko-port-4/css/tp-header.css" rel="stylesheet" type="text/css">'."\n".$cssBlock,
                $html
            );
        }

        if (str_contains($html, '<!--TP_REQUEST_MOUNT-->')) {
            $html = str_replace('<!--TP_REQUEST_MOUNT-->', $requestHtml, $html);
        } else {
            abort(500, 'TP_REQUEST_MOUNT marker missing in jesko-port-4/index.html');
        }

        if (! str_contains($html, 'tp-flight-form.js')) {
            $html = str_replace(
                '<script type="module" src="/jesko-port-4/js/slater-entry.js"></script>',
                '<script src="/jesko-port-4/js/tp-flight-form.js"></script>'."\n".
                '<script type="module" src="/jesko-port-4/js/slater-entry.js"></script>',
                $html
            );
        }

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'X-Robots-Tag' => 'noindex, nofollow',
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
