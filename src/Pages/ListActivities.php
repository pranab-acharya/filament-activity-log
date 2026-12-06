<?php

namespace Noxo\FilamentActivityLog\Pages;

use BackedEnum;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

abstract class ListActivities extends Page implements HasForms
{
    use Concerns\CanCollapse;
    use Concerns\HasListFilters;
    use Concerns\HasLogger;
    use Concerns\UrlHandling;
    use InteractsWithForms;
    use WithPagination;

    protected string $view = 'filament-activity-log::list.index';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-s-finger-print';

    /**
     * @var int|string|null
     */
    public $tableRecordsPerPage = null;

    public function getTitle(): string
    {
        return __('filament-activity-log::activities.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-activity-log::activities.title');
    }

    public function mount(): void
    {
        $this->fillFilters();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->compact()
                    ->columns(5)
                    ->schema([
                        $this->getDateRangeField(),
                        $this->getCauserField(),
                        $this->getSubjectTypeField(),
                        $this->getSubjectIDField(),
                        $this->getEventField(),
                    ]),
            ])
            ->debounce();
    }

    public function getActivities(): LengthAwarePaginator
    {
        $activityModel = config('activitylog.activity_model') ?? Activity::class;

        return $this->applyFilters($activityModel::with('causer')->latest())
            ->paginate(
                perPage: $this->getTableRecordsPerPage(),
                pageName: $this->getTablePaginationPageName(),
            )
            ->onEachSide(0);
    }

    public function updatedTableRecordsPerPage(): void
    {
        $this->tableRecordsPerPage = $this->getTableRecordsPerPage();

        $this->resetPage($this->getTablePaginationPageName());
    }

    public function getTableRecordsPerPage(): int
    {
        if (
            ! is_numeric($this->tableRecordsPerPage) ||
            ! in_array((int) $this->tableRecordsPerPage, $this->getTableRecordsPerPageSelectOptions(), true)
        ) {
            return $this->getDefaultTableRecordsPerPageSelectOption();
        }

        return (int) $this->tableRecordsPerPage;
    }

    public function getTablePaginationPageName(): string
    {
        return 'page';
    }

    protected function getDefaultTableRecordsPerPageSelectOption(): int
    {
        return 10;
    }

    /**
     * @return array<int>
     */
    protected function getTableRecordsPerPageSelectOptions(): array
    {
        return [10, 25, 50];
    }
}
