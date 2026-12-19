<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\StatusType;
use App\Http\Resources\AnnouncementResource;
use App\Models\Announcement;
use Inertia\Inertia;
use Inertia\Response;

final class AnnouncementController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(string $slug): Response
    {
        $announcement = Announcement::query()
            ->where('slug', $slug)
            ->where('status', StatusType::Published)
            ->firstOrFail();

        views($announcement)->cooldown(now()->addHour())->record();

        $resource = $announcement->toResource(AnnouncementResource::class);

        return Inertia::render('announcements/show', [
            'announcement' => $resource,
        ])->withSeo($announcement);
    }
}
