<?php

declare(strict_types=1);

namespace App\Models;

use Aliziodev\LaravelTaxonomy\Models\Taxonomy as BaseTaxonomy;
use Closure;
use Cviebrock\EloquentSluggable\Sluggable;
use Database\Factories\TaxonomyFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

final class Taxonomy extends BaseTaxonomy
{
    /** @use HasFactory<TaxonomyFactory> */
    use HasFactory, HasUuids, LogsActivity, Sluggable, Userstamps;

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
    protected $table = 'taxonomies';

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
     * Get the options for logging model activity.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->setDescriptionForEvent(fn (string $eventName): string => "Taxonomy \"{$this->name}\" was {$eventName}")
            ->useLogName('taxonomy');
    }

    /**
     * Get the sluggable configuration for the model.
     *
     * @return array<string, array<string, bool|string|Closure>>
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'slug_source',
                'onUpdate' => true,
                'includeTrashed' => true,
                'uniqueSuffix' => static fn (
                    string $slug,
                    string $separator,
                    Collection $list,
                    int $firstSuffix
                ): string => Str::lower(Str::random(6)),
            ],
        ];
    }

    /**
     * Get the parent of this taxonomy.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    /**
     * Get the children of this taxonomy.
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->orderBy('lft');
    }

    /**
     * Get all of the news that are assigned this taxonomy.
     */
    public function news(): MorphToMany
    {
        return $this->morphedByMany(News::class, 'taxonomable', 'taxonomables');
    }

    /**
     * Get all of the documents that are assigned this taxonomy.
     */
    public function documents(): MorphToMany
    {
        return $this->morphedByMany(Document::class, 'taxonomable', 'taxonomables');
    }

    /**
     * Get all of the galleries that are assigned this taxonomy.
     */
    public function galleries(): MorphToMany
    {
        return $this->morphedByMany(Gallery::class, 'taxonomable', 'taxonomables');
    }

    /**
     * Get the taxonomy's slug source.
     */
    protected function slugSource(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->slug ?: $this->name,
        );
    }
}
