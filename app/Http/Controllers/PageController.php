<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\StatusType;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

final class PageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(string $slug): Response
    {
        $page = Page::query()
            ->with(['media'])
            ->where('slug', $slug)
            ->where('status', StatusType::Published)
            ->firstOrFail();

        views($page)->cooldown(now()->addHour())->record();

        $resource = $page->toResource(PageResource::class);

        return Inertia::render('pages/show', [
            'page' => $resource,
        ])->withSeo($page);
    }
}
