<?php

namespace App\Filament\DeskWidgets;

use App\Models\LowStockAlertOpsRecord;
use App\Models\LowStockAlertOpsParty;
use App\Models\LowStockAlertOpsCash;
use App\Models\LowStockAlertOpsCrew;
use App\Models\LowStockAlertOpsSupply;
use App\Models\LowStockAlertOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Low Stock Alert', (string) LowStockAlertOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Low Stock Alert', (string) LowStockAlertOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverlane', (string) LowStockAlertOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) LowStockAlertOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Low Stock Alert', (string) LowStockAlertOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverlane', (string) LowStockAlertOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
