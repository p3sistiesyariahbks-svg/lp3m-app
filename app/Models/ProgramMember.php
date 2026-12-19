<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Grade;
use App\Enums\MemberRole;
use App\Enums\MemberType;
use Database\Factories\ProgramMemberFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

final class ProgramMember extends Model
{
    /** @use HasFactory<ProgramMemberFactory> */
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
    protected $table = 'program_members';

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
        'program_id',
        'member_type',
        'name',
        'identity_number',
        'study_program_id',
        'member_role',
        'activeness_score',
        'discipline_score',
        'ethics_score',
        'sort_order',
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
            ->setDescriptionForEvent(fn (string $eventName): string => "Program member \"{$this->name}\" was {$eventName}")
            ->useLogName('program_member');
    }

    /**
     * Get the program that owns the member.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the study program that owns the member.
     */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'member_type' => MemberType::class,
            'member_role' => MemberRole::class,
            'activeness_score' => 'integer',
            'discipline_score' => 'integer',
            'ethics_score' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the member's total score.
     */
    protected function totalScore(): Attribute
    {
        return Attribute::make(
            get: fn (): int => $this->activeness_score + $this->discipline_score + $this->ethics_score,
        );
    }

    /**
     * Get the member's average score.
     */
    protected function averageScore(): Attribute
    {
        return Attribute::make(
            get: fn (): float => ($this->activeness_score + $this->discipline_score + $this->ethics_score) / 3,
        );
    }

    /**
     * Get the member's grade.
     */
    protected function grade(): Attribute
    {
        return Attribute::make(
            get: fn (): Grade => match (true) {
                $this->average_score >= 90 => Grade::Excellent,
                $this->average_score >= 80 => Grade::VeryGood,
                $this->average_score >= 70 => Grade::Good,
                $this->average_score >= 60 => Grade::Fair,
                default => Grade::Poor,
            },
        );
    }
}
