<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\DocumentPlaceholderService;
use App\Models\Loan;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $placeholderService = new DocumentPlaceholderService();
    
    // Create a test loan with sample data
    $loan = new Loan();
    $loan->id = 1;
    $loan->principal = 500000;
    $loan->interestRate = 5.5;
    $loan->installments = 24;
    $loan->marketValue = 800000;
    $loan->date = now();
    
    // Create a mock corporate borrower
    $corporateBorrower = new stdClass();
    $corporateBorrower->companyName = 'Test Company Pte Ltd';
    $corporateBorrower->incorporationNumber = '202312345A';
    $corporateBorrower->incorporationAddress = '123 Test Street';
    $corporateBorrower->postalCode = '123456';
    $corporateBorrower->representativeName = 'John Doe';
    $corporateBorrower->representativeIdNumber = 'S1234567A';
    
    $loan->corporateBorrower = $corporateBorrower;
    
    // Test the centralized placeholder system
    $placeholderData = $placeholderService->generatePlaceholderData($loan);
    
    echo "=== Centralized Placeholder System Test ===\n\n";
    
    // Check key placeholders
    echo "Lender Name: " . ($placeholderData['lender_name'] ?? 'NOT SET') . "\n";
    echo "Lender UEN: " . ($placeholderData['lender_uen'] ?? 'NOT SET') . "\n";
    echo "Borrower Name: " . ($placeholderData['borrower_name'] ?? 'NOT SET') . "\n";
    echo "Loan Amount: " . ($placeholderData['loan_amount'] ?? 'NOT SET') . "\n";
    echo "Loan Amount Words: " . ($placeholderData['loan_amount_words'] ?? 'NOT SET') . "\n";
    echo "Current Date: " . ($placeholderData['current_date'] ?? 'NOT SET') . "\n";
    
    echo "\n=== Available Placeholders ===\n";
    $mapping = $placeholderService->getPlaceholderMapping();
    echo "Total placeholders available: " . count($mapping) . "\n";
    
    echo "\n=== Sample Placeholders ===\n";
    $sampleKeys = array_slice(array_keys($mapping), 0, 10);
    foreach ($sampleKeys as $key) {
        echo "- $key\n";
    }
    
    echo "\nTest completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

