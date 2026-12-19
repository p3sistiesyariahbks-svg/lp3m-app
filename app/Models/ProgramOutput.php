<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ExpectedOutputType;
use App\Enums\IntellectualPropertyType;
use App\Enums\PublicationMedia;
use Database\Factories\ProgramOutputFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

final class ProgramOutput extends Model
{
    /** @use HasFactory<ProgramOutputFactory> */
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
    protected $table = 'program_outputs';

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
        'output_type',
        'journal_name',
        'publication_media',
        'article_link',
        'book_title',
        'isbn',
        'publisher',
        'ip_name',
        'ip_type',
        'certificate_number',
        'certificate_year',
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
            ->setDescriptionForEvent(fn (string $eventName): string => "Program output \"{$this->id}\" was {$eventName}")
            ->useLogName('program_output');
    }

    /**
     * Get the program that owns the output.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'output_type' => ExpectedOutputType::class,
            'publication_media' => PublicationMedia::class,
            'ip_type' => IntellectualPropertyType::class,
            'certificate_year' => 'integer',
            'sort_order' => 'integer',
        ];
    }
}
