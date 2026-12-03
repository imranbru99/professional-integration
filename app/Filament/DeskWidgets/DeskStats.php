<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalIntegrationRecord;
use App\Models\ProfessionalIntegrationParty;
use App\Models\ProfessionalIntegrationCash;
use App\Models\ProfessionalIntegrationCrew;
use App\Models\ProfessionalIntegrationSupply;
use App\Models\ProfessionalIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Integration', (string) ProfessionalIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Integration', (string) ProfessionalIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Junipergate', (string) ProfessionalIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) ProfessionalIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Integration', (string) ProfessionalIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Junipergate', (string) ProfessionalIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
