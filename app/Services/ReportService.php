<?php

namespace App\Services;

use App\Claim;
use App\User;
use App\Provider;
use App\Exports\DashboardExport;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportService
{
    /**
     * Get claims data for DataTables
     */
    public function getClaimsDataTable(Request $request): JsonResponse
    {
        $query = Claim::with(['users', 'provider'])
            ->select('claims.*');

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('provider')) {
            $query->where('provider_id', $request->provider);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('patient_name', function (Claim $claim) {
                return $claim->users?->name ?? 'N/A';
            })
            ->addColumn('provider_name', function (Claim $claim) {
                return $claim->provider?->name ?? 'N/A';
            })
            ->addColumn('formatted_amount', function (Claim $claim) {
                return 'KES ' . number_format($claim->amount ?? 0, 2);
            })
            ->addColumn('status_badge', function (Claim $claim) {
                $colors = [
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger',
                    'processing' => 'info'
                ];
                $color = $colors[$claim->status] ?? 'secondary';
                return "<span class='badge bg-{$color}'>" . ucfirst($claim->status) . "</span>";
            })
            ->addColumn('actions', function (Claim $claim) {
                return "
                    <div class='btn-group' role='group'>
                        <button type='button' class='btn btn-sm btn-outline-primary' onclick='viewClaim({$claim->id})'>
                            <i class='fas fa-eye'></i>
                        </button>
                        <button type='button' class='btn btn-sm btn-outline-secondary' onclick='editClaim({$claim->id})'>
                            <i class='fas fa-edit'></i>
                        </button>
                        <button type='button' class='btn btn-sm btn-outline-info' onclick='downloadClaim({$claim->id})'>
                            <i class='fas fa-download'></i>
                        </button>
                    </div>
                ";
            })
            ->editColumn('created_at', function (Claim $claim) {
                return $claim->created_at->format('M d, Y H:i');
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    /**
     * Get monthly trend data
     */
    public function getMonthlyTrend(): array
    {
        $months = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            $data[] = Claim::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            'labels' => $months,
            'data' => $data
        ];
    }

    /**
     * Get status distribution
     */
    public function getStatusDistribution(): array
    {
        $distribution = Claim::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'labels' => array_keys($distribution),
            'data' => array_values($distribution)
        ];
    }

    /**
     * Export claims to various formats
     */
    public function exportClaims(array $params): string
    {
        $query = Claim::with(['users', 'provider']);

        // Apply filters
        if (!empty($params['date_from'])) {
            $query->whereDate('created_at', '>=', $params['date_from']);
        }

        if (!empty($params['date_to'])) {
            $query->whereDate('created_at', '<=', $params['date_to']);
        }

        if (!empty($params['status'])) {
            $query->where('status', $params['status']);
        }

        $claims = $query->get();

        $filename = 'claims_export_' . date('Y-m-d_H-i-s');

        switch ($params['format']) {
            case 'excel':
                return $this->exportToExcel($claims, $filename);
            case 'pdf':
                return $this->exportToPdf($claims, $filename);
            case 'csv':
                return $this->exportToCsv($claims, $filename);
            default:
                throw new \InvalidArgumentException('Unsupported export format');
        }
    }

    /**
     * Export dashboard data to various formats
     */
    public function exportDashboard(array $params): string
    {
        // Get dashboard analytics data
        $analytics = [
            'total_claims' => Claim::count(),
            'claims_this_month' => Claim::whereMonth('created_at', Carbon::now()->month)->count(),
            'claims_this_week' => Claim::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'pending_claims' => Claim::where('status', 'pending')->count(),
            'approved_claims' => Claim::where('status', 'approved')->count(),
            'rejected_claims' => Claim::where('status', 'rejected')->count(),
            'monthly_trend' => $this->getMonthlyTrend(),
            'status_distribution' => $this->getStatusDistribution(),
        ];

        $filename = 'dashboard_export_' . date('Y-m-d_H-i-s');

        switch ($params['format']) {
            case 'excel':
                return $this->exportDashboardToExcel($analytics, $filename);
            case 'pdf':
                return $this->exportDashboardToPdf($analytics, $filename);
            case 'csv':
                return $this->exportDashboardToCsv($analytics, $filename);
            default:
                throw new \InvalidArgumentException('Unsupported export format');
        }
    }

    /**
     * Get analytics data based on period and metric
     */
    public function getAnalytics(string $period, string $metric): array
    {
        $query = Claim::query();

        // Apply period filter
        switch ($period) {
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month);
                break;
            case 'quarter':
                $query->whereBetween('created_at', [Carbon::now()->startOfQuarter(), Carbon::now()->endOfQuarter()]);
                break;
            case 'year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
        }

        // Generate data based on metric
        switch ($metric) {
            case 'claims':
                return $this->getClaimsAnalytics($query, $period);
            case 'amount':
                return $this->getAmountAnalytics($query, $period);
            case 'status':
                return $this->getStatusAnalytics($query);
            case 'provider':
                return $this->getProviderAnalytics($query);
            default:
                return [];
        }
    }

    /**
     * Get latest activity
     */
    public function getLatestActivity(): Collection
    {
        return Claim::with(['users', 'provider'])
            ->latest()
            ->limit(20)
            ->get()
            ->map(function ($claim) {
                return [
                    'id' => $claim->id,
                    'type' => 'claim',
                    'description' => "Claim #{$claim->id} {$claim->status}",
                    'patient' => $claim->users?->name,
                    'provider' => $claim->provider?->name,
                    'amount' => $claim->amount,
                    'time' => $claim->created_at->diffForHumans(),
                    'timestamp' => $claim->created_at->toISOString()
                ];
            });
    }

    /**
     * Get system alerts
     */
    public function getSystemAlerts(): array
    {
        $alerts = [];

        // Check for high volume of pending claims
        $pendingCount = Claim::where('status', 'pending')->count();
        if ($pendingCount > 100) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "High volume of pending claims: {$pendingCount}",
                'action' => 'review_claims'
            ];
        }

        // Check for old unprocessed claims
        $oldClaims = Claim::where('status', 'pending')
            ->where('created_at', '<', Carbon::now()->subDays(30))
            ->count();

        if ($oldClaims > 0) {
            $alerts[] = [
                'type' => 'danger',
                'message' => "{$oldClaims} claims pending for over 30 days",
                'action' => 'process_old_claims'
            ];
        }

        return $alerts;
    }

    /**
     * Get provider performance data
     */
    public function getProviderPerformanceData(Request $request): JsonResponse
    {
        $query = Provider::withCount(['claims'])
            ->with(['claims' => function ($q) {
                $q->select('provider_id', DB::raw('AVG(amount) as avg_amount'))
                    ->groupBy('provider_id');
            }]);

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('total_claims', function (Provider $provider) {
                return $provider->claims_count;
            })
            ->addColumn('average_amount', function (Provider $provider) {
                $avg = $provider->claims->first()?->avg_amount ?? 0;
                return 'KES ' . number_format($avg, 2);
            })
            ->addColumn('performance_score', function (Provider $provider) {
                // Calculate a simple performance score
                $score = min(100, ($provider->claims_count * 10) + 50);
                return $score . '%';
            })
            ->make(true);
    }

    /**
     * Get top providers
     */
    public function getTopProviders(): Collection
    {
        return Provider::withCount('claims')
            ->orderBy('claims_count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get financial summary
     */
    public function getFinancialSummary(string $period): array
    {
        $query = Claim::query();

        switch ($period) {
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month);
                break;
            case 'quarter':
                $query->whereBetween('created_at', [Carbon::now()->startOfQuarter(), Carbon::now()->endOfQuarter()]);
                break;
            case 'year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
        }

        return [
            'total_amount' => $query->sum('amount') ?? 0,
            'average_claim' => $query->avg('amount') ?? 0,
            'approved_amount' => $query->where('status', 'approved')->sum('amount') ?? 0,
            'pending_amount' => $query->where('status', 'pending')->sum('amount') ?? 0,
            'rejected_amount' => $query->where('status', 'rejected')->sum('amount') ?? 0,
        ];
    }

    /**
     * Build custom report
     */
    public function buildCustomReport(array $params): JsonResponse
    {
        $query = Claim::with(['users', 'provider']);

        // Apply filters
        if (!empty($params['filters'])) {
            foreach ($params['filters'] as $filter) {
                $query->where($filter['field'], $filter['operator'], $filter['value']);
            }
        }

        // Apply date range
        if (!empty($params['date_range'])) {
            $query->whereBetween('created_at', [
                $params['date_range']['start'],
                $params['date_range']['end']
            ]);
        }

        // Select specified columns
        $columns = $params['columns'] ?? ['*'];
        $query->select($columns);

        return DataTables::of($query)->make(true);
    }

    /**
     * Get available columns for custom reports
     */
    public function getAvailableColumns(): array
    {
        return [
            'claims.id' => 'Claim ID',
            'claims.amount' => 'Amount',
            'claims.status' => 'Status',
            'claims.created_at' => 'Created Date',
            'users.name' => 'Patient Name',
            'providers.name' => 'Provider Name',
        ];
    }

    /**
     * Get saved reports for user
     */
    public function getSavedReports(int $userId): Collection
    {
        // This would typically come from a saved_reports table
        return collect([]);
    }

    // Private helper methods
    private function exportToExcel(Collection $claims, string $filename): string
    {
        // Implementation for Excel export
        // This would use Maatwebsite\Excel
        return storage_path("app/exports/{$filename}.xlsx");
    }

    private function exportToPdf(Collection $claims, string $filename): string
    {
        // Implementation for PDF export
        // This would use a PDF library like DomPDF
        return storage_path("app/exports/{$filename}.pdf");
    }

    private function exportToCsv(Collection $claims, string $filename): string
    {
        // Implementation for CSV export
        return storage_path("app/exports/{$filename}.csv");
    }

    private function getClaimsAnalytics($query, string $period): array
    {
        // Generate claims analytics data
        return [
            'total' => $query->count(),
            'trend' => [], // Implementation would generate trend data
        ];
    }

    private function getAmountAnalytics($query, string $period): array
    {
        // Generate amount analytics data
        return [
            'total' => $query->sum('amount') ?? 0,
            'average' => $query->avg('amount') ?? 0,
            'trend' => [], // Implementation would generate trend data
        ];
    }

    private function getStatusAnalytics($query): array
    {
        return $query->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    private function getProviderAnalytics($query): array
    {
        return $query->join('providers', 'claims.provider_id', '=', 'providers.id')
            ->select('providers.name', DB::raw('count(*) as count'))
            ->groupBy('providers.name')
            ->pluck('count', 'name')
            ->toArray();
    }

    private function exportDashboardToExcel(array $analytics, string $filename): string
    {
        // Create exports directory if it doesn't exist
        $directory = storage_path("app/exports");
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $filePath = storage_path("app/exports/{$filename}.xlsx");

        // Export using the beautiful DashboardExport class
        Excel::store(new DashboardExport($analytics), "exports/{$filename}.xlsx");

        return $filePath;
    }

    private function exportDashboardToPdf(array $analytics, string $filename): string
    {
        // Create exports directory if it doesn't exist
        $directory = storage_path("app/exports");
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $filePath = storage_path("app/exports/{$filename}.pdf");

        // Generate PDF using the beautiful template
        $pdf = Pdf::loadView('exports.dashboard-pdf', compact('analytics'))
            ->setPaper('a4', 'portrait')
            ->setOption('dpi', 150)
            ->setOption('defaultFont', 'sans-serif')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);

        $pdf->save($filePath);

        return $filePath;
    }

    private function exportDashboardToCsv(array $analytics, string $filename): string
    {
        // Create exports directory if it doesn't exist
        $directory = storage_path("app/exports");
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $filePath = storage_path("app/exports/{$filename}.csv");
        $file = fopen($filePath, 'w');

        // Write beautiful CSV header
        fputcsv($file, ['=== 📊 DASHBOARD ANALYTICS REPORT ==='], ',', '"', '\\');
        fputcsv($file, ['Generated on: ' . date('F j, Y \a\t g:i A')], ',', '"', '\\');
        fputcsv($file, [''], ',', '"', '\\'); // Empty line

        // Write Key Performance Indicators
        fputcsv($file, ['📈 KEY PERFORMANCE INDICATORS'], ',', '"', '\\');
        fputcsv($file, ['Metric', 'Value', 'Icon'], ',', '"', '\\');
        fputcsv($file, ['Total Claims', number_format($analytics['total_claims']), '🎯'], ',', '"', '\\');
        fputcsv($file, ['Claims This Month', number_format($analytics['claims_this_month']), '📅'], ',', '"', '\\');
        fputcsv($file, ['Claims This Week', number_format($analytics['claims_this_week']), '⏰'], ',', '"', '\\');
        fputcsv($file, [''], ',', '"', '\\'); // Empty line

        // Write Status Distribution
        fputcsv($file, ['🎯 STATUS DISTRIBUTION'], ',', '"', '\\');
        fputcsv($file, ['Status', 'Count', 'Icon'], ',', '"', '\\');
        fputcsv($file, ['Pending Claims', number_format($analytics['pending_claims']), '⏳'], ',', '"', '\\');
        fputcsv($file, ['Approved Claims', number_format($analytics['approved_claims']), '✅'], ',', '"', '\\');
        fputcsv($file, ['Rejected Claims', number_format($analytics['rejected_claims']), '❌'], ',', '"', '\\');
        fputcsv($file, [''], ',', '"', '\\'); // Empty line

        // Write Monthly Trend if available
        if (isset($analytics['monthly_trend']['labels']) && count($analytics['monthly_trend']['labels']) > 0) {
            fputcsv($file, ['📅 MONTHLY TREND ANALYSIS'], ',', '"', '\\');
            fputcsv($file, ['Month', 'Claims Count', 'Growth %', 'Trend'], ',', '"', '\\');

            foreach ($analytics['monthly_trend']['labels'] as $index => $month) {
                $current = $analytics['monthly_trend']['data'][$index] ?? 0;
                $previous = $analytics['monthly_trend']['data'][$index - 1] ?? 0;
                $growth = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;

                $trendIcon = '📈';
                if ($growth < 0) $trendIcon = '📉';
                if ($growth == 0) $trendIcon = '➡️';

                fputcsv($file, [
                    $month,
                    number_format($current),
                    number_format($growth, 1) . '%',
                    $trendIcon
                ], ',', '"', '\\');
            }
            fputcsv($file, [''], ',', '"', '\\'); // Empty line
        }

        // Write Status Distribution Details
        if (isset($analytics['status_distribution']['labels']) && count($analytics['status_distribution']['labels']) > 0) {
            fputcsv($file, ['🔍 DETAILED STATUS BREAKDOWN'], ',', '"', '\\');
            fputcsv($file, ['Status', 'Count', 'Percentage', 'Icon'], ',', '"', '\\');

            $total = array_sum($analytics['status_distribution']['data']);
            foreach ($analytics['status_distribution']['labels'] as $index => $status) {
                $count = $analytics['status_distribution']['data'][$index] ?? 0;
                $percentage = $total > 0 ? ($count / $total) * 100 : 0;

                $icon = '📋';
                switch ($status) {
                    case 'pending': $icon = '⏳'; break;
                    case 'approved': $icon = '✅'; break;
                    case 'rejected': $icon = '❌'; break;
                    case 'processing': $icon = '🔄'; break;
                }

                fputcsv($file, [
                    ucfirst($status),
                    number_format($count),
                    number_format($percentage, 1) . '%',
                    $icon
                ], ',', '"', '\\');
            }
        }

        // Write footer
        fputcsv($file, [''], ',', '"', '\\'); // Empty line
        fputcsv($file, ['🏢 Claims Management System'], ',', '"', '\\');
        fputcsv($file, ['Professional Analytics Dashboard Report'], ',', '"', '\\');
        fputcsv($file, ['Confidential Document • ' . date('Y')], ',', '"', '\\');

        fclose($file);

        return $filePath;
    }
}