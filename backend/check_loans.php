<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Loans in database: " . App\Models\Loan::count() . "\n";

$loans = App\Models\Loan::all(['id', 'accountNo', 'status']);
foreach ($loans as $loan) {
    echo "ID: {$loan->id}, Account: {$loan->accountNo}, Status: {$loan->status}\n";
}

echo "\nCorporate Borrowers: " . App\Models\CorporateBorrower::count() . "\n";

$borrowers = App\Models\CorporateBorrower::all(['id', 'companyName']);
foreach ($borrowers as $borrower) {
    echo "ID: {$borrower->id}, Company: {$borrower->companyName}\n";
}
