<?php

namespace App\Http\Controllers;

use App\Enums\StatusType;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use Inertia\Inertia;
use Inertia\Response;

class AnnouncementController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(string $slug): Response
    {
        $announcement = Announcement::query()
            ->where([
                'slug' => $slug,
                'status' => StatusType::Published,
            ])
            ->firstOrFail();

        views($announcement)->record();

        $resource = $announcement->toResource(AnnouncementResource::class);

        return Inertia::render('announcements/show', [
            'announcement' => $resource,
        ])->withSeo($announcement);
    }
}
