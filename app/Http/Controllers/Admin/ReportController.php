<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DismissReportRequest;
use App\Models\Report;
use App\Services\ModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ReportController extends Controller
{
    public function __construct(
        protected ModerationService $moderationService
    ) {}

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'pending');
        $search = $request->query('q');
        $reports = $this->moderationService->getReports($status, $search);

        return view('admin.reports.index', compact('reports', 'status', 'search'));
    }

    public function dismiss(DismissReportRequest $request, Report $report): RedirectResponse
    {
        try {
            $this->moderationService->dismissReport($report, auth()->id(), $request->validated('reason'));

            return back()->with('success', "Laporan #{$report->id} berhasil diabaikan/ditutup.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
