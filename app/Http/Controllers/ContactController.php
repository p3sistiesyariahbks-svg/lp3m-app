<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Rankbeam\Seo\Data\SEOData;

final class ContactController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('contact', [])
            ->withSeo(new SEOData(
                title: __('portal.contact.title'),
                description: __('portal.contact.description'),
            ));
    }
}
