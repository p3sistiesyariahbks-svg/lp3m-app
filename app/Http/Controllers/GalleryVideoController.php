<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\GalleryType;
use App\Enums\SortByType;
use App\Enums\StatusType;
use App\Enums\TaxonomyType;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use App\Models\Taxonomy;
use App\Settings\AppearanceSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Rankbeam\Seo\Data\SEOData;

final class GalleryVideoController extends Controller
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

        $gallery = Inertia::scroll(fn () => Gallery::query()
            ->with(['categories', 'media'])
            ->where('type', GalleryType::Videos)
            ->where('status', StatusType::Published)
            ->sortBy($sortBy)
            ->paginate(perPage: $appearance->items_per_page)
            ->withQueryString()
            ->toResourceCollection(GalleryResource::class)
        );

        $categories = Inertia::once(fn () => Taxonomy::query()
            ->type(TaxonomyType::Gallery->value)
            ->root()
            ->orderBy('lft')
            ->get()
            ->toResourceCollection(CategoryResource::class)
        )->as('gallery.categories');

        return Inertia::render('gallery/videos/list', [
            'galleries' => $gallery,
            'categories' => $categories,
            'filters' => ['sort_by' => $sortBy],
        ])->withSeo(new SEOData(
            title: __('portal.videos.title'),
            description: __('portal.videos.description'),
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug): Response
    {
        $gallery = Gallery::query()
            ->with(['categories', 'media'])
            ->where('slug', $slug)
            ->where('type', GalleryType::Videos)
            ->where('status', StatusType::Published)
            ->firstOrFail();

        views($gallery)->cooldown(now()->addHour())->record();

        $resource = $gallery->toResource(GalleryResource::class);

        $suggestions = Inertia::once(fn () => Gallery::query()
            ->with(['categories', 'media', 'creator'])
            ->where('type', GalleryType::Videos)
            ->where('status', StatusType::Published)
            ->whereKeyNot($gallery->getKey())
            ->inRandomOrder()
            ->limit(4)
            ->get()
            ->toResourceCollection(GalleryResource::class)
        )->as('gallery.videos.suggestions');

        return Inertia::render('gallery/videos/show', [
            'gallery' => $resource,
            'suggestions' => $suggestions,
        ])->withSeo($gallery);
    }
}
