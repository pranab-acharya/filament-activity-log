<?php

namespace Noxo\FilamentActivityLog\Extensions;

use Closure;
use Filament\Actions;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns;

class LogActions
{
    use Concerns\HasAssociations;
    use Concerns\HasCreated;
    use Concerns\HasDeleted;
    use Concerns\HasRestored;
    use Concerns\HasUpdated;

    /**
     * In Filament 4 the table and page actions are the same classes, so each
     * action is registered once and handles both contexts.
     *
     * @var array<class-string, string>
     */
    public array $targets = [
        // * ----------- Actions -----------
        // Actions\AssociateAction::class => 'associate',
        Actions\AttachAction::class => 'attach',
        Actions\CreateAction::class => 'create',
        Actions\DeleteAction::class => 'delete',
        Actions\DeleteBulkAction::class => 'deleteBulk',
        Actions\DetachAction::class => 'detach',
        Actions\DetachBulkAction::class => 'detachBulk',
        // Actions\DissociateAction::class => 'dissociate',
        // Actions\DissociateBulkAction::class => 'dissociateBulk',
        Actions\EditAction::class => 'edit',
        Actions\ForceDeleteAction::class => 'delete',
        Actions\ForceDeleteBulkAction::class => 'deleteBulk',
        Actions\ReplicateAction::class => 'create',
        Actions\RestoreAction::class => 'restore',
        Actions\RestoreBulkAction::class => 'restoreBulk',

        // * ----------- Editable Columns -----------
        Columns\CheckboxColumn::class => 'editableColumn',
        Columns\SelectColumn::class => 'editableColumn',
        Columns\TextInputColumn::class => 'editableColumn',
        Columns\ToggleColumn::class => 'editableColumn',
    ];

    public function configure(): void
    {
        foreach ($this->targets as $class => $action) {
            $class::configureUsing(Closure::fromCallable([$this, $action]));
        }
    }

    public function attach($action): void
    {
        $action->after(function ($livewire, $record): void {
            $this->logAttach($livewire, $record);
        });
    }

    public function detach($action): void
    {
        $action->after(function ($livewire, $record): void {
            $this->logDetach($livewire, $record);
        });
    }

    public function detachBulk($action): void
    {
        $action->after(function ($livewire, $records): void {
            $records->each(fn ($record) => $this->logDetach($livewire, $record));
        });
    }

    public function editableColumn($column): void
    {
        $column->beforeStateUpdated(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerBefore($livewire, $record)
                : $this->logRecordBefore($record);
        });

        $column->afterStateUpdated(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerAfter($livewire, $record)
                : $this->logRecordAfter($record);
        });
    }

    public function create($action): void
    {
        $action->after(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerCreated($livewire, $record)
                : $this->logRecordCreated($record);
        });
    }

    public function delete($action): void
    {
        $action->before(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerDeleted($livewire, $record)
                : $this->logRecordDeleted($record);
        });
    }

    public function deleteBulk($action): void
    {
        $action->before(function ($livewire, $records): void {
            $livewire instanceof RelationManager
                ? $records->each(fn ($record) => $this->logManagerDeleted($livewire, $record))
                : $records->each(fn ($record) => $this->logRecordDeleted($record));
        });
    }

    public function edit($action): void
    {
        $action->beforeFormValidated(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerBefore($livewire, $record)
                : $this->logRecordBefore($record);
        });

        $action->after(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerAfter($livewire, $record)
                : $this->logRecordAfter($record);
        });
    }

    public function restore($action): void
    {
        $action->after(function ($livewire, $record): void {
            $livewire instanceof RelationManager
                ? $this->logManagerRestored($livewire, $record)
                : $this->logRecordRestored($record);
        });
    }

    public function restoreBulk($action): void
    {
        $action->after(function ($livewire, $records): void {
            $livewire instanceof RelationManager
                ? $records->each(fn ($record) => $this->logManagerRestored($livewire, $record))
                : $records->each(fn ($record) => $this->logRecordRestored($record));
        });
    }
}
