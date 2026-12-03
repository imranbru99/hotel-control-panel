<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelControlPanelRecord;
use App\Models\HotelControlPanelParty;
use App\Models\HotelControlPanelCash;
use App\Models\HotelControlPanelCrew;
use App\Models\HotelControlPanelSupply;
use App\Models\HotelControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel Control Panel', (string) HotelControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel Control Panel', (string) HotelControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmmill', (string) HotelControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) HotelControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel Control Panel', (string) HotelControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmmill', (string) HotelControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
