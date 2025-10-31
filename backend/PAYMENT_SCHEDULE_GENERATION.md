# Payment Schedule Generation

## Overview

Payment schedules are now calculated using the frontend calculation logic and stored in the database. The backend seeder no longer performs calculations but instead loads pre-calculated data from a JSON file.

## Architecture

1. **Frontend Calculation**: All payment schedule calculations are performed using the same logic as the frontend (`frontend/lib/calculations.ts`)
2. **Pre-calculation**: A Node.js script generates payment schedules for all loans
3. **Database Storage**: The seeder loads the pre-calculated data and stores it in the database
4. **Data Retrieval**: The frontend fetches the stored payment schedules from the database

## Files

- `generate_payment_schedules.js` - Node.js script that uses frontend calculation logic
- `payment_schedules.json` - Generated payment schedules data
- `LoanSeeder.php` - Updated seeder that loads pre-calculated data

## Usage

1. **Generate Payment Schedules**:
   ```bash
   node generate_payment_schedules.js
   ```

2. **Run Seeder**:
   ```bash
   php artisan db:seed --class=LoanSeeder
   ```

## Benefits

- **Consistency**: Payment schedules match exactly what the frontend calculates
- **Separation of Concerns**: Backend only stores data, frontend handles calculations
- **Maintainability**: Single source of truth for calculation logic
- **Accuracy**: No discrepancies between frontend and backend calculations

## Payment Schedule Types

### Reducing Interest
- Equal monthly payments
- Interest calculated on remaining principal
- Principal portion increases over time

### Simple Interest
- Equal principal and interest amounts per installment
- Total interest calculated over loan term
- Last installment adjusted for exact totals

### Rest Schedule
- Interest-only payments for most installments
- Principal paid in full at the end
- Equal interest amounts per installment

