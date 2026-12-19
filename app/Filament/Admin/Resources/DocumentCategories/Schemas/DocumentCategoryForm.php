<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\DocumentCategories\Schemas;

use App\Enums\TaxonomyType;
use App\Models\Taxonomy;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

final class DocumentCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Category')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->string()
                            ->minLength(3)
                            ->maxLength(100)
                            ->label('Name')
                            ->autofocus(),
                        Select::make('parent_id')
                            ->label('Parent Category')
                            ->relationship(
                                'parent',
                                'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->where('type', TaxonomyType::Documents)
                                    ->orderBy('lft'),
                                ignoreRecord: true,
                            )
                            ->getOptionLabelFromRecordUsing(fn (Taxonomy $record): string => str_repeat('—', $record->depth)." {$record->name}")
                            ->native(false)
                            ->preload(),
                        Textarea::make('description')
                            ->string()
                            ->minLength(3)
                            ->maxLength(1024)
                            ->label('Description')
                            ->autosize(),
                        TextInput::make('slug')
                            ->required()
                            ->alphaDash()
                            ->minLength(3)
                            ->maxLength(100)
                            ->validationAttribute('url slug')
                            ->label('URL Slug')
                            ->prefix('/category/')
                            ->visibleOn('edit')
                            ->helperText('Auto-generated from name'),
                    ])
                    ->columns(1),
            ]);
    }
}
