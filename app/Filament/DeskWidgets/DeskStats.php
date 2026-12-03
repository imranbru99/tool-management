<?php

namespace App\Filament\DeskWidgets;

use App\Models\ToolManagementRecord;
use App\Models\ToolManagementParty;
use App\Models\ToolManagementCash;
use App\Models\ToolManagementCrew;
use App\Models\ToolManagementSupply;
use App\Models\ToolManagementDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Tool Management', (string) ToolManagementRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Tool Management', (string) ToolManagementParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedarforge', (string) ToolManagementCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) ToolManagementCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Tool Management', (string) ToolManagementSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedarforge', (string) ToolManagementDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
