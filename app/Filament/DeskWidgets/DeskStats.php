<?php

namespace App\Filament\DeskWidgets;

use App\Models\SchoolComplianceRecord;
use App\Models\SchoolComplianceParty;
use App\Models\SchoolComplianceCash;
use App\Models\SchoolComplianceCrew;
use App\Models\SchoolComplianceSupply;
use App\Models\SchoolComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('School Compliance', (string) SchoolComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · School Compliance', (string) SchoolComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitroom', (string) SchoolComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) SchoolComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · School Compliance', (string) SchoolComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitroom', (string) SchoolComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
