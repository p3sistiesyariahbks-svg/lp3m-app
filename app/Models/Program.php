<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\FundingSource;
use App\Enums\MbkmProgram;
use App\Enums\MembershipType;
use App\Enums\ProgramStatus;
use App\Enums\ProgramType;
use App\Enums\RecognitionCategory;
use App\Enums\RegionLevel;
use App\Enums\Semester;
use App\Observers\ProgramObserver;
use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Activitylog\Enums\ActivityEvent;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[ObservedBy([ProgramObserver::class])]
final class Program extends Model implements HasMedia
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory, HasUuids, InteractsWithMedia, LogsActivity, Userstamps;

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
    protected $table = 'programs';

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
        'user_id',
        'registration_id',
        'program_type',
        'recognition_category',
        'mbkm_program',
        'theme',
        'funding_source',
        'other_funding_source',
        'remarks',
        'location_name',
        'location_level',
        'academic_year',
        'semester',
        'program_starts_at',
        'program_ends_at',
        'sk_number',
        'sk_date',
        'membership_type',
        'video_link',
        'news_link',
        'status',
        'submitted_at',
        'note',
        'reviewed_by',
        'reviewed_at',
        'graded_by',
        'graded_at',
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
            ->setDescriptionForEvent(fn (string $eventName): string => "Program \"{$this->theme}\" was {$eventName}")
            ->useLogName('program');
    }

    /**
     * Describe a status change by the new status instead of a generic update.
     */
    public function beforeActivityLogged(Activity $activity, ActivityEvent|string $eventName): void
    {
        if ($eventName === ActivityEvent::Updated && $this->wasChanged('status')) {
            $activity->description = Str::chopEnd("Program \"{$this->theme}\" was {$this->status->value}: {$this->note}", ': ');
        }
    }

    /**
     * Register the media collections.
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('assignment-letter')
            ->useDisk('local');
        $this->addMediaCollection('reply-letter')
            ->useDisk('local');
        $this->addMediaCollection('documentation')
            ->useDisk('public');
    }

    /**
     * Get the user that owns the program.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the registration that owns the program.
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Get the user that reviewed the program.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the user that graded the program.
     */
    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    /**
     * Get the members for the program.
     */
    public function members(): HasMany
    {
        return $this->hasMany(ProgramMember::class)
            ->orderBy('sort_order');
    }

    /**
     * Get the outputs for the program.
     */
    public function outputs(): HasMany
    {
        return $this->hasMany(ProgramOutput::class)
            ->orderBy('sort_order');
    }

    /**
     * Get the reports for the program.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(ProgramReport::class)
            ->orderByDesc('version');
    }

    /**
     * Get the new report associated with the program.
     */
    public function newReport(): HasOne
    {
        return $this->hasOne(ProgramReport::class)
            ->withAttributes(['version' => $this->reports()->max('version') + 1]);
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
            'recognition_category' => RecognitionCategory::class,
            'mbkm_program' => MbkmProgram::class,
            'funding_source' => FundingSource::class,
            'location_level' => RegionLevel::class,
            'semester' => Semester::class,
            'program_starts_at' => 'date',
            'program_ends_at' => 'date',
            'sk_date' => 'date',
            'membership_type' => MembershipType::class,
            'status' => ProgramStatus::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'graded_at' => 'datetime',
        ];
    }

    /**
     * Determine whether the program has grades.
     */
    protected function hasGrades(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => match ($this->program_type) {
                ProgramType::KKN, ProgramType::K2P, ProgramType::Internship => true,
                default => false,
            },
        );
    }

    /**
     * Scope a query to only include approved programs matching the recap filters.
     */
    #[Scope]
    protected function recap(Builder $query, array $filters): void
    {
        $query->where('status', ProgramStatus::Approved)
            ->when(
                $filters['academic_year'],
                fn (Builder $query, string $academicYear): Builder => $query->where('academic_year', $academicYear)
            )
            ->when(
                $filters['semester'],
                fn (Builder $query, string $semester): Builder => $query->where('semester', $semester)
            )
            ->when(
                $filters['location_level'],
                fn (Builder $query, string $locationLevel): Builder => $query->where('location_level', $locationLevel)
            )
            ->when(
                $filters['program_type'],
                fn (Builder $query, string $programType): Builder => $query->where('program_type', $programType)
            );
    }
}
