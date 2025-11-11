<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class TemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Download bulk claims Excel template
     */
    public function downloadBulkClaimsTemplate()
    {
        try {
            Log::info('Generating bulk claims Excel template for user: ' . auth()->user()->name);

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Bulk Claims Template');

            // Set up headers
            $headers = [
                'A1' => 'Invoice Number*',
                'B1' => 'Invoice Date*',
                'C1' => 'Amount (KES)*',
                'D1' => 'Patient Name*',
                'E1' => 'Patient ID*',
                'F1' => 'Provider Name*',
                'G1' => 'Provider Type*',
                'H1' => 'Service Type*',
                'I1' => 'Category*',
                'J1' => 'Description',
                'K1' => 'Claim Period From*',
                'L1' => 'Claim Period To*',
                'M1' => 'Supporting Document Filename*',
                'N1' => 'Encounter Number',
                'O1' => 'Diagnosis Code',
                'P1' => 'Procedure Code',
                'Q1' => 'Treatment Notes'
            ];

            // Apply headers
            foreach ($headers as $cell => $title) {
                $sheet->setCellValue($cell, $title);
            }

            // Style the header row
            $headerRange = 'A1:Q1';
            $sheet->getStyle($headerRange)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFF'],
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => '000000']
                    ]
                ]
            ]);

            // Auto-fit columns
            foreach (range('A', 'Q') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Add sample data rows
            $sampleData = [
                [
                    'INV-2025-001', '2025-01-15', '5000.00', 'John Doe', 'PAT-001',
                    'Nairobi Hospital', 'hospital', 'outpatient', 'medical',
                    'Consultation and medication', '2025-01-15', '2025-01-15',
                    'INV-2025-001-receipt.pdf', 'ENC-001', 'Z00.00', 'PRO-001',
                    'Regular checkup with prescription'
                ],
                [
                    'INV-2025-002', '2025-01-16', '12500.50', 'Jane Smith', 'PAT-002',
                    'Aga Khan Hospital', 'hospital', 'inpatient', 'medical',
                    'Surgery and recovery', '2025-01-16', '2025-01-18',
                    'INV-2025-002-receipt.pdf', 'ENC-002', 'K35.9', 'PRO-002',
                    'Appendectomy with 2-day recovery'
                ],
                [
                    'INV-2025-003', '2025-01-17', '850.00', 'Michael Johnson', 'PAT-003',
                    'Nakumatt Pharmacy', 'pharmacy', 'pharmacy', 'pharmacy',
                    'Prescription medication', '2025-01-17', '2025-01-17',
                    'INV-2025-003-receipt.pdf', '', 'E11.9', '',
                    'Diabetes medication refill'
                ]
            ];

            // Add sample data
            for ($i = 0; $i < count($sampleData); $i++) {
                $row = $i + 2;
                for ($j = 0; $j < count($sampleData[$i]); $j++) {
                    $col = chr(65 + $j); // A, B, C, etc.
                    $sheet->setCellValue($col . $row, $sampleData[$i][$j]);
                }
            }

            // Style sample data rows
            $dataRange = 'A2:Q4';
            $sheet->getStyle($dataRange)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'CCCCCC']
                    ]
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'F8F9FA']
                ]
            ]);

            // Add data validation for specific columns
            $this->addDataValidation($sheet);

            // Add instructions sheet
            $this->addInstructionsSheet($spreadsheet);

            // Add validation rules sheet
            $this->addValidationRulesSheet($spreadsheet);

            // Protect the template structure
            $sheet->getProtection()->setSheet(true);
            $sheet->getProtection()->setSort(true);
            $sheet->getProtection()->setAutoFilter(true);
            $sheet->getProtection()->setInsertRows(true);
            $sheet->getProtection()->setDeleteRows(true);

            // Generate filename
            $filename = 'bulk_claims_template_' . date('Y-m-d_H-i-s') . '.xlsx';

            // Create writer and save to output
            $writer = new Xlsx($spreadsheet);

            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'template_');
            $writer->save($tempFile);

            // Return download response
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"'
            ])->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            Log::error('Failed to generate bulk claims template: ' . $e->getMessage());
            return back()->with('error', 'Failed to generate template. Please try again.');
        }
    }

    /**
     * Add data validation to specific columns
     */
    private function addDataValidation($sheet)
    {
        // Provider Type validation
        $providerTypes = ['hospital', 'clinic', 'pharmacy', 'laboratory', 'imaging_center', 'dental_clinic', 'optical_shop'];
        $validation = $sheet->getCell('G2')->getDataValidation();
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setErrorTitle('Invalid Provider Type');
        $validation->setError('Please select a valid provider type from the dropdown.');
        $validation->setPromptTitle('Provider Type');
        $validation->setPrompt('Select the type of healthcare provider.');
        $validation->setFormula1('"' . implode(',', $providerTypes) . '"');

        // Copy validation to entire column (up to row 1000)
        for ($row = 2; $row <= 1000; $row++) {
            $sheet->getCell('G' . $row)->setDataValidation(clone $validation);
        }

        // Service Type validation
        $serviceTypes = ['inpatient', 'outpatient', 'emergency', 'diagnostic', 'pharmacy', 'dental', 'optical'];
        $serviceValidation = $sheet->getCell('H2')->getDataValidation();
        $serviceValidation->setType(DataValidation::TYPE_LIST);
        $serviceValidation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $serviceValidation->setAllowBlank(false);
        $serviceValidation->setShowInputMessage(true);
        $serviceValidation->setShowErrorMessage(true);
        $serviceValidation->setShowDropDown(true);
        $serviceValidation->setErrorTitle('Invalid Service Type');
        $serviceValidation->setError('Please select a valid service type from the dropdown.');
        $serviceValidation->setPromptTitle('Service Type');
        $serviceValidation->setPrompt('Select the type of service provided.');
        $serviceValidation->setFormula1('"' . implode(',', $serviceTypes) . '"');

        // Copy validation to entire column
        for ($row = 2; $row <= 1000; $row++) {
            $sheet->getCell('H' . $row)->setDataValidation(clone $serviceValidation);
        }

        // Category validation
        $categories = ['medical', 'dental', 'vision', 'pharmacy', 'other'];
        $categoryValidation = $sheet->getCell('I2')->getDataValidation();
        $categoryValidation->setType(DataValidation::TYPE_LIST);
        $categoryValidation->setErrorStyle(DataValidation::STYLE_INFORMATION);
        $categoryValidation->setAllowBlank(false);
        $categoryValidation->setShowInputMessage(true);
        $categoryValidation->setShowErrorMessage(true);
        $categoryValidation->setShowDropDown(true);
        $categoryValidation->setErrorTitle('Invalid Category');
        $categoryValidation->setError('Please select a valid category from the dropdown.');
        $categoryValidation->setPromptTitle('Category');
        $categoryValidation->setPrompt('Select the claim category.');
        $categoryValidation->setFormula1('"' . implode(',', $categories) . '"');

        // Copy validation to entire column
        for ($row = 2; $row <= 1000; $row++) {
            $sheet->getCell('I' . $row)->setDataValidation(clone $categoryValidation);
        }
    }

    /**
     * Add instructions sheet
     */
    private function addInstructionsSheet($spreadsheet)
    {
        $instructionsSheet = $spreadsheet->createSheet();
        $instructionsSheet->setTitle('Instructions');

        $instructions = [
            ['A1', 'BULK CLAIMS UPLOAD INSTRUCTIONS', 'title'],
            ['A3', '1. REQUIRED FILES', 'header'],
            ['A4', '   • Excel file with claim data (use this template)', 'text'],
            ['A5', '   • ZIP/RAR archive containing all supporting documents', 'text'],
            ['A7', '2. EXCEL FILE REQUIREMENTS', 'header'],
            ['A8', '   • Use only the "Bulk Claims Template" sheet for data', 'text'],
            ['A9', '   • Required fields are marked with asterisk (*)', 'text'],
            ['A10', '   • Invoice numbers must be unique', 'text'],
            ['A11', '   • Amounts should be in KES (no currency symbols)', 'text'],
            ['A12', '   • Dates should be in YYYY-MM-DD format', 'text'],
            ['A13', '   • Supporting document filename must match actual file in archive', 'text'],
            ['A15', '3. ARCHIVE FILE REQUIREMENTS', 'header'],
            ['A16', '   • Must be ZIP or RAR format', 'text'],
            ['A17', '   • Maximum size: 50MB per file', 'text'],
            ['A18', '   • File names must exactly match those listed in Excel', 'text'],
            ['A19', '   • Supported file types: PDF, JPG, PNG, DOC, DOCX', 'text'],
            ['A21', '4. VALIDATION PROCESS', 'header'],
            ['A22', '   • System validates Excel data format and completeness', 'text'],
            ['A23', '   • Checks that all referenced files exist in archive', 'text'],
            ['A24', '   • Verifies claim amounts and date ranges', 'text'],
            ['A25', '   • Flags any inconsistencies for review', 'text'],
            ['A27', '5. AFTER UPLOAD', 'header'],
            ['A28', '   • Processing may take several minutes for large uploads', 'text'],
            ['A29', '   • You will receive email notification when complete', 'text'],
            ['A30', '   • Review validation results and resolve any issues', 'text'],
            ['A31', '   • Claims with critical errors will not be processed', 'text'],
            ['A33', '6. BEST PRACTICES', 'header'],
            ['A34', '   • Test with small batches first', 'text'],
            ['A35', '   • Keep file names simple (no special characters)', 'text'],
            ['A36', '   • Verify all data before uploading', 'text'],
            ['A37', '   • Save backup copies of your files', 'text'],
            ['A39', 'For support, contact your system administrator.', 'footer']
        ];

        foreach ($instructions as $instruction) {
            [$cell, $text, $style] = $instruction;
            $instructionsSheet->setCellValue($cell, $text);

            switch ($style) {
                case 'title':
                    $instructionsSheet->getStyle($cell)->applyFromArray([
                        'font' => ['bold' => true, 'size' => 16, 'color' => ['argb' => '2F5496']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                    ]);
                    break;
                case 'header':
                    $instructionsSheet->getStyle($cell)->applyFromArray([
                        'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => '4472C4']]
                    ]);
                    break;
                case 'footer':
                    $instructionsSheet->getStyle($cell)->applyFromArray([
                        'font' => ['italic' => true, 'color' => ['argb' => '70AD47']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                    ]);
                    break;
            }
        }

        $instructionsSheet->getColumnDimension('A')->setWidth(80);
    }

    /**
     * Add validation rules sheet
     */
    private function addValidationRulesSheet($spreadsheet)
    {
        $rulesSheet = $spreadsheet->createSheet();
        $rulesSheet->setTitle('Validation Rules');

        // Headers
        $rulesSheet->setCellValue('A1', 'Field Name');
        $rulesSheet->setCellValue('B1', 'Required');
        $rulesSheet->setCellValue('C1', 'Format/Rules');
        $rulesSheet->setCellValue('D1', 'Example');

        // Style header
        $rulesSheet->getStyle('A1:D1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);

        // Rules data
        $rules = [
            ['Invoice Number', 'Yes', 'Unique identifier, alphanumeric', 'INV-2025-001'],
            ['Invoice Date', 'Yes', 'YYYY-MM-DD, not future date', '2025-01-15'],
            ['Amount (KES)', 'Yes', 'Numeric, positive, max 99,999,999', '5000.00'],
            ['Patient Name', 'Yes', 'Text, max 255 characters', 'John Doe'],
            ['Patient ID', 'Yes', 'Unique patient identifier', 'PAT-001'],
            ['Provider Name', 'Yes', 'Healthcare provider name', 'Nairobi Hospital'],
            ['Provider Type', 'Yes', 'hospital, clinic, pharmacy, laboratory, imaging_center, dental_clinic, optical_shop', 'hospital'],
            ['Service Type', 'Yes', 'inpatient, outpatient, emergency, diagnostic, pharmacy, dental, optical', 'outpatient'],
            ['Category', 'Yes', 'medical, dental, vision, pharmacy, other', 'medical'],
            ['Description', 'No', 'Text description, max 1000 characters', 'Consultation and medication'],
            ['Claim Period From', 'Yes', 'YYYY-MM-DD, before or equal to "To" date', '2025-01-15'],
            ['Claim Period To', 'Yes', 'YYYY-MM-DD, after or equal to "From" date', '2025-01-15'],
            ['Supporting Document', 'Yes', 'Filename must exist in archive', 'invoice-001.pdf'],
            ['Encounter Number', 'No', 'Healthcare encounter ID', 'ENC-001'],
            ['Diagnosis Code', 'No', 'ICD-10 or local diagnosis code', 'Z00.00'],
            ['Procedure Code', 'No', 'CPT or local procedure code', 'PRO-001'],
            ['Treatment Notes', 'No', 'Additional notes, max 500 characters', 'Regular checkup']
        ];

        // Add rules data
        for ($i = 0; $i < count($rules); $i++) {
            $row = $i + 2;
            for ($j = 0; $j < count($rules[$i]); $j++) {
                $col = chr(65 + $j);
                $rulesSheet->setCellValue($col . $row, $rules[$i][$j]);
            }
        }

        // Style data rows
        $dataRange = 'A2:D' . (count($rules) + 1);
        $rulesSheet->getStyle($dataRange)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'CCCCCC']
                ]
            ]
        ]);

        // Auto-fit columns
        foreach (['A', 'B', 'C', 'D'] as $col) {
            $rulesSheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}