<?php

namespace App\Http\Controllers;

use App\Claim;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->middleware(['auth', 'verified']);
        $this->reportService = $reportService;
    }

    /**
     * Dashboard view with analytics overview
     */
    public function index(): View
    {
        $cacheKey = 'dashboard_analytics_' . auth()->id();

        $analytics = Cache::remember($cacheKey, 3600, function () {
            return [
                'total_claims' => Claim::count(),
                'claims_this_month' => Claim::whereMonth('created_at', Carbon::now()->month)->count(),
                'claims_this_week' => Claim::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
                'pending_claims' => Claim::where('status', 'pending')->count(),
                'approved_claims' => Claim::where('status', 'approved')->count(),
                'rejected_claims' => Claim::where('status', 'rejected')->count(),
                'recent_claims' => Claim::with('users')->latest()->limit(10)->get(),
                'monthly_trend' => $this->reportService->getMonthlyTrend(),
                'status_distribution' => $this->reportService->getStatusDistribution(),
            ];
        });

        return view('reports.dashboard', compact('analytics'));
    }

    /**
     * Claims report with advanced filtering
     */
    public function claims(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            return $this->reportService->getClaimsDataTable($request);
        }

        $filters = [
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'status' => $request->get('status'),
            'provider' => $request->get('provider'),
        ];

        return view('reports.claims', compact('filters'));
    }

    /**
     * Export claims report
     */
    public function exportClaims(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $request->validate([
            'format' => 'required|in:excel,pdf,csv',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        try {
            $filename = $this->reportService->exportClaims($request->all());
            return response()->download($filename)->deleteFileAfterSend();
        } catch (\Exception $e) {
            Log::error('Claims export failed: ' . $e->getMessage());
            return back()->with('error', 'Export failed. Please try again.');
        }
    }

    /**
     * Export dashboard data
     */
    public function exportDashboard(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'format' => 'required|in:excel,pdf,csv',
        ]);

        try {
            $filename = $this->reportService->exportDashboard($request->all());
            return response()->download($filename)->deleteFileAfterSend();
        } catch (\Exception $e) {
            Log::error('Dashboard export failed: ' . $e->getMessage());
            return back()->with('error', 'Export failed. Please try again.');
        }
    }

    /**
     * Analytics API endpoint
     */
    public function analytics(Request $request): JsonResponse
    {
        $request->validate([
            'period' => 'required|in:week,month,quarter,year',
            'metric' => 'required|in:claims,amount,status,provider',
        ]);

        $cacheKey = "analytics_{$request->period}_{$request->metric}_" . auth()->id();

        $data = Cache::remember($cacheKey, 1800, function () use ($request) {
            return $this->reportService->getAnalytics($request->period, $request->metric);
        });

        return response()->json($data);
    }

    /**
     * Real-time dashboard data
     */
    public function dashboardData(): JsonResponse
    {
        $data = [
            'claims_today' => Claim::whereDate('created_at', Carbon::today())->count(),
            'processing_queue' => Claim::where('status', 'processing')->count(),
            'latest_activity' => $this->reportService->getLatestActivity(),
            'system_alerts' => $this->reportService->getSystemAlerts(),
        ];

        return response()->json($data);
    }

    /**
     * Provider performance report
     */
    public function providerPerformance(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            return $this->reportService->getProviderPerformanceData($request);
        }

        $topProviders = Cache::remember('top_providers', 3600, function () {
            return $this->reportService->getTopProviders();
        });

        return view('reports.provider-performance', compact('topProviders'));
    }

    /**
     * Financial summary report
     */
    public function financialSummary(Request $request): View
    {
        $period = $request->get('period', 'month');

        $financial = Cache::remember("financial_summary_{$period}", 1800, function () use ($period) {
            return $this->reportService->getFinancialSummary($period);
        });

        return view('reports.financial-summary', compact('financial', 'period'));
    }

    /**
     * Custom report builder
     */
    public function customReport(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $request->validate([
                'columns' => 'required|array',
                'filters' => 'nullable|array',
                'date_range' => 'nullable|array',
            ]);

            return $this->reportService->buildCustomReport($request->all());
        }

        $availableColumns = $this->reportService->getAvailableColumns();
        $savedReports = $this->reportService->getSavedReports(auth()->id());

        return view('reports.custom-builder', compact('availableColumns', 'savedReports'));
    }
}
