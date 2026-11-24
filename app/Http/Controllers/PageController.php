<?php

namespace App\Http\Controllers;

use App\Enums\StatusType;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(string $slug): Response
    {
        $page = Page::query()
            ->with(['media'])
            ->where([
                'slug' => $slug,
                'status' => StatusType::Published,
            ])
            ->firstOrFail();

        views($page)->record();

        $page = $page->toResource(PageResource::class);

        return Inertia::render('pages/show', [
            'page' => $page,
        ])->withSeo($page->resource);
    }
}
