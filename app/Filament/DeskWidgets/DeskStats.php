<?php

namespace App\Filament\DeskWidgets;

use App\Models\GiftCardManagerRecord;
use App\Models\GiftCardManagerParty;
use App\Models\GiftCardManagerCash;
use App\Models\GiftCardManagerCrew;
use App\Models\GiftCardManagerSupply;
use App\Models\GiftCardManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Gift Card Manager', (string) GiftCardManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Gift Card Manager', (string) GiftCardManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Clearlane', (string) GiftCardManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) GiftCardManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Gift Card Manager', (string) GiftCardManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Clearlane', (string) GiftCardManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
