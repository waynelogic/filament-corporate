<?php

namespace Waynelogic\Corporate\Filament\Resources\Departments\Schemas;

use Exception;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Waynelogic\Corporate\Models\Department;

class DepartmentForm
{
    /**
     * @throws Exception
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Group::make([
                Section::make('Основное')->schema([
                    TextInput::make('name')
                        ->label('Название')
                        ->prefixIcon(Heroicon::OutlinedTag)
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),

                    TextInput::make('slug')
                        ->label('Ссылка')
                        ->prefixIcon(Heroicon::OutlinedLink)
                        ->dehydrated()
                        ->maxLength(255)
                        ->unique(Department::class, 'slug', ignoreRecord: true),
                ])->columns(2)->columnSpanFull(),

                TextInput::make('phone')
                    ->label('Телефон')
                    ->prefixIcon(Heroicon::OutlinedPhone),
                TextInput::make('email')
                    ->label('E-mail')
                    ->prefixIcon(Heroicon::OutlinedEnvelopeOpen),
                TextInput::make('address')
                    ->label('Адрес')
                    ->prefixIcon(Heroicon::OutlinedMapPin),
                TextInput::make('coordinates')
                    ->label('Координаты')
                    ->prefixIcon(Heroicon::OutlinedMap),
                Textarea::make('preview_text')
                    ->label('Краткое описание')
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->label('Описание')
                    ->columnSpanFull(),

            ])->columns(2)->columnSpan(['lg' => 2]),

            Section::make('Параметры')->schema([
                TextInput::make('external_id')->label('Внешний идентификатор')
                    ->prefixIcon('heroicon-o-clipboard')
                    ->mask('********-****-****-****-************'),
                Select::make('parent_id')
                    ->label('Старший отдел')
                    ->relationship('parent', 'name')
                    ->preload(),
                Toggle::make('is_active')
                    ->label('Активность')
                    ->onIcon('heroicon-s-power')
                    ->default(true)
                    ->required(),
            ]),

        ])->columns(['lg' => 3]);
    }
}
