<?php

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\View;
use Noxo\FilamentActivityLog\Extensions\LogActions;
use Noxo\FilamentActivityLog\Loggers\Logger;
use Noxo\FilamentActivityLog\ResourceLogger\Field;
use Noxo\FilamentActivityLog\ResourceLogger\Types\BooleanEnum;
use Noxo\FilamentActivityLog\Tests\Fixtures\TestModel;
use Noxo\FilamentActivityLog\Tests\Fixtures\TestModelLogger;

it('registers the package views, translations and config', function (): void {
    expect(View::exists('filament-activity-log::list.index'))->toBeTrue()
        ->and(View::exists('filament-activity-log::list.tables.default'))->toBeTrue()
        ->and(View::exists('filament-activity-log::components.badge'))->toBeTrue()
        ->and(trans('filament-activity-log::activities.title'))->not->toBe('filament-activity-log::activities.title')
        ->and(config('filament-activity-log'))->toBeArray();
});

it('only targets Filament classes that exist in Filament 4', function (): void {
    $actions = app(LogActions::class);

    foreach ($actions->targets as $class => $handler) {
        expect(class_exists($class))->toBeTrue("{$class} does not exist")
            ->and(method_exists($actions, $handler))->toBeTrue("LogActions::{$handler}() does not exist");
    }
});

it('keeps the BooleanEnum contract', function (): void {
    expect(BooleanEnum::True)->toBeInstanceOf(HasColor::class)
        ->toBeInstanceOf(HasIcon::class)
        ->toBeInstanceOf(HasLabel::class)
        ->and(BooleanEnum::True->getColor())->toBe('success')
        ->and(BooleanEnum::False->getColor())->toBe('danger');
});

it('renders field values through the package components', function (): void {
    $default = Field::make('name')->display('Jane');
    $badge = Field::make('status')->badge()->display('Active');

    expect((string) $default)->toContain('Jane')
        ->and((string) $badge)->toContain('Active');
});

it('builds and reads the logger field definitions', function (): void {
    $logger = TestModelLogger::make(new TestModel(['name' => 'Jane']));

    expect($logger)->toBeInstanceOf(Logger::class)
        ->and($logger->getFieldByName('name'))->toBeInstanceOf(Field::class)
        ->and($logger->getFieldByName('active'))->toBeInstanceOf(Field::class)
        ->and($logger->getFieldByName('missing'))->toBeNull();
});
