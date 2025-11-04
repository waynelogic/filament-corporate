<?php

namespace Waynelogic\Corporate\Filament\Resources\Employees\Schemas;

use Exception;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class EmployeeForm
{
    /**
     * @throws Exception
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('ФИО')->schema([
                TextInput::make('last_name')
                    ->label('Фамилия')
                    ->prefixIcon(Heroicon::OutlinedArrowUturnRight),
                TextInput::make('name')
                    ->label('Имя')
                    ->prefixIcon(Heroicon::OutlinedArrowUturnUp)
                    ->required(),
                TextInput::make('middle_name')
                    ->label('Отчество')
                    ->prefixIcon(Heroicon::OutlinedArrowUturnLeft),
            ])->columns(3)->columnSpanFull()->heading(false)->compact(),
            TextInput::make('email')
                ->label('E-mail')
                ->prefixIcon(Heroicon::OutlinedEnvelopeOpen)
                ->email(),
            TextInput::make('phone')
                ->label('Телефон')
                ->prefixIcon(Heroicon::OutlinedPhone)
                ->tel(),
            TextInput::make('post')
                ->label('Должность')
                ->prefixIcon(Heroicon::OutlinedUserGroup),
            Select::make('department_id')
                ->label('Отдел')
                ->prefixIcon(Heroicon::OutlinedArchiveBox)
                ->relationship('department', 'name')
                ->native(false)
                ->preload(),
            Textarea::make('preview_text')
                ->label('Краткий текст')
                ->columnSpanFull(),
            SpatieMediaLibraryFileUpload::make('avatar')
                ->label('Аватар')
                ->collection('employee_avatars')
                ->image(),
            Toggle::make('is_active')
                ->label('Активность')
                ->onIcon('heroicon-s-power')
                ->default(true)
                ->required(),
        ]);
    }
}
