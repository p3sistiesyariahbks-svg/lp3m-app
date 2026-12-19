<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Users\Schemas;

use App\Enums\RoleType;
use App\Models\Role;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

final class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('User Information')
                    ->schema([
                        Group::make([
                            SpatieMediaLibraryFileUpload::make('avatar')
                                ->avatar()
                                ->image()
                                ->maxSize(2048)
                                ->acceptedFileTypes(['image/png', 'image/jpeg'])
                                ->optimize('webp', 75)
                                ->hiddenLabel()
                                ->imageEditor()
                                ->circleCropper()
                                ->collection('avatars')
                                ->multiple(false)
                                ->disk('public')
                                ->visibility('public')
                                ->downloadable()
                                ->alignCenter(),
                            Group::make([
                                Flex::make([
                                    Text::make('Upload Avatar')
                                        ->weight(FontWeight::Medium)
                                        ->color('neutral')
                                        ->grow(false),
                                ])
                                    ->alignCenter(),
                                Flex::make([
                                    Text::make('PNG, JPG up to 2MB')
                                        ->grow(false),
                                ])
                                    ->alignCenter(),
                            ])
                                ->gap(false),
                        ])
                            ->dense(false),
                        TextInput::make('name')
                            ->required()
                            ->string()
                            ->minLength(3)
                            ->maxLength(255)
                            ->label('Name')
                            ->autofocus(),
                        Grid::make(2)
                            ->schema([
                                TextInput::make('email')
                                    ->required()
                                    ->email()
                                    ->notRegex('/[<>]/')
                                    ->maxLength(255)
                                    ->unique(table: 'users', column: 'email')
                                    ->label('Email Address')
                                    ->live(debounce: 500)
                                    ->columnSpan(1),
                                TextInput::make('phone_number')
                                    ->tel()
                                    ->minLength(6)
                                    ->maxLength(20)
                                    ->label('Phone Number')
                                    ->placeholder('+12345678900000')
                                    ->columnSpan(1),
                            ]),
                        Group::make([
                            Text::make(fn (string $operation): string => $operation === 'create'
                                ? 'Set a secure password for the new user'
                                : 'Leave blank to keep the current password'),
                            Grid::make(2)
                                ->schema([
                                    TextInput::make('password')
                                        ->required(fn (string $operation): bool => $operation === 'create')
                                        ->minLength(8)
                                        ->maxLength(255)
                                        ->rule(Password::default())
                                        ->showAllValidationMessages()
                                        ->same('password_confirmation')
                                        ->password()
                                        ->revealable()
                                        ->autocomplete('new-password')
                                        ->dehydrated(fn (?string $state): bool => filled($state))
                                        ->live(debounce: 500)
                                        ->label('Password')
                                        ->belowContent(Schema::start([
                                            Action::make('generatePassword')
                                                ->label('Generate Password')
                                                ->action(function (Set $set): void {
                                                    $password = Str::password(16);
                                                    $set('password', $password);
                                                    $set('password_confirmation', $password);
                                                }),
                                        ])),
                                    TextInput::make('password_confirmation')
                                        ->required(fn (Get $get): bool => filled($get('password')))
                                        ->password()
                                        ->revealable()
                                        ->autocomplete('new-password')
                                        ->label('Password Confirmation')
                                        ->dehydrated(false),
                                ])
                                ->dense(false),
                        ])
                            ->dense(true),
                        CheckboxList::make('roles')
                            ->required()
                            ->minItems(1)
                            ->label('Roles')
                            ->relationship(
                                'roles',
                                'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->whereNot('name', RoleType::SuperAdmin),
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (Role $record): string => RoleType::from($record->name)->getLabel()
                            )
                            ->getOptionDescriptionFromRecordUsing(
                                fn (Role $record): string => RoleType::from($record->name)->getDescription()
                            )
                            ->columns(2),
                    ])
                    ->columns(1),
            ]);
    }
}
