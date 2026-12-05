<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Page;
use Illuminate\Http\Response;

class HomeThreeController extends Controller
{
    public function __invoke(): Response
    {
        $page = Page::query()->where('slug', 'home')->published()->first();

        abort_unless($page instanceof Page, 404);

        $draft = session('transfer.draft');

        // Archived copy of the pre–test-5 homepage (also kept as pages/home-3.blade.php).
        return response()->view('pages.home-legacy', [
            'page' => $page,
            'destinations' => Destination::query()->published()->ordered()->get(),
            'title' => $page->seoTitle(),
            'description' => $page->seoDescription(),
            'keywords' => $page->seoKeywords(),
            'draft' => is_array($draft) ? $draft : null,
        ]);
    }
}
