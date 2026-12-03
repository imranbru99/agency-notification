<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgencyNotificationRecord;
use App\Models\AgencyNotificationParty;
use App\Models\AgencyNotificationCash;
use App\Models\AgencyNotificationCrew;
use App\Models\AgencyNotificationSupply;
use App\Models\AgencyNotificationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Agency Notification', (string) AgencyNotificationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Agency Notification', (string) AgencyNotificationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetfield', (string) AgencyNotificationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) AgencyNotificationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Agency Notification', (string) AgencyNotificationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetfield', (string) AgencyNotificationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
