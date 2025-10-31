# Schema Cleanup - Testing Guide

## Overview
This guide provides step-by-step instructions to test the schema cleanup changes that removed `propertyDescription` and migrated `terminationFee` to `cancellationFee` fields.

## Prerequisites
- Database server running (MySQL/MariaDB)
- Laravel backend configured
- Database connection configured in `.env`

## Step 1: Review Migration Status

```bash
# Navigate to backend directory
cd backend

# Check current migration status
php artisan migrate:status
```

**Expected:** See all previous migrations, plus:
- `2025_01_22_000000_update_loans_table_fees.php`
- `2025_01_23_000000_remove_property_description_from_loans_table.php`
- `2025_01_23_000001_update_loan_plans_table_fees.php`

## Step 2: Run the New Migrations

```bash
# Run the migrations
php artisan migrate

# Check status again
php artisan migrate:status
```

**Expected:** All migrations should show as "Ran" status.

## Step 3: Verify Database Schema Changes

Connect to your database and verify:

```sql
-- Check that propertyDescription column is removed from loans table
DESCRIBE loans;
-- Should NOT see 'propertyDescription' column

-- Check that cancellationFeePercentage and cancellationFee exist in loans table
DESCRIBE loans;
-- Should see both 'cancellationFeePercentage' and 'cancellationFee' columns
-- Should NOT see 'terminationFee' column

-- Check loan_plans table
DESCRIBE loan_plans;
-- Should see both 'cancellationFeePercentage' and 'cancellationFee' columns
-- Should NOT see 'terminationFee' column
```

## Step 4: Test Seeders

```bash
# Run the updated seeders
php artisan db:seed --class=LoanPlanSeeder

php artisan db:seed --class=ComprehensiveDataSeeder

# Or run all seeders
php artisan db:seed
```

**Expected:** Seeder runs without errors and creates loan plans and loans with cancellation fee fields populated.

## Step 5: Verify Data in Database

```sql
-- Verify loan plans have cancellation fee data
SELECT id, name, cancellationFeePercentage, cancellationFee 
FROM loan_plans 
LIMIT 5;

-- Verify loans don't have propertyDescription
SELECT accountNo, principal, propertyDescription, cancellationFeePercentage, cancellationFee 
FROM loans 
LIMIT 5;

-- Verify loans don't have terminationFee
SELECT accountNo, terminationFee 
FROM loans 
LIMIT 5;
-- This query should show 'terminationFee' column doesn't exist
```

## Step 6: Test API Endpoints

### Test Creating a Loan Plan

```bash
curl -X POST http://localhost:8000/api/loan-plans \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "name": "Test Loan Plan",
    "description": "Test plan",
    "loanType": "Unsecured",
    "interestRate": 12.0,
    "interestFreq": "Monthly",
    "lateInterestRate": 18.0,
    "calcMethod": "Reducing Interest",
    "adminFeePct": 2.0,
    "adminFees": 100.0,
    "lateFeeFlat": 50.0,
    "contractVarFee": 25.0,
    "chequeGiroFee": 10.0,
    "cancellationFeePercentage": 2.5,
    "cancellationFee": 250.0,
    "isActive": true
  }'
```

**Expected:** Loan plan created successfully with cancellation fee fields.

### Test Creating a Loan

```bash
curl -X POST http://localhost:8000/api/loans \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "branchId": 1,
    "date": "2025-01-23",
    "status": "active",
    "loanPurpose": "Business",
    "loanType": "Unsecured",
    "principal": 10000,
    "installments": 12,
    "interestRate": 12.0,
    "interestFreq": "Monthly",
    "lateInterestRate": 18.0,
    "calcMethod": "Reducing Interest",
    "firstPayDate": "2025-02-23",
    "payFrequency": "Monthly",
    "language": "English",
    "borrowerId": "S1234567A",
    "pmftStatus": "Cleared",
    "outstandingBalance": 10000,
    "cancellationFeePercentage": 2.0,
    "cancellationFee": 200.0
  }'
```

**Expected:** Loan created successfully with cancellation fee fields. No reference to `terminationFee` or `propertyDescription`.

## Step 7: Run Tests

```bash
# Run the full test suite
php artisan test

# Or run specific test file
php artisan test --filter=LoanScheduleTest
```

**Expected:** All tests pass without errors related to terminationFee or propertyDescription.

## Step 8: Verify Frontend Integration

1. Open the loan management interface in your browser
2. Navigate to "Create New Loan" or "Edit Loan"
3. Verify that:
   - `propertyDescription` field does NOT appear in the form
   - `terminationFee` field does NOT appear in the form
   - `cancellationFeePercentage` field IS present
   - `cancellationFee` field IS present
4. Create or update a loan
5. Verify the data is saved correctly in the database

## Troubleshooting

### If migrations fail:
```bash
# Check migration files exist
ls -la database/migrations/2025_01_23*

# Try running migrations with --force flag
php artisan migrate --force
```

### If seeders fail:
```bash
# Check for SQL errors
php artisan db:seed --class=ComprehensiveDataSeeder --verbose

# Manually check database
php artisan tinker
>>> App\Models\Loan::count()
```

### If API tests fail:
```bash
# Check API routes
php artisan route:list | grep loan

# Test with Postman or curl
```

## Rollback Instructions

If you need to rollback the migrations:

```bash
# Rollback the last 3 migrations
php artisan migrate:rollback --step=3

# Or rollback to a specific migration
php artisan migrate:rollback
```

## Success Criteria

✅ All migrations run successfully  
✅ No errors when running seeders  
✅ Database schema matches expected structure  
✅ API endpoints accept and return cancellation fee fields  
✅ No references to terminationFee or propertyDescription in logs  
✅ Frontend forms display correct fields  
✅ Tests pass without errors  

## Next Steps

After successful testing:
1. Commit the migration and seeder changes to version control
2. Deploy to staging environment
3. Perform integration testing
4. Deploy to production
5. Monitor logs for any errors

