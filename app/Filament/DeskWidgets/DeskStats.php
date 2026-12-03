<?php

namespace App\Filament\DeskWidgets;

use App\Models\EmployeePortalRecord;
use App\Models\EmployeePortalParty;
use App\Models\EmployeePortalCash;
use App\Models\EmployeePortalCrew;
use App\Models\EmployeePortalSupply;
use App\Models\EmployeePortalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Employee Portal', (string) EmployeePortalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Employee Portal', (string) EmployeePortalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicwest', (string) EmployeePortalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) EmployeePortalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Employee Portal', (string) EmployeePortalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicwest', (string) EmployeePortalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
