<?php

namespace App\Filament\Admin\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\Str;

class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel(false)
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
                        $this->getNameFormComponent()
                            ->string()
                            ->minLength(3),
                        Grid::make(2)
                            ->schema([
                                $this->getEmailFormComponent()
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
                            Text::make('Leave blank to keep your current password'),
                            Grid::make(2)
                                ->schema([
                                    $this->getPasswordFormComponent()
                                        ->minLength(8)
                                        ->maxLength(255)
                                        ->belowContent(Schema::start([
                                            Action::make('generatePassword')
                                                ->label('Generate Password')
                                                ->action(function (Set $set): void {
                                                    $password = Str::password(16);
                                                    $set('password', $password);
                                                    $set('passwordConfirmation', $password);
                                                }),
                                        ])),
                                    $this->getPasswordConfirmationFormComponent(),
                                    $this->getCurrentPasswordFormComponent(),
                                ])
                                ->dense(false),
                        ])
                            ->dense(true),
                    ])
                    ->columns(1),
            ]);
    }

    protected function afterSave(): void
    {
        $this->dispatch('refresh-topbar');
    }
}
