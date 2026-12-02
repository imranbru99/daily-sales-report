<?php

namespace App\Filament\DeskWidgets;

use App\Models\DailySalesReportRecord;
use App\Models\DailySalesReportParty;
use App\Models\DailySalesReportCash;
use App\Models\DailySalesReportCrew;
use App\Models\DailySalesReportSupply;
use App\Models\DailySalesReportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Daily Sales Report', (string) DailySalesReportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Daily Sales Report', (string) DailySalesReportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Amberlane', (string) DailySalesReportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) DailySalesReportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Daily Sales Report', (string) DailySalesReportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Amberlane', (string) DailySalesReportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
