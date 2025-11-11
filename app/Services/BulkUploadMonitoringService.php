<?php

namespace App\Services;

use App\BulkUpload;
use App\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Carbon\Carbon;

/**
 * Comprehensive monitoring service for bulk upload operations
 * Provides real-time metrics, performance tracking, and system health monitoring
 */
class BulkUploadMonitoringService
{
    /**
     * Get comprehensive system dashboard data
     */
    public function getDashboardData(): array
    {
        return [
            'overview' => $this->getSystemOverview(),
            'performance' => $this->getPerformanceMetrics(),
            'queue_status' => $this->getQueueStatus(),
            'error_summary' => $this->getErrorSummary(),
            'recent_activity' => $this->getRecentActivity(),
            'system_health' => $this->getSystemHealth(),
            'user_activity' => $this->getUserActivity(),
            'trends' => $this->getTrends()
        ];
    }

    /**
     * Get system overview statistics
     */
    public function getSystemOverview(): array
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'total_uploads' => BulkUpload::count(),
            'today' => [
                'uploads' => BulkUpload::whereDate('created_at', $today)->count(),
                'completed' => BulkUpload::whereDate('completed_at', $today)->count(),
                'failed' => BulkUpload::whereDate('created_at', $today)->where('status', 'failed')->count(),
                'processing' => BulkUpload::whereIn('status', ['processing', 'validating', 'extracting'])->count()
            ],
            'week' => [
                'uploads' => BulkUpload::where('created_at', '>=', $thisWeek)->count(),
                'completed' => BulkUpload::where('completed_at', '>=', $thisWeek)->count(),
                'avg_processing_time' => $this->getAverageProcessingTime($thisWeek)
            ],
            'month' => [
                'uploads' => BulkUpload::where('created_at', '>=', $thisMonth)->count(),
                'completed' => BulkUpload::where('completed_at', '>=', $thisMonth)->count(),
                'total_claims_processed' => $this->getTotalClaimsProcessed($thisMonth)
            ]
        ];
    }

    /**
     * Get performance metrics
     */
    public function getPerformanceMetrics(): array
    {
        $cached = Cache::get('bulk_upload_performance_metrics');
        if ($cached && $cached['generated_at'] > Carbon::now()->subMinutes(5)) {
            return $cached;
        }

        $metrics = [
            'processing_times' => $this->getProcessingTimeMetrics(),
            'throughput' => $this->getThroughputMetrics(),
            'memory_usage' => $this->getMemoryUsageMetrics(),
            'file_sizes' => $this->getFileSizeMetrics(),
            'success_rates' => $this->getSuccessRateMetrics(),
            'generated_at' => Carbon::now()
        ];

        Cache::put('bulk_upload_performance_metrics', $metrics, 300); // 5 minutes

        return $metrics;
    }

    /**
     * Get queue status information
     */
    public function getQueueStatus(): array
    {
        $queueConfig = config('bulk-upload.queues', []);
        $status = [];

        foreach ($queueConfig as $queueName => $config) {
            $queueKey = $config['queue'] ?? $queueName;
            $connection = $config['connection'] ?? 'redis';

            $status[$queueName] = [
                'name' => $queueKey,
                'connection' => $connection,
                'pending_jobs' => $this->getQueueLength($connection, $queueKey),
                'workers' => $config['workers'] ?? 1,
                'timeout' => $config['timeout'] ?? 300,
                'memory_limit' => $config['memory_limit'] ?? 256,
                'failed_jobs' => $this->getFailedJobsCount($queueKey),
                'last_processed' => $this->getLastProcessedTime($queueKey)
            ];
        }

        return $status;
    }

    /**
     * Get error summary
     */
    public function getErrorSummary(): array
    {
        $errorStats = Cache::get('bulk_upload_error_stats', [
            'total_errors' => 0,
            'by_type' => [],
            'by_severity' => [],
            'last_updated' => null
        ]);

        $recentErrors = $this->getRecentErrors();
        $errorTrends = $this->getErrorTrends();

        return [
            'statistics' => $errorStats,
            'recent_errors' => $recentErrors,
            'trends' => $errorTrends,
            'top_error_types' => $this->getTopErrorTypes(),
            'resolution_rates' => $this->getErrorResolutionRates()
        ];
    }

    /**
     * Get recent activity
     */
    public function getRecentActivity(): array
    {
        $recentUploads = BulkUpload::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($upload) {
                return [
                    'id' => $upload->id,
                    'user' => $upload->user->name ?? 'Unknown',
                    'filename' => $upload->filename,
                    'status' => $upload->status,
                    'created_at' => $upload->created_at,
                    'processing_time' => $upload->completed_at ?
                        $upload->created_at->diffInMinutes($upload->completed_at) : null
                ];
            });

        return [
            'recent_uploads' => $recentUploads,
            'status_distribution' => $this->getStatusDistribution(),
            'active_sessions' => $this->getActiveSessions()
        ];
    }

    /**
     * Get system health indicators
     */
    public function getSystemHealth(): array
    {
        $health = [
            'overall_status' => 'healthy',
            'indicators' => [],
            'warnings' => [],
            'last_checked' => Carbon::now()
        ];

        // Check queue health
        $queueHealth = $this->checkQueueHealth();
        $health['indicators']['queues'] = $queueHealth;
        if (!$queueHealth['healthy']) {
            $health['warnings'][] = 'Queue system issues detected';
            $health['overall_status'] = 'warning';
        }

        // Check disk space
        $diskHealth = $this->checkDiskSpace();
        $health['indicators']['disk_space'] = $diskHealth;
        if (!$diskHealth['healthy']) {
            $health['warnings'][] = 'Low disk space detected';
            $health['overall_status'] = 'critical';
        }

        // Check error rates
        $errorHealth = $this->checkErrorRates();
        $health['indicators']['error_rates'] = $errorHealth;
        if (!$errorHealth['healthy']) {
            $health['warnings'][] = 'High error rates detected';
            if ($health['overall_status'] !== 'critical') {
                $health['overall_status'] = 'warning';
            }
        }

        // Check processing times
        $performanceHealth = $this->checkPerformanceHealth();
        $health['indicators']['performance'] = $performanceHealth;
        if (!$performanceHealth['healthy']) {
            $health['warnings'][] = 'Performance degradation detected';
            if ($health['overall_status'] === 'healthy') {
                $health['overall_status'] = 'warning';
            }
        }

        return $health;
    }

    /**
     * Get user activity metrics
     */
    public function getUserActivity(): array
    {
        $period = Carbon::now()->subDays(30);

        return [
            'top_users' => DB::table('bulk_uploads')
                ->join('users', 'bulk_uploads.user_id', '=', 'users.id')
                ->select('users.name', 'users.email', DB::raw('COUNT(*) as upload_count'))
                ->where('bulk_uploads.created_at', '>=', $period)
                ->groupBy('users.id', 'users.name', 'users.email')
                ->orderBy('upload_count', 'desc')
                ->limit(10)
                ->get(),
            'active_users_today' => DB::table('bulk_uploads')
                ->distinct('user_id')
                ->whereDate('created_at', Carbon::today())
                ->count(),
            'user_success_rates' => $this->getUserSuccessRates()
        ];
    }

    /**
     * Get trends data
     */
    public function getTrends(): array
    {
        return [
            'upload_volume' => $this->getUploadVolumeTrend(),
            'processing_times' => $this->getProcessingTimeTrend(),
            'success_rates' => $this->getSuccessRateTrend(),
            'error_frequency' => $this->getErrorFrequencyTrend()
        ];
    }

    // Helper methods for detailed metrics

    private function getAverageProcessingTime(Carbon $since): ?float
    {
        return BulkUpload::where('created_at', '>=', $since)
            ->whereNotNull('completed_at')
            ->get()
            ->avg(function ($upload) {
                return $upload->created_at->diffInMinutes($upload->completed_at);
            });
    }

    private function getTotalClaimsProcessed(Carbon $since): int
    {
        return DB::table('claims')
            ->where('created_at', '>=', $since)
            ->whereNotNull('batchno')
            ->count();
    }

    private function getProcessingTimeMetrics(): array
    {
        $completedUploads = BulkUpload::whereNotNull('completed_at')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->get();

        $processingTimes = $completedUploads->map(function ($upload) {
            return $upload->created_at->diffInMinutes($upload->completed_at);
        });

        return [
            'average' => $processingTimes->avg(),
            'median' => $processingTimes->median(),
            'min' => $processingTimes->min(),
            'max' => $processingTimes->max(),
            'percentile_90' => $processingTimes->percentile(90),
            'percentile_95' => $processingTimes->percentile(95)
        ];
    }

    private function getThroughputMetrics(): array
    {
        $now = Carbon::now();
        $periods = [
            'last_hour' => $now->copy()->subHour(),
            'last_24h' => $now->copy()->subDay(),
            'last_week' => $now->copy()->subWeek()
        ];

        $throughput = [];
        foreach ($periods as $period => $since) {
            $completed = BulkUpload::where('completed_at', '>=', $since)->count();
            $hours = $since->diffInHours($now);
            $throughput[$period] = $hours > 0 ? round($completed / $hours, 2) : 0;
        }

        return $throughput;
    }

    private function getMemoryUsageMetrics(): array
    {
        // This would typically come from application performance monitoring
        // For now, return current system memory info
        return [
            'current_usage' => memory_get_usage(true),
            'peak_usage' => memory_get_peak_usage(true),
            'limit' => $this->parseMemoryLimit(ini_get('memory_limit')),
            'usage_percentage' => round((memory_get_usage(true) / $this->parseMemoryLimit(ini_get('memory_limit'))) * 100, 2)
        ];
    }

    private function parseMemoryLimit(string $limit): int
    {
        $limit = trim($limit);
        $last = strtolower($limit[strlen($limit)-1]);
        $limit = (int) $limit;

        switch($last) {
            case 'g': $limit *= 1024;
            case 'm': $limit *= 1024;
            case 'k': $limit *= 1024;
        }

        return $limit;
    }

    private function getFileSizeMetrics(): array
    {
        $uploads = BulkUpload::where('created_at', '>=', Carbon::now()->subDays(7))
            ->whereNotNull('file_size')
            ->pluck('file_size');

        return [
            'average_size' => $uploads->avg(),
            'median_size' => $uploads->median(),
            'max_size' => $uploads->max(),
            'total_size' => $uploads->sum()
        ];
    }

    private function getSuccessRateMetrics(): array
    {
        $total = BulkUpload::where('created_at', '>=', Carbon::now()->subDays(7))->count();
        $successful = BulkUpload::where('created_at', '>=', Carbon::now()->subDays(7))
            ->where('status', 'completed')->count();

        return [
            'overall_rate' => $total > 0 ? round(($successful / $total) * 100, 2) : 0,
            'total_uploads' => $total,
            'successful_uploads' => $successful
        ];
    }

    private function getQueueLength(string $connection, string $queue): int
    {
        try {
            return \Queue::connection($connection)->size($queue);
        } catch (\Exception $e) {
            Log::error("Failed to get queue length", ['connection' => $connection, 'queue' => $queue]);
            return 0;
        }
    }

    private function getFailedJobsCount(string $queue): int
    {
        return DB::table('failed_jobs')
            ->where('queue', $queue)
            ->where('failed_at', '>=', Carbon::now()->subDay())
            ->count();
    }

    private function getLastProcessedTime(string $queue): ?Carbon
    {
        $lastJob = DB::table('jobs')
            ->where('queue', $queue)
            ->orderBy('created_at', 'desc')
            ->first();

        return $lastJob ? Carbon::createFromTimestamp($lastJob->created_at) : null;
    }

    private function getRecentErrors(): Collection
    {
        $errorKeys = Cache::get('bulk_upload_recent_errors', []);
        $errors = collect();

        foreach ($errorKeys as $errorId) {
            $errorData = Cache::get("bulk_upload_errors:{$errorId}");
            if ($errorData) {
                $errors->push($errorData);
            }
        }

        return $errors->sortByDesc('system_info.timestamp')->take(10);
    }

    private function getErrorTrends(): array
    {
        $metrics = Cache::get('bulk_upload_metrics', ['errors_by_hour' => []]);
        $trends = [];

        $hours = collect(range(23, 0))->map(function ($hour) {
            return Carbon::now()->subHours($hour)->format('Y-m-d H:00');
        });

        foreach ($hours as $hour) {
            $trends[] = [
                'hour' => $hour,
                'count' => $metrics['errors_by_hour'][$hour] ?? 0
            ];
        }

        return $trends;
    }

    private function getTopErrorTypes(): array
    {
        $errorStats = Cache::get('bulk_upload_error_stats', ['by_type' => []]);
        return collect($errorStats['by_type'])
            ->sortDesc()
            ->take(5)
            ->toArray();
    }

    private function getErrorResolutionRates(): array
    {
        // This would track how many errors were automatically resolved
        // For now, return placeholder data
        return [
            'auto_resolved' => 75,
            'manual_intervention' => 15,
            'unresolved' => 10
        ];
    }

    private function getStatusDistribution(): array
    {
        return BulkUpload::select('status', DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDay())
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    private function getActiveSessions(): array
    {
        $sessions = [];
        $sessionKeys = Cache::get('bulk_upload_active_sessions', []);

        foreach ($sessionKeys as $sessionId) {
            $sessionData = Cache::get("bulk_uploads:session:{$sessionId}");
            if ($sessionData) {
                $sessions[] = $sessionData;
            }
        }

        return $sessions;
    }

    private function checkQueueHealth(): array
    {
        $queueConfig = config('bulk-upload.queues', []);
        $unhealthyQueues = [];

        foreach ($queueConfig as $queueName => $config) {
            $queueKey = $config['queue'] ?? $queueName;
            $connection = $config['connection'] ?? 'redis';

            $pendingJobs = $this->getQueueLength($connection, $queueKey);
            $threshold = $config['workers'] * 10; // Threshold: 10x worker count

            if ($pendingJobs > $threshold) {
                $unhealthyQueues[] = $queueName;
            }
        }

        return [
            'healthy' => empty($unhealthyQueues),
            'unhealthy_queues' => $unhealthyQueues,
            'total_queues' => count($queueConfig)
        ];
    }

    private function checkDiskSpace(): array
    {
        $uploadPath = storage_path('app');
        $freeSpace = disk_free_space($uploadPath);
        $totalSpace = disk_total_space($uploadPath);
        $usagePercentage = round((($totalSpace - $freeSpace) / $totalSpace) * 100, 2);

        return [
            'healthy' => $usagePercentage < 90,
            'usage_percentage' => $usagePercentage,
            'free_space_gb' => round($freeSpace / 1024 / 1024 / 1024, 2),
            'total_space_gb' => round($totalSpace / 1024 / 1024 / 1024, 2)
        ];
    }

    private function checkErrorRates(): array
    {
        $errorStats = Cache::get('bulk_upload_error_stats', ['total_errors' => 0]);
        $totalUploads = BulkUpload::where('created_at', '>=', Carbon::now()->subDay())->count();

        $errorRate = $totalUploads > 0 ? ($errorStats['total_errors'] / $totalUploads) * 100 : 0;

        return [
            'healthy' => $errorRate < 10, // Less than 10% error rate
            'error_rate' => round($errorRate, 2),
            'total_errors' => $errorStats['total_errors'],
            'total_uploads' => $totalUploads
        ];
    }

    private function checkPerformanceHealth(): array
    {
        $avgProcessingTime = $this->getAverageProcessingTime(Carbon::now()->subDay());
        $threshold = 30; // 30 minutes threshold

        return [
            'healthy' => $avgProcessingTime === null || $avgProcessingTime < $threshold,
            'avg_processing_time' => $avgProcessingTime,
            'threshold_minutes' => $threshold
        ];
    }

    private function getUserSuccessRates(): array
    {
        return DB::table('bulk_uploads')
            ->join('users', 'bulk_uploads.user_id', '=', 'users.id')
            ->select(
                'users.name',
                DB::raw('COUNT(*) as total_uploads'),
                DB::raw('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as successful_uploads'),
                DB::raw('ROUND((SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as success_rate')
            )
            ->where('bulk_uploads.created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('users.id', 'users.name')
            ->having('total_uploads', '>=', 5) // Only users with 5+ uploads
            ->orderBy('success_rate', 'desc')
            ->limit(10)
            ->get()
            ->toArray();
    }

    private function getUploadVolumeTrend(): array
    {
        return collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::now()->subDays($daysAgo);
            return [
                'date' => $date->format('Y-m-d'),
                'count' => BulkUpload::whereDate('created_at', $date)->count()
            ];
        })->toArray();
    }

    private function getProcessingTimeTrend(): array
    {
        return collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::now()->subDays($daysAgo);
            $avgTime = $this->getAverageProcessingTime($date->copy()->startOfDay());

            return [
                'date' => $date->format('Y-m-d'),
                'avg_time_minutes' => $avgTime ? round($avgTime, 2) : null
            ];
        })->toArray();
    }

    private function getSuccessRateTrend(): array
    {
        return collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::now()->subDays($daysAgo);
            $total = BulkUpload::whereDate('created_at', $date)->count();
            $successful = BulkUpload::whereDate('created_at', $date)
                ->where('status', 'completed')->count();

            return [
                'date' => $date->format('Y-m-d'),
                'success_rate' => $total > 0 ? round(($successful / $total) * 100, 2) : null
            ];
        })->toArray();
    }

    private function getErrorFrequencyTrend(): array
    {
        $metrics = Cache::get('bulk_upload_metrics', ['errors_by_hour' => []]);

        return collect(range(23, 0))->map(function ($hoursAgo) {
            $hour = Carbon::now()->subHours($hoursAgo)->format('Y-m-d H:00');
            return [
                'hour' => $hour,
                'errors' => $metrics['errors_by_hour'][$hour] ?? 0
            ];
        })->toArray();
    }
}