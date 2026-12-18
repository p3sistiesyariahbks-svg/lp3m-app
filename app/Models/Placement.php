<?php

namespace App\Models;

use Database\Factories\PlacementFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Placement extends Model
{
    /** @use HasFactory<PlacementFactory> */
    use HasFactory, HasUuids, LogsActivity, Userstamps;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'placements';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'period_id',
        'location_id',
        'supervisor_id',
        'quota',
        'filled',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'filled' => 'integer',
        ];
    }

    /**
     * Get the options for logging model activity.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => "Placement \"{$this->location?->name}\" was {$eventName}")
            ->useLogName('placement');
    }

    /**
     * Determine whether the placement is unavailable to the signed-in user.
     */
    protected function isUnavailable(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => ($this->filled >= $this->quota)
                || $this->period->registrations()
                    ->where('user_id', Auth::id())
                    ->exists(),
        );
    }

    /**
     * Get the period that owns the placement.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    /**
     * Get the location that owns the placement.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the supervisor that owns the placement.
     */
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Get the registrations for the placement.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
