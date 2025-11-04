<?php

namespace Waynelogic\Corporate;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class CorporateServiceProvider extends PackageServiceProvider
{
    protected static string $packageName = 'corporate';

    public function configurePackage(Package $package): void
    {
        $package->name(self::$packageName)
            ->runsMigrations()
            ->discoversMigrations();
    }
}
