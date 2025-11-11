<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Color;

class DashboardExport implements WithMultipleSheets
{
    protected $analytics;

    public function __construct(array $analytics)
    {
        $this->analytics = $analytics;
    }

    public function sheets(): array
    {
        return [
            new DashboardSummarySheet($this->analytics),
            new MonthlyTrendSheet($this->analytics),
            new StatusDistributionSheet($this->analytics),
        ];
    }
}

class DashboardSummarySheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, ShouldAutoSize
{
    protected $analytics;

    public function __construct(array $analytics)
    {
        $this->analytics = $analytics;
    }

    public function array(): array
    {
        return [
            ['📊 Key Performance Indicators', '', ''],
            ['Total Claims', number_format($this->analytics['total_claims']), '🎯'],
            ['Claims This Month', number_format($this->analytics['claims_this_month']), '📅'],
            ['Claims This Week', number_format($this->analytics['claims_this_week']), '⏰'],
            ['', '', ''],
            ['🎯 Status Overview', '', ''],
            ['Pending Claims', number_format($this->analytics['pending_claims']), '⏳'],
            ['Approved Claims', number_format($this->analytics['approved_claims']), '✅'],
            ['Rejected Claims', number_format($this->analytics['rejected_claims']), '❌'],
            ['', '', ''],
            ['📈 Performance Insights', '', ''],
            ['Approval Rate', $this->calculateApprovalRate() . '%', '📊'],
            ['Processing Efficiency', $this->calculateEfficiency(), '⚡'],
            ['Report Generated', date('F j, Y \a\t g:i A'), '📅'],
        ];
    }

    public function headings(): array
    {
        return [
            '🏢 DASHBOARD ANALYTICS REPORT',
            'Value',
            'Icon'
        ];
    }

    public function title(): string
    {
        return '📊 Dashboard Summary';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,
            'B' => 20,
            'C' => 8,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Title row styling
        $sheet->getStyle('A1:C1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_GRADIENT_LINEAR,
                'startColor' => ['rgb' => '667eea'],
                'endColor' => ['rgb' => '764ba2'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Section headers styling
        $sheet->getStyle('A2:C2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => '2c3e50'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'e8f4f8'],
            ],
        ]);

        $sheet->getStyle('A6:C6')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => '2c3e50'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'fff2e8'],
            ],
        ]);

        $sheet->getStyle('A11:C11')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => '2c3e50'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'e8f8e8'],
            ],
        ]);

        // Data rows styling
        $dataRanges = ['A3:C4', 'A7:C9', 'A12:C14'];
        foreach ($dataRanges as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => [
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'f8f9fa'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'dee2e6'],
                    ],
                ],
            ]);
        }

        // Value column styling
        $sheet->getStyle('B3:B14')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '667eea'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Icon column styling
        $sheet->getStyle('C3:C14')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'font' => [
                'size' => 14,
            ],
        ]);

        // Set row heights
        $sheet->getRowDimension(1)->setRowHeight(40);
        $sheet->getRowDimension(2)->setRowHeight(30);
        $sheet->getRowDimension(6)->setRowHeight(30);
        $sheet->getRowDimension(11)->setRowHeight(30);

        return $sheet;
    }

    private function calculateApprovalRate(): string
    {
        $total = $this->analytics['approved_claims'] + $this->analytics['rejected_claims'];
        if ($total == 0) return '0.0';
        return number_format(($this->analytics['approved_claims'] / $total) * 100, 1);
    }

    private function calculateEfficiency(): string
    {
        $total = $this->analytics['total_claims'];
        $processed = $this->analytics['approved_claims'] + $this->analytics['rejected_claims'];
        if ($total == 0) return 'N/A';
        return number_format(($processed / $total) * 100, 1) . '% Processed';
    }
}

class MonthlyTrendSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, ShouldAutoSize
{
    protected $analytics;

    public function __construct(array $analytics)
    {
        $this->analytics = $analytics;
    }

    public function array(): array
    {
        $data = [];

        if (isset($this->analytics['monthly_trend']['labels'])) {
            foreach ($this->analytics['monthly_trend']['labels'] as $index => $month) {
                $current = $this->analytics['monthly_trend']['data'][$index] ?? 0;
                $previous = $this->analytics['monthly_trend']['data'][$index - 1] ?? 0;
                $growth = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;

                $trendIcon = '📈';
                if ($growth < 0) $trendIcon = '📉';
                if ($growth == 0) $trendIcon = '➡️';

                $data[] = [
                    $month,
                    number_format($current),
                    number_format($growth, 1) . '%',
                    $trendIcon,
                    $this->getPerformanceRating($current)
                ];
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            '📅 Month',
            '📊 Claims Count',
            '📈 Growth %',
            '📊 Trend',
            '⭐ Rating'
        ];
    }

    public function title(): string
    {
        return '📅 Monthly Trends';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 15,
            'C' => 12,
            'D' => 10,
            'E' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_GRADIENT_LINEAR,
                'startColor' => ['rgb' => '667eea'],
                'endColor' => ['rgb' => '764ba2'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Data styling
        $lastRow = count($this->array()) + 1;
        $sheet->getStyle("A2:E{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'dee2e6'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Alternating row colors
        for ($i = 2; $i <= $lastRow; $i++) {
            $color = ($i % 2 == 0) ? 'f8f9fa' : 'ffffff';
            $sheet->getStyle("A{$i}:E{$i}")->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $color],
                ],
            ]);
        }

        $sheet->getRowDimension(1)->setRowHeight(35);

        return $sheet;
    }

    private function getPerformanceRating($count): string
    {
        if ($count >= 100) return '⭐⭐⭐⭐⭐';
        if ($count >= 75) return '⭐⭐⭐⭐';
        if ($count >= 50) return '⭐⭐⭐';
        if ($count >= 25) return '⭐⭐';
        return '⭐';
    }
}

class StatusDistributionSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, ShouldAutoSize
{
    protected $analytics;

    public function __construct(array $analytics)
    {
        $this->analytics = $analytics;
    }

    public function array(): array
    {
        $data = [];

        if (isset($this->analytics['status_distribution']['labels'])) {
            $total = array_sum($this->analytics['status_distribution']['data']);

            foreach ($this->analytics['status_distribution']['labels'] as $index => $status) {
                $count = $this->analytics['status_distribution']['data'][$index] ?? 0;
                $percentage = $total > 0 ? ($count / $total) * 100 : 0;

                $icon = $this->getStatusIcon($status);
                $color = $this->getStatusColor($status);

                $data[] = [
                    $icon . ' ' . ucfirst($status),
                    number_format($count),
                    number_format($percentage, 1) . '%',
                    $this->getStatusDescription($status),
                    $color
                ];
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            '🎯 Status Type',
            '📊 Count',
            '📈 Percentage',
            '📝 Description',
            '🎨 Priority'
        ];
    }

    public function title(): string
    {
        return '🎯 Status Distribution';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 12,
            'C' => 15,
            'D' => 30,
            'E' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_GRADIENT_LINEAR,
                'startColor' => ['rgb' => '667eea'],
                'endColor' => ['rgb' => '764ba2'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Data styling
        $lastRow = count($this->array()) + 1;
        $sheet->getStyle("A2:E{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'dee2e6'],
                ],
            ],
        ]);

        // Status-specific coloring
        if (isset($this->analytics['status_distribution']['labels'])) {
            foreach ($this->analytics['status_distribution']['labels'] as $index => $status) {
                $row = $index + 2;
                $bgColor = $this->getStatusBgColor($status);

                $sheet->getStyle("A{$row}:E{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => $bgColor],
                    ],
                ]);
            }
        }

        $sheet->getRowDimension(1)->setRowHeight(35);

        return $sheet;
    }

    private function getStatusIcon($status): string
    {
        switch ($status) {
            case 'pending': return '⏳';
            case 'approved': return '✅';
            case 'rejected': return '❌';
            case 'processing': return '🔄';
            default: return '📋';
        }
    }

    private function getStatusColor($status): string
    {
        switch ($status) {
            case 'pending': return '🟡 Medium';
            case 'approved': return '🟢 Low';
            case 'rejected': return '🔴 High';
            case 'processing': return '🔵 Medium';
            default: return '⚪ Normal';
        }
    }

    private function getStatusBgColor($status): string
    {
        switch ($status) {
            case 'pending': return 'fff3cd';
            case 'approved': return 'd4edda';
            case 'rejected': return 'f8d7da';
            case 'processing': return 'cce7ff';
            default: return 'f8f9fa';
        }
    }

    private function getStatusDescription($status): string
    {
        switch ($status) {
            case 'pending': return 'Awaiting review and processing';
            case 'approved': return 'Successfully approved and completed';
            case 'rejected': return 'Declined due to policy violations';
            case 'processing': return 'Currently under review';
            default: return 'Standard claim status';
        }
    }
}