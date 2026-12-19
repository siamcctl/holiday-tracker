<?php

namespace App\Filament\Resources\Holidays\Widgets;

use App\Models\Holiday;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Contracts\HasForms;
use Filament\Widgets\Widget;
use Illuminate\Contracts\View\View;

class LatestNoticeWidget extends Widget implements HasActions, HasForms
{

    use InteractsWithActions;
    use InteractsWithForms;

    protected string $view = 'filament.resources.holidays.widgets.latest-notice-widget';

    protected int | string | array $columnSpan = 'full';

    // protected static bool $isDiscovered = false;

    public function getLatestHolidayNoticeProperty(): ?Holiday
    {
        return Holiday::query()
            ->where('status', 1)
            ->latest()
            ->first();
    }

    public function viewHolidayNoticeAction(): Action
    {
        return Action::make('viewHolidayNotice')
            ->label('View')
            ->icon('heroicon-o-eye')
            ->link()
            ->color('primary')
            ->modalHeading(fn() => $this->latestHolidayNotice?->title ?? 'Holiday Notice Details')
            ->modalSubmitAction(false) // শুধু দেখার জন্য তাই Submit বাটন বন্ধ রাখা হলো
            ->modalCancelActionLabel('Close')
            ->modalContent(fn(): View => view(
                'filament.resources.holidays.widgets.notice-modal-content',
                ['holiday_notice' => $this->latestHolidayNotice]
            ));
    }
}
