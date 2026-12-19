<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\RoleType;
use App\Enums\StatusType;
use App\Models\News;
use App\Models\User;
use App\Notifications\NewsPublished;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use JordJD\PHPSummary\SummaryTool;
use Mtownsend\ReadTime\ReadTime;
use Soundasleep\Html2Text;

final class NewsObserver
{
    /**
     * Handle the News "saving" event.
     */
    public function saving(News $news): void
    {
        $text = Html2Text::convert($news->content, [
            'ignore_errors' => true,
            'drop_links' => true,
            'char_set' => 'auto',
        ]);

        $news->description = Str::limit(
            (new SummaryTool($text))->getSummary(),
            160
        );
        $news->reading_time = (new ReadTime($text))
            ->abbreviated()
            ->omitSeconds()
            ->wpm(230)
            ->get();
    }

    /**
     * Handle the News "created" event.
     */
    public function created(News $news): void
    {
        if ($news->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new NewsPublished($news));
        }
    }

    /**
     * Handle the News "updated" event.
     */
    public function updated(News $news): void
    {
        if ($news->wasChanged('status') && $news->status === StatusType::Published) {
            $users = User::query()
                ->role([
                    RoleType::SuperAdmin,
                    RoleType::Admin,
                ])
                ->get();

            Notification::send($users, new NewsPublished($news));
        }
    }
}
