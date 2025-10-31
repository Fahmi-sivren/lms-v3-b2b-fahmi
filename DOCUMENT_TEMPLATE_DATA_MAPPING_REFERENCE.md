# Document Template Data Mapping Reference

## Overview
This document provides a comprehensive mapping of all dynamic data sources used in document templates, showing frontend labels and their corresponding dynamic sources. All placeholders now use dynamic data from the centralized `DocumentPlaceholderService`.

## Data Source Categories

### 1. Company Settings (Admin Panel) - Dynamic Company Information
**Source:** `CompanySetting::current()`

| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `lender_name` | "Lender Name" | `$companySettings->lenderName` |
| `lender_uen` | "UEN No." | `$companySettings->uenNo` |
| `lender_address` | "Full Address" | `$companySettings->addressFull` |
| `company_bank` | "Bank" | `$companySettings->bank` |
| `company_bank_branch` | "Branch" | `$companySettings->branch` |
| `company_bank_swift` | "Giro Swift code" | `$companySettings->giroSwiftCode` |
| `company_account_name` | "Lender Name" | `$companySettings->lenderName` |
| `company_account_number` | "Account Number" | `$companySettings->accountNumber` |
| `company_license_number` | "License Number" | `$companySettings->licenseNumber` |
| `company_reference_number` | "Reference Number" | `$companySettings->referenceNumber` |
| `company_lender_branch` | "Lender Branch" | `$companySettings->lenderBranch` |
| `company_contact_person` | "Contact Person" | `$companySettings->contactPerson` |
| `company_contact_position` | "Position (Others)" | `$companySettings->position` |
| `company_service_phone` | "Service Phone" | `$companySettings->servicePhone` |
| `company_hand_phone` | "Hand Phone" | `$companySettings->handPhone` |
| `company_other_phone` | "Other Phone" | `$companySettings->otherPhone` |
| `company_email` | "Email" | `$companySettings->email` |
| `company_fax` | "Fax" | `$companySettings->fax` |
| `company_data_protection_officer` | "Data Protection Officer" | `$companySettings->dataProtectionOfficer` |
| `company_giro_org_id` | "Giro Org Id" | `$companySettings->giroOrgId` |
| `company_logo_url` | "Logo URL" | `$companySettings->logoUrl` |
| `company_logo_size` | "Logo Size" | `$companySettings->logoSize` |

### 2. Loan Data - Dynamic Loan-Specific Information
**Source:** `$loan` object

| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `facility_amount` | "Principal Amount" | `$loan->principalFormatted` |
| `loan_amount` | "Principal Amount" | `$loan->principalFormatted` |
| `loan_amount_words` | "Principal Amount (Words)" | `$loan->principalWords` |
| `amount` | "Principal Amount" | `$loan->principal` |
| `loan_purpose` | "Purpose" | `$loan->loanPurpose` |
| `interest_rate` | "Interest Rate" | `$loan->interestRate` |
| `tenor_months` | "Installments" | `$loan->installments` |
| `tenor` | "Tenor" | `$loan->installments` |
| `installment` | "Installments" | `$loan->installments` |
| `market_value` | "Market Value" | `$loan->marketValueFormatted` |
| `upfront_market` | "Market Value" | `$loan->marketValue` |
| `commitment_fee` | "Commitment Fee Amount" | `$loan->commitmentFeeFormatted` |
| `acceptance_fee` | "Commitment Fee Amount" | `$loan->commitmentFeeAmount` |
| `term_date` | "Loan Date" | `$loan->dateFormatted` |
| `property_address` | "Property Address" | `$loan->propertyAddress` |
| `property_market_value` | "Property Market Value" | `$loan->marketValueFormatted` |
| `property_type` | "Property Type" | `$loan->propertyType` |
| `valuation_date` | "Valuation Date" | `$loan->valuationDateFormatted` |
| `utilization_date` | "Utilization Date" | `$loan->utilizationDateFormatted` |
| `upfront_security_property` | "Property Address" | `$loan->propertyAddress` |
| `cancellation_fee_percent` | "Cancellation Fee Percentage" | `$loan->cancellationFeePercentage` |
| `upfront_prepayment_months` | "Prepayment Window Months" | `$loan->prepaymentWindowMonths` |
| `upfront_prepayment_percent` | "Prepayment Fee Percentage" | `$loan->prepaymentFeePercentage` |
| `monthly_instalment` | "Monthly Installment" | `$loan->monthlyInstallment` |
| `redemption_fee_percentage` | "Redemption Fee Percentage" | `$loan->redemptionFeePercentage` |
| `redemption_window_months` | "Redemption Window Months" | `$loan->redemptionWindowMonths` |
| `first_pay_date` | "First Payment Date" | `$loan->firstPayDateFormatted` |
| `second_pay_date` | "Second Payment Date" | `$loan->secondPayDateFormatted` |
| `pay_frequency` | "Payment Frequency" | `$loan->payFrequency` |
| `interest_freq` | "Interest Frequency" | `$loan->interestFreq` |
| `calc_method` | "Calculation Method" | `$loan->calcMethod` |
| `admin_fee_pct` | "Facility Fee (%)" | `$loan->adminFeePct` |
| `admin_fees` | "Facility Fee" | `$loan->adminFees` |
| `late_fee_flat` | "Late Fee Flat" | `$loan->lateFeeFlat` |
| `late_interest_rate` | "Late Interest Rate" | `$loan->lateInterestRate` |
| `lock_in_period` | "Lock-in Period" | `$loan->lockInPeriod` |
| `lenders_bank_name` | "Lender's Bank Name" | `$loan->lendersBank->name` |
| `lenders_bank_address` | "Lender's Bank Address" | `$loan->lendersBank->bankAddress` |
| `lenders_bank_swift` | "Lender's Bank SWIFT" | `$loan->lendersBank->bankSwift` |
| `lenders_bank_account_name` | "Lender's Bank Account Name" | `$loan->lendersBank->accountName` |
| `lenders_bank_account_number` | "Lender's Bank Account Number" | `$loan->lendersBank->accountNumber` |

### 3. Corporate Borrower Data - Dynamic Borrower Information
**Source:** `$loan->corporateBorrower`

| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `borrower_name` | "Company Name" | `$corporateBorrower->companyName` |
| `borrower_reg_no` | "Incorporation Number" | `$corporateBorrower->incorporationNumber` |
| `borrower_registration_number` | "Incorporation Number" | `$corporateBorrower->incorporationNumber` |
| `borrower_incorp_country` | "Incorporation Country" | `$corporateBorrower->incorporationCountry` |
| `borrower_address` | "Incorporation Address" | `$corporateBorrower->incorporationAddress` |
| `borrower_postal_code` | "Postal Code" | `$corporateBorrower->postalCode` |
| `borrower_incorporation_date` | "Incorporation Date" | `$corporateBorrower->incorporationDateFormatted` |
| `borrower_annual_income` | "Company Annual Income" | `$corporateBorrower->companyAnnualIncome` |
| `representative_citizenship` | "Representative Citizenship" | `$corporateBorrower->representativeCitizenship` |
| `representative_designation` | "Representative Designation" | `$corporateBorrower->representativeDesignation` |
| `representative_work_phone` | "Representative Work Phone" | `$corporateBorrower->representativeWorkPhone` |
| `representative_hand_phone` | "Representative Hand Phone" | `$corporateBorrower->representativeHandPhone` |
| `representative_email` | "Representative Email" | `$corporateBorrower->representativeEmail` |
| `representative_bank_account` | "Representative Bank Account" | `$corporateBorrower->representativeBankAccountNo` |
| `representative_bank_name` | "Representative Bank Name" | `$corporateBorrower->representativeBankName` |
| `guarantor_1_name` | "Representative Name" | `$corporateBorrower->representativeName` |
| `guarantor_1_id` | "Representative ID Number" | `$corporateBorrower->representativeIdNumber` |
| `guarantor_1_address` | "Incorporation Address" | `$corporateBorrower->incorporationAddress` |
| `guarantor_2_name` | "Second Guarantor Name" | `static:N/A` |
| `guarantor_2_id` | "Second Guarantor ID" | `static:N/A` |
| `guarantor_2_address` | "Second Guarantor Address" | `static:N/A` |
| `guarantor_2_citizenship` | "Second Guarantor Citizenship" | `static:N/A` |
| `guarantor_2_designation` | "Second Guarantor Designation" | `static:N/A` |
| `guarantor_2_work_phone` | "Second Guarantor Work Phone" | `static:N/A` |
| `guarantor_2_hand_phone` | "Second Guarantor Hand Phone" | `static:N/A` |
| `guarantor_2_email` | "Second Guarantor Email" | `static:N/A` |
| `guarantor_2_bank_account` | "Second Guarantor Bank Account" | `static:N/A` |
| `guarantor_2_bank_name` | "Second Guarantor Bank Name" | `static:N/A` |
| `mortgagor_name` | "Mortgagor Name" | `$loan->mortgagorName` |
| `mortgagor_id` | "Mortgagor ID" | `$loan->mortgagorId` |
| `mortgagor_address` | "Mortgagor Address" | `$loan->mortgagorAddress` |

### 4. Calculated Fields - Dynamic Computed Values
**Source:** Calculations based on loan data

| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `facility_pct_of_mv` | "Loan-to-Value Ratio" | `$loan->percentageOfMarketValue` |
| `interest_total` | "Total Interest Amount" | `$loan->interestTotal` |
| `total_amount` | "Total Loan Amount" | `$loan->totalAmount` |
| `outstanding_balance` | "Outstanding Balance" | `$loan->outstandingBalance` |
| `total_paid` | "Total Paid" | `$loan->totalPaid` |
| `principal_paid` | "Principal Paid" | `$loan->principalPaid` |
| `interest_paid` | "Interest Paid" | `$loan->interestPaid` |
| `current_date` | "Current Date" | `$date->current` |
| `resolution_date` | "Resolution Date" | `$date->current` |
| `resolution_year` | "Resolution Year" | `$date->year` |

### 5. System/Static Fields - Fixed Values
**Source:** System constants or defaults

| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `borrower_incorp_country` | "Incorporation Country" | `static:Singapore` |
| `governing_law` | "Governing Law" | `static:Singapore law` |
| `jurisdiction` | "Jurisdiction" | `static:Singapore` |
| `offer_validity_days` | "Offer Validity Days" | `static:7` |
| `upfront_other_conditions` | "Other Conditions" | `static:1` |
| `upfront_prepayment_notice` | "Prepayment Notice" | `static:4` |
| `cost_and_expense_number` | "Cost and Expense Clause" | `static:18` |
| `gst_and_other_taxes_number` | "GST and Taxes Clause" | `static:19` |
| `confidentially_number` | "Confidentiality Clause" | `static:20` |
| `general_provisions_number` | "General Provisions Clause" | `static:21` |
| `binding_clauses` | "Binding Clauses" | `static:18, 19, 20 and 21` |

## Payment Schedule Table Fields
**Source:** `$loan->paymentSchedules` or calculated

| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `principal_1` to `principal_12` | "Principal Amount (Payment X)" | `$schedule['principal']` |
| `interest_1` to `interest_12` | "Interest Amount (Payment X)" | `$schedule['interest']` |
| `amount_1` to `amount_12` | "Total Amount (Payment X)" | `$schedule['amount']` |
| `payment_due_date_1` to `payment_due_date_12` | "Due Date (Payment X)" | `$schedule['dueDateX']` |
| `payment_fees_1` to `payment_fees_12` | "Fees (Payment X)" | `$schedule['feesX']` |
| `payment_total_1` to `payment_total_12` | "Total Amount (Payment X)" | `$schedule['totalX']` |
| `payment_status_1` to `payment_status_12` | "Status (Payment X)" | `$schedule['statusX']` |
| `payment_is_paid_1` to `payment_is_paid_12` | "Is Paid (Payment X)" | `$schedule['isPaidX']` |
| `payment_paid_amount_1` to `payment_paid_amount_12` | "Paid Amount (Payment X)" | `$schedule['paidAmountX']` |
| `payment_paid_date_1` to `payment_paid_date_12` | "Paid Date (Payment X)" | `$schedule['paidDateX']` |

## Document-Specific Fields

### Letter of Offer
| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `letter_date` | "Letter Date" | `$date->current` |
| `borrower_name_and_address` | "Borrower Name and Address" | Combined borrower info |
| `tenor_years` | "Tenor (Years)" | `round($tenorMonths / 12, 1)` |
| `facility_fee_amount` | "Facility Fee Amount" | `$loan->principal * 0.01` |

### Directors Resolution
| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `lender_name` | "Lender Name" | `$companySettings->lenderName` |
| `lender_uen` | "Lender UEN" | `$companySettings->uenNo` |

### Board Resolution
| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `borrower_name` | "Borrower Name" | `$corporateBorrower->companyName` |
| `loan_amount` | "Loan Amount" | `number_format($loan->principal, 0)` |

### Guarantee
| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `guarantor_name` | "Guarantor Name" | `$corporateBorrower->representativeName` |
| `lender_name` | "Lender Name" | `$companySettings->lenderName` |

### Shareholders Resolution
| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `borrower_name` | "Borrower Name" | `$corporateBorrower->companyName` |
| `lender_name` | "Lender Name" | `$companySettings->lenderName` |
| `lender_uen` | "Lender UEN" | `$companySettings->uenNo` |

### Utilisation Request
| Template Placeholder | Frontend Label | Dynamic Source |
|---------------------|----------------|----------------|
| `requested_amount` | "Requested Amount" | `number_format($loan->principal, 0)` |
| `purpose` | "Purpose" | `$loan->loanPurpose` |

## Testing Checklist

### Company Settings Testing
- [ ] Verify `lender_name` displays company name from admin panel
- [ ] Verify `lender_uen` displays UEN from admin panel
- [ ] Verify `lender_address` displays full address from admin panel
- [ ] Verify `company_bank` displays bank name from admin panel
- [ ] Verify `company_bank_branch` displays branch from admin panel
- [ ] Verify `company_bank_swift` displays SWIFT code from admin panel
- [ ] Verify `company_account_number` displays account number from admin panel

### Loan Data Testing
- [ ] Verify `facility_amount` displays correct principal amount
- [ ] Verify `loan_purpose` displays correct loan purpose
- [ ] Verify `interest_rate` displays correct interest rate
- [ ] Verify `tenor_months` displays correct installment count
- [ ] Verify `market_value` displays correct market value
- [ ] Verify `commitment_fee` displays correct commitment fee
- [ ] Verify `term_date` displays correct loan date

### Borrower Data Testing
- [ ] Verify `borrower_name` displays company name
- [ ] Verify `borrower_reg_no` displays incorporation number
- [ ] Verify `borrower_address` displays incorporation address
- [ ] Verify `guarantor_1_name` displays representative name
- [ ] Verify `guarantor_1_id` displays representative ID

### Mortgagor Data Testing
- [ ] Verify `mortgagor_name` displays mortgagor name
- [ ] Verify `mortgagor_id` displays mortgagor ID
- [ ] Verify `mortgagor_address` displays mortgagor address

### Calculated Fields Testing
- [ ] Verify `facility_pct_of_mv` calculates correctly
- [ ] Verify `monthly_instalment` calculates correctly
- [ ] Verify `interest_total` calculates correctly
- [ ] Verify `total_amount` calculates correctly

## Common Issues and Solutions

### Issue: Missing data in templates
**Solution:** Verify the placeholder name matches exactly in the Word template

### Issue: Incorrect calculations
**Solution:** Check if loan data is properly loaded with relationships

### Issue: Address not displaying
**Solution:** Verify `addressFull` field is populated in company settings

### Issue: Static values not updating
**Solution:** Check if `CompanySetting::current()` is being called and data is properly loaded

## File Locations

- **DocumentPlaceholderService:** `backend/app/Services/DocumentPlaceholderService.php`
- **WordTemplateService:** `backend/app/Services/WordTemplateService.php`
- **CompanySetting Model:** `backend/app/Models/CompanySetting.php`
- **Admin Panel:** `frontend/app/admin/page.tsx`
- **Templates Directory:** `backend/storage/app/templates/`

## Last Updated
Created: [Current Date]
Purpose: Reference for testing and correcting document template data mappings with centralized placeholder system