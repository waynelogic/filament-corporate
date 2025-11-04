<?php

namespace Waynelogic\Corporate\Filament\Resources\Departments;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Waynelogic\Corporate\Filament\Resources\Departments\Pages\CreateDepartment;
use Waynelogic\Corporate\Filament\Resources\Departments\Pages\EditDepartment;
use Waynelogic\Corporate\Filament\Resources\Departments\Pages\ListDepartments;
use Waynelogic\Corporate\Filament\Resources\Departments\RelationManagers\EmployeesRelationManager;
use Waynelogic\Corporate\Filament\Resources\Departments\Schemas\DepartmentForm;
use Waynelogic\Corporate\Filament\Resources\Departments\Tables\DepartmentsTable;
use Waynelogic\Corporate\Models\Department;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string | UnitEnum | null $navigationGroup = 'Компания';

    protected static ?string $label = 'Отдел';

    protected static ?string $pluralLabel = 'Отделы';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::ArchiveBox;

    public static function form(Schema $schema): Schema
    {
        return DepartmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DepartmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            EmployeesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDepartments::route('/'),
            'create' => CreateDepartment::route('/create'),
            'edit' => EditDepartment::route('/{record}/edit'),
        ];
    }
}
