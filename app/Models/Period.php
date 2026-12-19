<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProgramType;
use App\Enums\Semester;
use App\Enums\StatusType;
use App\Observers\PeriodObserver;
use Database\Factories\PeriodFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[ObservedBy([PeriodObserver::class])]
final class Period extends Model
{
    /** @use HasFactory<PeriodFactory> */
    use HasFactory, HasUuids, LogsActivity, Userstamps;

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
    protected $table = 'periods';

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
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'program_type',
        'academic_year',
        'semester',
        'program_starts_at',
        'program_ends_at',
        'registration_opens_at',
        'registration_closes_at',
        'fee',
        'status',
        'published_at',
    ];

    /**
     * Get the options for logging model activity.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => "Period \"{$this->name}\" was {$eventName}")
            ->useLogName('period');
    }

    /**
     * Get the placements for the period.
     */
    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    /**
     * Get the registrations for the period.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'program_type' => ProgramType::class,
            'semester' => Semester::class,
            'program_starts_at' => 'date',
            'program_ends_at' => 'date',
            'registration_opens_at' => 'date',
            'registration_closes_at' => 'date',
            'published_at' => 'datetime',
            'status' => StatusType::class,
        ];
    }
}
