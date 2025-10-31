<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\LibreOfficeService;
use App\Services\WordTemplateService;
use App\Services\DocumentGenerationService;
use App\Models\Loan;
use App\Models\CorporateBorrower;
use App\Models\Branch;

echo "LibreOffice Term Sheet Generation Test\n";
echo "=====================================\n\n";

// Initialize services
$libreOfficeService = new LibreOfficeService();
$wordTemplateService = new WordTemplateService();
$documentGenerationService = new DocumentGenerationService(
    new \App\Services\TemplateProcessorService(),
    $wordTemplateService,
    $libreOfficeService
);

// Test 1: Check LibreOffice installation
echo "1. Checking LibreOffice installation...\n";
if ($libreOfficeService->isInstalled()) {
    $version = $libreOfficeService->getVersion();
    echo "   ✅ LibreOffice is installed: {$version}\n";
} else {
    echo "   ❌ LibreOffice is not installed or not available in PATH\n";
    echo "   📋 Installation instructions:\n";
    $instructions = $libreOfficeService->getInstallationInstructions();
    foreach ($instructions as $os => $info) {
        echo "      {$info['title']}:\n";
        foreach ($info['steps'] as $step) {
            echo "        - {$step}\n";
        }
    }
    echo "\n";
}

// Test 2: Check system requirements
echo "2. Checking system requirements...\n";
$requirements = $libreOfficeService->checkSystemRequirements();
echo "   PHP Version: {$requirements['php_version']}\n";
echo "   OS: {$requirements['os']}\n";
echo "   Temp Directory Writable: " . ($requirements['temp_directory_writable'] ? '✅' : '❌') . "\n";
echo "   Storage Writable: " . ($requirements['storage_writable'] ? '✅' : '❌') . "\n";

if (!empty($requirements['issues'])) {
    echo "   ⚠️  Issues found:\n";
    foreach ($requirements['issues'] as $issue) {
        echo "      - {$issue}\n";
    }
}

// Test 3: Check Word template
echo "\n3. Checking Word template...\n";
$templatePath = $wordTemplateService->getTermSheetTemplatePath();
if ($wordTemplateService->templateExists()) {
    echo "   ✅ Word template found: {$templatePath}\n";
    echo "   📊 File size: " . number_format(filesize($templatePath)) . " bytes\n";
    
    // Check template variables
    $variables = $wordTemplateService->getTemplateVariables($templatePath);
    if (!empty($variables)) {
        echo "   ✅ Template variables found: " . count($variables) . "\n";
        echo "   📋 Variables: " . implode(', ', array_slice($variables, 0, 5)) . (count($variables) > 5 ? '...' : '') . "\n";
    } else {
        echo "   ⚠️  No template variables found - placeholders need to be added\n";
        echo "   📋 See WORD_TEMPLATE_PLACEHOLDER_GUIDE.md for instructions\n";
    }
} else {
    echo "   ❌ Word template not found: {$templatePath}\n";
}

// Test 4: Test with real loan data (if available)
echo "\n4. Testing with real loan data...\n";

try {
    // Bootstrap Laravel
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    // Get a real loan from database
    $loan = Loan::with(['corporateBorrower', 'branch', 'paymentSchedules'])->first();
    
    if ($loan) {
        echo "   ✅ Found loan: {$loan->accountNo}\n";
        echo "   📊 Loan details:\n";
        echo "      - Principal: S$" . number_format($loan->principal) . "\n";
        echo "      - Installments: {$loan->installments}\n";
        echo "      - Interest Rate: {$loan->interestRate}%\n";
        echo "      - Borrower: " . ($loan->corporateBorrower->companyName ?? 'N/A') . "\n";
        
        // Test Word template processing
        if ($libreOfficeService->isInstalled() && $wordTemplateService->templateExists()) {
            echo "\n   🔄 Testing Word template processing...\n";
            
            try {
                $processedDocxPath = $wordTemplateService->processTemplate($templatePath, $loan);
                echo "   ✅ Template processed successfully: {$processedDocxPath}\n";
                
                // Test PDF conversion
                echo "   🔄 Testing PDF conversion...\n";
                $pdfPath = $libreOfficeService->convertDocxToPdf($processedDocxPath);
                echo "   ✅ PDF generated successfully: {$pdfPath}\n";
                echo "   📊 PDF size: " . number_format(filesize($pdfPath)) . " bytes\n";
                
                // Clean up
                if (file_exists($processedDocxPath)) {
                    unlink($processedDocxPath);
                }
                if (file_exists($pdfPath)) {
                    unlink($pdfPath);
                }
                
                echo "   ✅ Complete flow test successful!\n";
                
            } catch (\Exception $e) {
                echo "   ❌ Template processing failed: " . $e->getMessage() . "\n";
            }
        } else {
            echo "   ⚠️  Skipping Word template test (LibreOffice or template not available)\n";
        }
        
        // Test DocumentGenerationService
        echo "\n   🔄 Testing DocumentGenerationService...\n";
        try {
            $pdfContent = $documentGenerationService->generateTermSheetFromWord($loan);
            echo "   ✅ DocumentGenerationService test successful!\n";
            echo "   📊 Generated PDF size: " . strlen($pdfContent) . " bytes\n";
        } catch (\Exception $e) {
            echo "   ❌ DocumentGenerationService test failed: " . $e->getMessage() . "\n";
        }
        
    } else {
        echo "   ⚠️  No loans found in database\n";
        echo "   💡 Create a loan first to test with real data\n";
    }
    
} catch (\Exception $e) {
    echo "   ❌ Database test failed: " . $e->getMessage() . "\n";
    echo "   💡 Make sure database is set up and migrations are run\n";
}

// Test 5: API endpoint test
echo "\n5. Testing API endpoint...\n";
if ($loan) {
    echo "   🔄 Testing API endpoint with loan ID: {$loan->id}\n";
    
    // Simulate API call
    $request = new \Illuminate\Http\Request();
    $request->query->set('loan_id', $loan->id);
    
    try {
        $controller = new \App\Http\Controllers\PrintDocumentDownloadController($documentGenerationService);
        $response = $controller->downloadTermSheetWordStyle($request);
        
        if ($response->getStatusCode() === 200) {
            echo "   ✅ API endpoint test successful!\n";
            echo "   📊 Response size: " . strlen($response->getContent()) . " bytes\n";
        } else {
            echo "   ❌ API endpoint returned status: " . $response->getStatusCode() . "\n";
        }
    } catch (\Exception $e) {
        echo "   ❌ API endpoint test failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ⚠️  Skipping API test (no loan data)\n";
}

echo "\n📋 Summary:\n";
echo "===========\n";

if ($libreOfficeService->isInstalled()) {
    echo "✅ LibreOffice: Installed\n";
} else {
    echo "❌ LibreOffice: Not installed\n";
}

if ($wordTemplateService->templateExists()) {
    echo "✅ Word Template: Available\n";
} else {
    echo "❌ Word Template: Not found\n";
}

if ($requirements['ready']) {
    echo "✅ System Requirements: Ready\n";
} else {
    echo "❌ System Requirements: Issues found\n";
}

echo "\n🎯 Next Steps:\n";
echo "==============\n";

if (!$libreOfficeService->isInstalled()) {
    echo "1. Install LibreOffice following the instructions above\n";
}

if (!$wordTemplateService->templateExists()) {
    echo "2. Ensure Word template is in: {$templatePath}\n";
}

$variables = $wordTemplateService->getTemplateVariables($templatePath);
if (empty($variables)) {
    echo "3. Add placeholders to Word template (see WORD_TEMPLATE_PLACEHOLDER_GUIDE.md)\n";
}

echo "4. Test the complete flow from frontend\n";
echo "5. Verify PDF output matches Word template formatting\n";

echo "\n✨ Test completed!\n";
