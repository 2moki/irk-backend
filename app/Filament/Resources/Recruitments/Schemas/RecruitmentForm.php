<?php

declare(strict_types=1);

namespace App\Filament\Resources\Recruitments\Schemas;

use App\Enums\BillingType;
use App\Filament\Resources\AcademicYears\Schemas\AcademicYearForm;
use App\Models\AcademicYear;
use App\Models\BillingGroup;
use App\Models\Major;
use App\Models\Recruitment;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class RecruitmentForm
{
    private static function usesBillingGroups(Get $get): bool
    {
        if (blank($get('academic_year_id'))) {
            return false;
        }

        return AcademicYear::query()
            ->find($get('academic_year_id'))
            ?->billing_type === BillingType::EACH_GROUP_SEPARATELY;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('start_date')
                    ->label(__('recruitments.start_date'))
                    ->native(false)
                    ->required(),

                DatePicker::make('end_date')
                    ->label(__('recruitments.end_date'))
                    ->native(false)
                    ->required()
                    ->after('start_date'),

                TextInput::make('slots')
                    ->label(__('recruitments.slots'))
                    ->required()
                    ->numeric()
                    ->minValue(1),

                TextInput::make('max_points')
                    ->label(__('recruitments.max_points'))
                    ->required()
                    ->numeric()
                    ->minValue(1),

                Select::make('academic_year_id')
                    ->label(trans_choice('Academic year', 1))
                    ->relationship(
                        name: 'academicYear',
                        titleAttribute: 'start_year',
                    )
                    ->createOptionForm(
                        fn (Schema $schema): Schema => AcademicYearForm::configure($schema)->columns()
                    )
                    ->required()
                    ->searchable()
                    ->optionsLimit(5)
                    ->preload()
                    ->live()
                    ->afterStateUpdated(
                        fn (Set $set) => $set('billing_group_id', null)
                    ),

                Select::make('billing_group_id')
                    ->label(__('Billing group'))
                    ->options(
                        fn (Get $get): array => BillingGroup::query()
                            ->where('academic_year_id', $get('academic_year_id'))
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->all()
                    )
                    ->visible(fn (Get $get): bool => self::usesBillingGroups($get))
                    ->required(fn (Get $get): bool => self::usesBillingGroups($get))
                    ->disabled(fn (Get $get): bool => blank($get('academic_year_id')))
                    ->rules(fn (Get $get): array => self::usesBillingGroups($get)
                        ? [
                            Rule::exists('billing_groups', 'id')
                                ->where('academic_year_id', $get('academic_year_id')),
                        ]
                        : []
                    )
                    ->searchable()
                    ->native(false),

                Select::make('major_id')
                    ->label(trans_choice('Major', 1))
                    ->relationship(
                        name: 'major',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->with('studyMode'),
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn (Major $major) => "{$major->name} ({$major->studyMode->name})"
                    )
                    ->required()
                    ->searchable()
                    ->optionsLimit(5)
                    ->preload(),

                Select::make('cost_id')
                    ->label(__('Price'))
                    ->native(false)
                    ->relationship('cost', 'price')
                    ->createOptionForm([
                        TextInput::make('price')
                            ->label(__('Price'))
                            ->required()
                            ->numeric()
                            ->unique(),
                    ])
                    ->prefixIcon(Heroicon::OutlinedCurrencyDollar)
                    ->suffix('zł')
                    ->required(),

                Toggle::make('is_suspended')
                    ->label(__('recruitments.is_suspended'))
                    ->hidden(
                        fn (?Recruitment $recruitment) => isset($recruitment)
                            && $recruitment->end_date < now()
                    ),
            ]);
    }
}