<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Analytics';
    public function getColumnSpan(): int|string|array
    {
        return 6;
    }

    protected ?string $description = 'An overview of some analytics.';

    protected function getStats(): array
    {
        $users = User::count();
        return [
            Stat::make('All Users', $users)
                ->description('users Registered in website')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
            Stat::make('UnRead Comments', 456)
                ->description('unread comments count')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([1, 2, 5, 6, 0, 7, 5])
                ->color('danger'),
        ];
    }
}
