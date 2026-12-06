<?php

use Filament\Facades\Filament;
use Filament\Schemas\Schema;
use Livewire\Livewire;
use Noxo\FilamentActivityLog\Tests\Fixtures\TestListActivities;
use Spatie\Activitylog\Models\Activity;

beforeEach(function (): void {
    Filament::setCurrentPanel('admin');
});

it('boots the activities page and builds the filter form', function (): void {
    $component = Livewire::test(TestListActivities::class);

    $component->assertSuccessful();

    expect($component->instance()->form)->toBeInstanceOf(Schema::class);
});

it('paginates activities with the default page size', function (): void {
    Activity::query()->create(['description' => 'created', 'event' => 'created']);

    $page = Livewire::test(TestListActivities::class)->instance();

    expect($page->getTableRecordsPerPage())->toBe(10)
        ->and($page->getActivities()->total())->toBe(1);
});

it('falls back to the default page size for unsupported values', function (): void {
    $component = Livewire::test(TestListActivities::class)
        ->set('tableRecordsPerPage', 999);

    expect($component->instance()->getTableRecordsPerPage())->toBe(10);
});
