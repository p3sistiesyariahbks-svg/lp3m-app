<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Arr;
use Spatie\Activitylog\Enums\ActivityEvent;
use Spatie\Activitylog\Models\Activity as BaseActivity;

final class ActivityLog extends BaseActivity
{
    use HasUuids;

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'activity_log';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The data type of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event' => ActivityEvent::class,
            'attribute_changes' => 'collection',
            'properties' => 'collection',
        ];
    }

    /**
     * Get each changed attribute as "field: old → new".
     *
     * @return Attribute<array<string, string>, never>
     */
    protected function attributeDiff(): Attribute
    {
        return Attribute::get(function (): array {
            $old = Arr::get($this->attribute_changes, 'old', []);
            $new = Arr::get($this->attribute_changes, 'attributes', []);

            return Arr::map(
                $new + $old,
                fn (mixed $value, string $field): string => '**'.$field.'**: ~~'.Arr::get($old, $field, '-').'~~ → '.Arr::get($new, $field, '-'),
            );
        });
    }
}
