<?php

namespace Waynelogic\Corporate\Filament\Resources\Employees\Pages;

use Filament\Resources\Pages\CreateRecord;
use Waynelogic\Corporate\Filament\Resources\Employees\EmployeeResource;

class CreateEmployee extends CreateRecord
{
    protected static string $resource = EmployeeResource::class;
}
