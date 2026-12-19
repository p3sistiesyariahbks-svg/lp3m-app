<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\SortByType;
use App\Enums\StatusType;
use App\Enums\TaxonomyType;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Models\Taxonomy;
use App\Settings\AppearanceSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Rankbeam\Seo\Data\SEOData;

final class DocumentController extends Controller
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

        $documents = Inertia::scroll(fn () => Document::query()
            ->with(['categories', 'media'])
            ->where('status', StatusType::Published)
            ->sortBy($sortBy)
            ->paginate(perPage: $appearance->items_per_page)
            ->withQueryString()
            ->toResourceCollection(DocumentResource::class)
        );

        $categories = Inertia::once(fn () => Taxonomy::query()
            ->type(TaxonomyType::Documents->value)
            ->root()
            ->orderBy('lft')
            ->get()
            ->toResourceCollection(CategoryResource::class)
        )->as('documents.categories');

        return Inertia::render('documents/list', [
            'documents' => $documents,
            'categories' => $categories,
            'filters' => ['sort_by' => $sortBy],
        ])->withSeo(new SEOData(
            title: __('portal.documents.title'),
            description: __('portal.documents.description'),
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug): Response
    {
        $document = Document::query()
            ->with('media')
            ->where('slug', $slug)
            ->where('status', StatusType::Published)
            ->firstOrFail();

        views($document)->cooldown(now()->addHour())->record();

        $resource = $document->toResource(DocumentResource::class);

        return Inertia::render('documents/show', [
            'document' => $resource,
        ])->withSeo($document);
    }
}
