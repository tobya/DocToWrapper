<?php

namespace Tobya\Docto\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Tobya\Docto\Docto
 */
class Docto extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Tobya\Docto\Docto::class;
    }
}
