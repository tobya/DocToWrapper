<?php

namespace Tobya\Docto;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Tobya\Docto\Commands\DoctoCommand;

class DoctoServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('doctowrapper')
            ->hasConfigFile('docto')
         //   ->hasViews()
           // ->hasMigration('create_doctowrapper_table')
            //->hasCommand(DoctoCommand::class);
        ;
    }
}
