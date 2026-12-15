<?php

namespace App\View\Composers;

use App\Services\ModerationService;
use Illuminate\View\View;

class AdminSidebarComposer
{
    public function __construct(
        protected ModerationService $moderationService
    ) {}

    public function compose(View $view): void
    {
        $counts = $this->moderationService->getSidebarCounts();

        $view->with([
            'sidebarPendingReviewsCount' => $counts['pending_reviews'],
            'sidebarPendingReportsCount' => $counts['pending_reports'],
            'sidebarTotalPlacesCount' => $counts['total_places'],
            'sidebarTotalReviewsCount' => $counts['total_reviews'],
        ]);
    }
}
