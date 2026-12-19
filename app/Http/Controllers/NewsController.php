<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SortByType;
use App\Enums\StatusType;
use App\Enums\TaxonomyType;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\NewsResource;
use App\Models\News;
use App\Models\Taxonomy;
use App\Settings\AppearanceSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Rankbeam\Seo\Data\SEOData;

final class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, AppearanceSettings $appearance): Response
    {
        $sortBy = $request->enum(
            'sort_by',
            SortByType::class,
            SortByType::Latest
        );

        $news = Inertia::scroll(fn () => News::query()
            ->with(['categories', 'media'])
            ->where('status', StatusType::Published)
            ->sortBy($sortBy)
            ->paginate(perPage: $appearance->items_per_page)
            ->withQueryString()
            ->toResourceCollection(NewsResource::class)
        );

        $categories = Inertia::once(fn () => Taxonomy::query()
            ->type(TaxonomyType::News->value)
            ->root()
            ->orderBy('lft')
            ->get()
            ->toResourceCollection(CategoryResource::class)
        )->as('news.categories');

        return Inertia::render('news/list', [
            'news' => $news,
            'categories' => $categories,
            'filters' => ['sort_by' => $sortBy],
        ])->withSeo(new SEOData(
            title: __('portal.news.title'),
            description: __('portal.news.description'),
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug): Response
    {
        $news = News::query()
            ->with(['categories', 'media'])
            ->where('slug', $slug)
            ->where('status', StatusType::Published)
            ->firstOrFail();

        views($news)->cooldown(now()->addHour())->record();

        $resource = $news->toResource(NewsResource::class);

        $suggestions = Inertia::once(fn () => News::query()
            ->with(['categories', 'media'])
            ->where('status', StatusType::Published)
            ->whereKeyNot($news->getKey())
            ->inRandomOrder()
            ->limit(4)
            ->get()
            ->toResourceCollection(NewsResource::class)
        )->as('news.suggestions');

        return Inertia::render('news/show', [
            'news' => $resource,
            'suggestions' => $suggestions,
        ])->withSeo($news);
    }
}
