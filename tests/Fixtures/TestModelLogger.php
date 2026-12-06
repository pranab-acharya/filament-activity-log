<?php

namespace Noxo\FilamentActivityLog\Tests\Fixtures;

use Noxo\FilamentActivityLog\Loggers\Logger;
use Noxo\FilamentActivityLog\ResourceLogger\Field;
use Noxo\FilamentActivityLog\ResourceLogger\ResourceLogger;

class TestModelLogger extends Logger
{
    public static ?string $model = TestModel::class;

    public static function resource(ResourceLogger $logger): ResourceLogger
    {
        return $logger->fields([
            Field::make('name'),
            Field::make('active')->boolean(),
        ]);
    }
}
