<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Enums\StatusType;
use App\Models\Gallery;
use App\Models\User;
use App\Notifications\GalleryPublished;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use JordJD\PHPSummary\SummaryTool;
use Soundasleep\Html2Text;

final class GalleryObserver
{
    /**
     * Handle the Gallery "saving" event.
     */
    public function saving(Gallery $gallery): void
    {
        $text = Html2Text::convert($gallery->content, [
            'ignore_errors' => true,
            'drop_links' => true,
            'char_set' => 'auto',
        ]);

        $gallery->description = Str::limit(
            (new SummaryTool($text))->getSummary(),
            160
        );
    }

    /**
     * Handle the Gallery "created" event.
     */
    public function created(Gallery $gallery): void
    {
        if ($gallery->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new GalleryPublished($gallery));
        }
    }

    /**
     * Handle the Gallery "updated" event.
     */
    public function updated(Gallery $gallery): void
    {
        if ($gallery->wasChanged('status') && $gallery->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new GalleryPublished($gallery));
        }
    }
}
