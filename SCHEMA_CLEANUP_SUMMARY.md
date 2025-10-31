# Schema Cleanup Summary

## Date: 2025-01-23

## Orphaned Fields Removed

### 1. `propertyDescription` - COMPLETELY REMOVED
**Status:** Orphaned field that existed in database but was never used in codebase

**Removed from:**
- ✅ Migration: `backend/database/migrations/2025_10_02_082000_add_termsheet_fields_to_loans_table.php`
  - Removed from `up()` method (line 19)
  - Removed from `down()` method (line 48)
- ✅ Seeder: `backend/database/seeders/ComprehensiveDataSeeder.php`
  - Removed from all 5 loan records (lines 99, 214, 333, 456, 538)
- ✅ New Migration Created: `backend/database/migrations/2025_01_23_000000_remove_property_description_from_loans_table.php`
  - Drops the orphaned column from existing databases

**Evidence of non-usage:**
- Not in Loan model `$fillable` array
- Not in any controller validation
- Not in any frontend TypeScript types
- Not in DocumentPlaceholderService
- Not in any frontend forms

### 2. `terminationFee` - REPLACED WITH `cancellationFee`
**Status:** Replaced in migration but still referenced in model and controllers

**Changes made:**
- ✅ Model: `backend/app/Models/Loan.php`
  - Removed `terminationFee` from `$fillable` array (line 33)
  - Removed `terminationFee` from `$casts` array (line 99)
  - Added `cancellationFeePercentage` to `$fillable` array (line 33)
  - Added `cancellationFeePercentage` to `$casts` array (line 99)
  
- ✅ Controller: `backend/app/Http/Controllers/LoanController.php`
  - Removed `terminationFee` validation rules (lines 91, 233)
  - Added `cancellationFeePercentage` and `cancellationFee` validation rules
  - Updated field lists in `update` method (line 293)

- ✅ Request Validation: `backend/app/Http/Requests/LoanRequest.php`
  - Removed `terminationFee` validation rule (line 37)
  - Added `cancellationFeePercentage` and `cancellationFee` validation rules

- ✅ LoanPlan Model & Controller: Updated to use cancellationFee
  - `backend/app/Models/LoanPlan.php` - Updated fillable and casts
  - `backend/app/Http/Controllers/LoanPlanController.php` - Updated validation rules
  - `backend/database/migrations/2025_01_23_000001_update_loan_plans_table_fees.php` - New migration created

- ✅ Seeders: Updated all seeders
  - `backend/database/seeders/ComprehensiveDataSeeder.php` - Removed `terminationFee` from all 5 loan records
  - `backend/database/seeders/LoanPlanSeeder.php` - Updated 5 loan plan records
  - `backend/database/seeders/LoanSeeder.php` - Updated 3 loan records

- ✅ Factories & Tests: Updated for consistency
  - `backend/database/factories/LoanFactory.php` - Updated factory definition
  - `backend/tests/Feature/LoanScheduleTest.php` - Updated test data

**Database Migration:**
- Migration `2025_01_22_000000_update_loans_table_fees.php` already handles the database change
  - Drops `terminationFee` column
  - Adds `cancellationFeePercentage` and `cancellationFee` columns

## Fields Verified as Active and Current

### Property Fields (Active):
- `propertyAddress` ✅ - Used in DocumentPlaceholderService
- `marketValue` ✅ - Used in documents and forms
- `valuationDate` ✅ - Used in documents and forms
- `propertyType` ✅ - Used in documents and forms
- `propertyOwnershipPercentage` ✅ - Used in documents and forms

### Fee Fields (Active):
- `cancellationFee` ✅ - Used in forms and models
- `cancellationFeePercentage` ✅ - Used in forms, models, and documents

## Migration Consolidation Analysis

### Could be consolidated but kept separate for clarity:
**Group 1: Borrower Information (Sept 24, 2025)**
- `2025_09_24_083243_add_borrower_name_to_loans_table.php`
- `2025_09_24_083507_add_contact_number_to_loans_table.php`

**Reason to keep separate:** These were separate user requirements and keeping them separate provides better version control history.

### Should remain separate (different purposes):
- All other loan table migrations serve distinct purposes and should remain separate for clarity and rollback safety.

## Testing Recommendations

1. **Database Migration Test:**
   ```bash
   php artisan migrate:status
   php artisan migrate --path=database/migrations/2025_01_23_000000_remove_property_description_from_loans_table.php
   ```

2. **Seeder Test:**
   ```bash
   php artisan db:seed --class=ComprehensiveDataSeeder
   ```

3. **Model/Controller Test:**
   - Create a new loan through the API
   - Verify `cancellationFeePercentage` is saved correctly
   - Verify `propertyDescription` is not referenced
   - Verify `terminationFee` is not referenced

## Summary

- **1 field completely removed** (`propertyDescription`)
- **1 field properly migrated** (`terminationFee` → `cancellationFee` + `cancellationFeePercentage`)
- **3 new migrations created**:
  - `2025_01_23_000000_remove_property_description_from_loans_table.php`
  - `2025_01_23_000001_update_loan_plans_table_fees.php`
  - (Existing) `2025_01_22_000000_update_loans_table_fees.php`
- **All orphaned references cleaned up** from:
  - Models (Loan, LoanPlan)
  - Controllers (LoanController, LoanPlanController)
  - Request Validation (LoanRequest)
  - Seeders (ComprehensiveDataSeeder, LoanPlanSeeder, LoanSeeder)
  - Factories (LoanFactory)
  - Tests (LoanScheduleTest)
  - Migrations


