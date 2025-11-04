<?php

namespace Waynelogic\Corporate\Filament\Resources\Employees;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Waynelogic\Corporate\Filament\Resources\Employees\Pages\CreateEmployee;
use Waynelogic\Corporate\Filament\Resources\Employees\Pages\EditEmployee;
use Waynelogic\Corporate\Filament\Resources\Employees\Pages\ListEmployees;
use Waynelogic\Corporate\Filament\Resources\Employees\Schemas\EmployeeForm;
use Waynelogic\Corporate\Filament\Resources\Employees\Tables\EmployeesTable;
use Waynelogic\Corporate\Models\Employee;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;

    protected static string | UnitEnum | null $navigationGroup = 'Компания';

    protected static ?string $label = 'Сотрудник';

    protected static ?string $pluralLabel = 'Сотрудники';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::UserCircle;

    public static function form(Schema $schema): Schema
    {
        return EmployeeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmployeesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmployees::route('/'),
            'create' => CreateEmployee::route('/create'),
            'edit' => EditEmployee::route('/{record}/edit'),
        ];
    }
}
