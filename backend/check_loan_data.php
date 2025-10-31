<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Loan;

echo "=== Checking Loan Data ===\n";

$loan = Loan::find(1);
if ($loan) {
    echo "Loan ID: " . $loan->id . "\n";
    echo "Account No: " . $loan->accountNo . "\n";
    echo "Status: " . $loan->status . "\n";
    echo "Mortgagor Name: " . ($loan->mortgagorName ?? 'NULL') . "\n";
    echo "Mortgagor ID: " . ($loan->mortgagorId ?? 'NULL') . "\n";
    echo "Mortgagor Address: " . ($loan->mortgagorAddress ?? 'NULL') . "\n";
    echo "Updated At: " . $loan->updated_at . "\n";
    echo "Created At: " . $loan->created_at . "\n";
} else {
    echo "Loan not found!\n";
}

echo "\n=== Recent Updates ===\n";
$recentLoans = Loan::orderBy('updated_at', 'desc')->take(3)->get();
foreach ($recentLoans as $l) {
    echo "ID: {$l->id}, Account: {$l->accountNo}, Updated: {$l->updated_at}\n";
}
