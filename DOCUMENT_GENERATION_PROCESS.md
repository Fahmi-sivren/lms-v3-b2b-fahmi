# Document Generation Process Guide

This guide explains how to implement Word document generation for new documents in the LMS system using LibreOffice headless and PHPWord.

## Overview

The system uses a Word template approach where:
1. Original Word documents are used as templates
2. Placeholders are replaced with dynamic loan data
3. LibreOffice converts the processed document to PDF
4. The PDF is served to the frontend

## Prerequisites

- LibreOffice installed and available in PATH
- PHPWord library (`phpoffice/phpword`)
- Original Word document with placeholders

## Step-by-Step Implementation Process

### Step 1: Prepare the Document

1. Place your original Word document (e.g., `New Document.docx`) in the `documents/` folder
2. Ensure the document has placeholders for dynamic content:
   - `[date]` for dates
   - `[insert]` for general data
   - `[name]` for names
   - `[amount]` for monetary values
   - Or any custom placeholders you prefer

### Step 2: Copy Template to Storage

```bash
# Copy the original document to the templates directory
copy "documents\New Document.docx" "backend\storage\app\templates\new-document.docx"
```

### Step 3: Test LibreOffice Conversion

```bash
cd backend
soffice --headless --convert-to pdf --outdir "storage/app/temp" "storage/app/templates/new-document.docx"
```

This should create a PDF file. If it fails, check LibreOffice installation.

### Step 4: Update WordTemplateService

Add the following methods to `backend/app/Services/WordTemplateService.php`:

```php
/**
 * Get template path for new document
 */
public function getNewDocumentTemplatePath(): string
{
    return defined('LARAVEL_START') ? 
        storage_path('app/templates/new-document.docx') : 
        __DIR__ . '/../../storage/app/templates/new-document.docx';
}

/**
 * Get New Document specific data
 */
private function getNewDocumentData(Loan $loan, $corporateBorrower): array
{
    $tenorMonths = $loan->installments ?? 12;
    $tenorYears = round($tenorMonths / 12, 1);
    $loanAmount = number_format($loan->principal, 0);
    $loanPercentage = $loan->marketValue > 0 ? round(($loan->principal / $loan->marketValue) * 100) : 0;

    return [
        // Map your document's placeholders to loan data
        'letter_date' => now()->format('d F Y'),
        'borrower_name' => $corporateBorrower->companyName ?? 'N/A',
        'borrower_address' => ($corporateBorrower->incorporationAddress ?? 'N/A') . ', ' . ($corporateBorrower->postalCode ?? 'N/A'),
        'loan_amount' => $loanAmount,
        'loan_percentage' => $loanPercentage,
        'tenor_years' => $tenorYears,
        'tenor_months' => $tenorMonths,
        'interest_rate' => $loan->interestRate ?? 'N/A',
        'market_value' => number_format($loan->marketValue ?? 0, 0),
        'property_address' => $corporateBorrower->incorporationAddress ?? 'N/A',
        'contact_name' => 'Loan Officer',
        'contact_phone' => '+65 1234 5678',
        'contact_email' => 'loans@maxicapital.com.sg',
        // Add more placeholders as needed
    ];
}
```

Also update the `mapLoanDataToTemplate` method to handle the new document type:

```php
// In mapLoanDataToTemplate method, add:
case 'new-document':
    return array_merge($baseData, $this->getNewDocumentData($loan, $corporateBorrower));
```

### Step 5: Update DocumentGenerationService

Add the following method to `backend/app/Services/DocumentGenerationService.php`:

```php
/**
 * Generate New Document PDF using Word template and LibreOffice
 */
public function generateNewDocumentPDF(Loan $loan): string
{
    // Check if LibreOffice is available
    if (!$this->libreOfficeService->isInstalled()) {
        throw new \Exception('LibreOffice is not installed. Please install LibreOffice to generate PDFs.');
    }

    // Check if Word template exists
    $templatePath = $this->wordTemplateService->getNewDocumentTemplatePath();
    if (!$this->wordTemplateService->templateExists($templatePath)) {
        throw new \Exception('New Document template not found. Please ensure the template is available.');
    }

    // Process Word template with loan data
    $processedDocxPath = $this->wordTemplateService->processTemplate(
        $templatePath,
        $loan,
        'new-document'
    );

    // Convert DOCX to PDF using LibreOffice
    $pdfContent = $this->libreOfficeService->convertDocxToPdfContent($processedDocxPath);

    // Clean up temporary DOCX file
    if (file_exists($processedDocxPath)) {
        unlink($processedDocxPath);
    }

    Log::info('New Document PDF generated successfully using Word template', [
        'loan_id' => $loan->id,
        'method' => 'word_template_libreoffice'
    ]);

    return $pdfContent;
}

/**
 * Generate New Document from Word template (alias method)
 */
public function generateNewDocumentFromWord(Loan $loan): string
{
    return $this->generateNewDocumentPDF($loan);
}
```

### Step 6: Create API Endpoint

Add the following method to `backend/app/Http/Controllers/PrintDocumentDownloadController.php`:

```php
/**
 * Download New Document using Word template and LibreOffice
 */
public function downloadNewDocumentWordStyle(Request $request)
{
    $loanId = $request->query('loan_id');
    if (!$loanId) {
        return response()->json(['error' => 'Loan ID is required'], 400);
    }

    $loan = Loan::find($loanId);
    if (!$loan) {
        return response()->json(['error' => 'Loan not found'], 404);
    }

    try {
        // Use the new Word template generation method
        $content = $this->documentGenerationService->generateNewDocumentFromWord($loan);
        $filename = 'new_document_' . $loan->accountNo . '.pdf';

        return new StreamedResponse(function () use ($content) {
            echo $content;
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to generate new document: ' . $e->getMessage()], 500);
    }
}
```

### Step 7: Add API Route

Add the following route to `backend/routes/api.php` in the internal API group:

```php
Route::get('/new-document/download', [PrintDocumentDownloadController::class, 'downloadNewDocumentWordStyle']);
```

### Step 8: Create Frontend API Proxy

Create `frontend/app/api/internal/new-document/download/route.ts`:

```typescript
import { type NextRequest, NextResponse } from "next/server"
import { buildApiUrl } from "@/lib/api-config"

export async function GET(request: NextRequest) {
  try {
    // Get the authorization header from the request
    const authHeader = request.headers.get('authorization')
    
    if (!authHeader) {
      return NextResponse.json({ error: "Unauthenticated" }, { status: 401 })
    }

    // Get the loan_id from query parameters
    const { searchParams } = new URL(request.url)
    const loanId = searchParams.get('loan_id')
    
    if (!loanId) {
      return NextResponse.json({ error: "Loan ID is required" }, { status: 400 })
    }

    // Create a new API client instance with the token
    const token = authHeader.replace('Bearer ', '')
    const apiUrl = buildApiUrl(`internal/new-document/download?loan_id=${loanId}`)
    
    const response = await fetch(apiUrl, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/pdf',
      },
    })

    if (!response.ok) {
      const errorText = await response.text()
      console.error(`Backend API error: ${response.status} - ${errorText}`)
      return NextResponse.json({ 
        error: `Failed to generate document: ${response.status}` 
      }, { status: response.status })
    }

    // Get the PDF content
    const pdfBuffer = await response.arrayBuffer()
    
    // Return the PDF with proper headers
    return new NextResponse(pdfBuffer, {
      status: 200,
      headers: {
        'Content-Type': 'application/pdf',
        'Content-Disposition': `attachment; filename="new_document_${loanId}.pdf"`,
        'Content-Length': pdfBuffer.byteLength.toString(),
      },
    })

  } catch (error: any) {
    console.error('New Document generation error:', error)
    return NextResponse.json({ 
      error: "Failed to generate new document" 
    }, { status: 500 })
  }
}
```

### Step 9: Update Frontend Handler

Add the following case to the `handlePrintAction` switch statement in `frontend/app/loans/page.tsx`:

```typescript
case "new document":
  apiUrl = `/api/internal/new-document/download?loan_id=${selectedLoanForPrint.id}`
  documentName = "New Document"
  break
```

### Step 10: Test Implementation

Create a test script `backend/test_new_document.php`:

```php
<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Loan;
use App\Services\WordTemplateService;
use App\Services\LibreOfficeService;

echo "=== TESTING NEW DOCUMENT GENERATION ===\n";

try {
    // Initialize services
    $wordTemplateService = new WordTemplateService();
    $libreOfficeService = new LibreOfficeService();
    
    // Get a real loan from database
    $loan = Loan::with(['corporateBorrower', 'branch', 'paymentSchedules'])->first();
    
    if (!$loan) {
        echo "ERROR: No loan found in database\n";
        exit(1);
    }
    
    echo "✅ Found loan: {$loan->accountNo}\n";
    echo "📊 Loan details:\n";
    echo "   - Principal: S$" . number_format($loan->principal) . "\n";
    echo "   - Installments: {$loan->installments}\n";
    echo "   - Interest Rate: {$loan->interestRate}%\n";
    echo "   - Borrower: " . ($loan->corporateBorrower->companyName ?? 'N/A') . "\n";
    
    // Test Word template processing
    echo "\n🔄 Testing Word template processing...\n";
    
    $templatePath = $wordTemplateService->getNewDocumentTemplatePath();
    $processedDocxPath = $wordTemplateService->processTemplate(
        $templatePath,
        $loan,
        'new-document'
    );
    
    echo "✅ Template processed successfully: {$processedDocxPath}\n";
    echo "📊 Processed file size: " . number_format(filesize($processedDocxPath)) . " bytes\n";
    
    // Test PDF conversion
    echo "\n🔄 Testing PDF conversion...\n";
    
    $pdfPath = $libreOfficeService->convertDocxToPdf($processedDocxPath);
    echo "✅ PDF generated successfully: {$pdfPath}\n";
    echo "📊 PDF size: " . number_format(filesize($pdfPath)) . " bytes\n";
    
    // Clean up
    if (file_exists($processedDocxPath)) {
        unlink($processedDocxPath);
        echo "✅ Cleaned up processed DOCX file\n";
    }
    if (file_exists($pdfPath)) {
        unlink($pdfPath);
        echo "✅ Cleaned up PDF file\n";
    }
    
    echo "\n🎉 New Document generation test successful!\n";
    echo "The New Document now uses your original document format.\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
```

Run the test:
```bash
cd backend
php test_new_document.php
```

## Common Placeholders and Data Mapping

Here are common placeholders you might need to map:

| Placeholder | Data Source | Example |
|-------------|--------------|---------|
| `[date]` | Current date | `now()->format('d F Y')` |
| `[borrower_name]` | Corporate borrower | `$corporateBorrower->companyName` |
| `[borrower_address]` | Corporate borrower | `$corporateBorrower->incorporationAddress` |
| `[loan_amount]` | Loan principal | `number_format($loan->principal, 0)` |
| `[interest_rate]` | Loan interest rate | `$loan->interestRate` |
| `[tenor]` | Loan installments | `$loan->installments` |
| `[property_address]` | Corporate borrower address | `$corporateBorrower->incorporationAddress` |
| `[market_value]` | Loan market value | `number_format($loan->marketValue, 0)` |
| `[contact_name]` | Static contact info | `'Loan Officer'` |
| `[contact_phone]` | Static contact info | `'+65 1234 5678'` |
| `[contact_email]` | Static contact info | `'loans@maxicapital.com.sg'` |

## Troubleshooting

### LibreOffice Issues
- Ensure LibreOffice is installed and in PATH
- Test with: `soffice --version`
- Kill any lingering processes: `taskkill /f /im soffice.exe`

### Template Issues
- Verify the original document can be converted to PDF manually
- Check file permissions on the templates directory
- Ensure placeholders are properly formatted

### API Issues
- Check that all routes are properly defined
- Verify authentication tokens are being passed
- Check Laravel logs for errors

## File Structure

After implementation, your file structure should look like:

```
backend/
├── storage/app/templates/
│   ├── term-sheet.docx
│   ├── letter-of-offer.docx
│   └── new-document.docx
├── app/Services/
│   ├── WordTemplateService.php
│   ├── DocumentGenerationService.php
│   └── LibreOfficeService.php
├── app/Http/Controllers/
│   └── PrintDocumentDownloadController.php
└── routes/api.php

frontend/
├── app/api/internal/
│   ├── term-sheet/download/route.ts
│   ├── letter-of-offer/download/route.ts
│   └── new-document/download/route.ts
└── app/loans/page.tsx

documents/
├── Term Sheet.docx
├── Letter of Offer.docx
└── New Document.docx
```

## Benefits of This Approach

1. **Preserves Original Format**: Uses your exact Word document
2. **Maintains All Content**: Keeps headers, formatting, and all text
3. **Dynamic Data**: Populates placeholders with loan information
4. **Production Ready**: Uses environment variables and proper error handling
5. **Consistent**: Follows the same pattern for all documents
6. **Scalable**: Easy to add new documents following the same process

## Next Steps

1. Follow this process for each new document
2. Test thoroughly before deploying
3. Update this documentation if you discover improvements
4. Consider creating a script to automate some of these steps

---

**Note**: This process has been successfully implemented for Term Sheet and Letter of Offer documents. Use this as a reference for implementing additional documents.
