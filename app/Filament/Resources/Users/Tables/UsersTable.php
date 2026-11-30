<?php

declare(strict_types=1);

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use App\Enums\Gender;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label('Imię')
                    ->searchable(),

                TextColumn::make('middle_name')
                    ->label('Drugie imię')
                    ->searchable(),

                TextColumn::make('last_name')
                    ->label('Nazwisko')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Adres e-mail')
                    ->searchable(),

                TextColumn::make('email_verified_at')
                    ->label('Data weryfikacji e-mail')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),

                TextColumn::make('phone_prefix')
                    ->label('Numer kierunkowy')
                    ->searchable(),

                TextColumn::make('phone_number')
                    ->label('Numer telefonu')
                    ->searchable(),

                TextColumn::make('pesel')
                    ->label('PESEL')
                    ->searchable(),

                TextColumn::make('document_number')
                    ->label('Numer dokumentu')
                    ->searchable(),

                TextColumn::make('date_of_birth')
                    ->label('Data urodzenia')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('gender')
    ->label('Płeć')
    ->badge()
    ->formatStateUsing(fn (?Gender $state): string => $state?->label() ?? '')
    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Data utworzenia')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Data aktualizacji')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Data usunięcia')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('address.id')
                    ->label('ID adresu zamieszkania')
                    ->searchable(),

                TextColumn::make('mailingAddress.id')
                    ->label('ID adresu korespondencyjnego')
                    ->searchable(),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label('Status usunięcia'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edytuj'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Usuń zaznaczone'),
                    ForceDeleteBulkAction::make()
                        ->label('Usuń trwale'),
                    RestoreBulkAction::make()
                        ->label('Przywróć zaznaczone'),
                ]),
            ]);
    }
}