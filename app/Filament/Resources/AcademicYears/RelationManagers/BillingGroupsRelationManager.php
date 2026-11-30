<?php

declare(strict_types=1);

namespace App\Filament\Resources\AcademicYears\RelationManagers;

use App\Enums\BillingType;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BillingGroupsRelationManager extends RelationManager
{
    protected static string $relationship = 'billingGroups';

    protected static ?string $title = 'Grupy rozliczeniowe';

    public static function getModelLabel(): string
    {
        return 'Grupa rozliczeniowa';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Grupy rozliczeniowe';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nazwa')
                    ->required()
                    ->maxLength(255),

                TextInput::make('price')
                    ->label('Cena grupy')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->prefix('PLN')
                    ->step(0.01),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nazwa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Cena grupy')
                    ->money('PLN')
                    ->sortable(),

                TextColumn::make('recruitments_count')
                    ->label('Liczba rekrutacji')
                    ->counts('recruitments'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Dodaj grupę rozliczeniową')
                    ->before(function (CreateAction $action): void {
                        $academicYear = $this->getOwnerRecord();

                        if (
                            $academicYear->billing_type !== BillingType::EACH_GROUP_SEPARATELY->value
                        ) {
                            Notification::make()
                                ->warning()
                                ->title('Nie można dodać grupy rozliczeniowej')
                                ->body('Zmień typ rozliczenia na „Każda grupa osobno”, aby móc dodawać grupy rozliczeniowe.')
                                ->persistent()
                                ->send();

                            $action->halt();
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edytuj'),

                DeleteAction::make()
                    ->label('Usuń'),
            ]);
    }
}
