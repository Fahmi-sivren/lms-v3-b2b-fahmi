import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Copy the frontend calculation logic
function calculatePaymentSchedule(loan) {
  const schedule = [];
  const { principal, installments, interestRate, interestFreq, calcMethod, firstPayDate, payFrequency } = loan;

  // Use interest frequency for interest calculation periods (compounding frequency)
  let interestPeriodsPerYear = 12; // Default to monthly
  if (interestFreq === "Daily") {
    interestPeriodsPerYear = 365;
  } else if (interestFreq === "Weekly") {
    interestPeriodsPerYear = 52;
  } else if (interestFreq === "Biweekly") {
    interestPeriodsPerYear = 26;
  } else if (interestFreq === "Monthly") {
    interestPeriodsPerYear = 12;
  } else if (interestFreq === "Annually") {
    interestPeriodsPerYear = 1;
  }

  // Use payment frequency for payment distribution periods
  let paymentPeriodsPerYear = 12; // Default to monthly
  if (payFrequency === "Annually") {
    paymentPeriodsPerYear = 1;
  } else if (payFrequency === "Semi-annually") {
    paymentPeriodsPerYear = 2;
  } else if (payFrequency === "Quarterly") {
    paymentPeriodsPerYear = 4;
  } else if (payFrequency === "Monthly") {
    paymentPeriodsPerYear = 12;
  } else if (payFrequency === "Biweekly") {
    paymentPeriodsPerYear = 26;
  } else if (payFrequency === "Weekly") {
    paymentPeriodsPerYear = 52;
  } else if (payFrequency === "Payday") {
    paymentPeriodsPerYear = 24; // Assuming bi-weekly paydays, 24 per year
  } else if (payFrequency === "Daily") {
    paymentPeriodsPerYear = 365;
  }
  
  // Convert interest rate based on interest frequency and calculation method
  let periodicRate = 0;
  let annualRate = 0;
  
  if (interestFreq === "Annually") {
    annualRate = interestRate / 100;
  } else if (interestFreq === "Monthly") {
    annualRate = (interestRate / 100) * 12;
  } else if (interestFreq === "Weekly") {
    annualRate = (interestRate / 100) * 52;
  } else if (interestFreq === "Biweekly") {
    annualRate = (interestRate / 100) * 26;
  } else if (interestFreq === "Daily") {
    annualRate = (interestRate / 100) * 365;
  }
  
  if (calcMethod === "Reducing Interest") {
    // For reducing interest, use payment frequency for compounding
    periodicRate = annualRate / paymentPeriodsPerYear;
  } else {
    // For Simple Interest and Rest Schedule, use annual rate for total calculation
    periodicRate = annualRate;
  }
  
  const loanTermYears = installments / paymentPeriodsPerYear;

  // Set up date calculation
  const currentDate = new Date(firstPayDate);

  if (calcMethod === "Reducing Interest") {
    // Reducing Interest - calculate EMI and then distribute principal/interest
    const paymentAmount = principal * (periodicRate * Math.pow(1 + periodicRate, installments)) / (Math.pow(1 + periodicRate, installments) - 1);
    const totalInterest = (paymentAmount * installments) - principal;
    let remainingPrincipal = principal;

    for (let i = 1; i <= installments; i++) {
      let interestAmount = remainingPrincipal * periodicRate;
      let principalAmount = paymentAmount - interestAmount;
      let totalAmount = paymentAmount;
      
      // For the last installment, adjust both principal and interest to ensure exact totals
      if (i === installments) {
        principalAmount = remainingPrincipal;
        const principalSum = schedule.reduce((sum, item) => sum + item.principal, 0) + principalAmount;
        const principalDiff = principal - principalSum;
        if (Math.abs(principalDiff) > 0.0001) {
          principalAmount += principalDiff;
        }

        const interestSum = schedule.reduce((sum, item) => sum + item.interest, 0) + interestAmount;
        const interestDiff = totalInterest - interestSum;
        if (Math.abs(interestDiff) > 0.0001) {
          interestAmount += interestDiff;
        }

        totalAmount = principalAmount + interestAmount;
      } else {
        remainingPrincipal -= principalAmount;
      }

      schedule.push({
        installmentNo: i,
        dueDate: currentDate.toISOString().split("T")[0],
        principal: Math.round(principalAmount * 100) / 100,
        interest: Math.round(interestAmount * 100) / 100,
        fees: 0,
        total: Math.round(totalAmount * 100) / 100,
        status: "pending",
      });

      // Increment date based on payment frequency
      if (payFrequency === "Annually") {
        currentDate.setFullYear(currentDate.getFullYear() + 1);
      } else if (payFrequency === "Semi-annually") {
        currentDate.setMonth(currentDate.getMonth() + 6);
      } else if (payFrequency === "Quarterly") {
        currentDate.setMonth(currentDate.getMonth() + 3);
      } else if (payFrequency === "Monthly") {
        currentDate.setMonth(currentDate.getMonth() + 1);
      } else if (payFrequency === "Biweekly") {
        currentDate.setDate(currentDate.getDate() + 14);
      } else if (payFrequency === "Weekly") {
        currentDate.setDate(currentDate.getDate() + 7);
      } else if (payFrequency === "Payday") {
        currentDate.setDate(currentDate.getDate() + 14); // Bi-weekly paydays
      } else if (payFrequency === "Daily") {
        currentDate.setDate(currentDate.getDate() + 1);
      }
    }
  } else if (calcMethod === "Simple Interest") {
    // Simple Interest - calculate total interest over the loan term
    const totalInterest = principal * periodicRate * loanTermYears;
    const totalAmount = principal + totalInterest;
    const principalPerInstallment = principal / installments;
    const interestPerInstallment = totalInterest / installments;

    for (let i = 1; i <= installments; i++) {
      let principalAmount = principalPerInstallment;
      let interestAmount = interestPerInstallment;
      let totalAmount = principalAmount + interestAmount;
      
      // For the last installment, adjust both principal and interest to ensure exact totals
      if (i === installments) {
        // Calculate exact remaining principal using precise arithmetic
        const exactPrincipalSum = principalPerInstallment * (installments - 1);
        principalAmount = principal - exactPrincipalSum;

        // Calculate exact remaining interest using precise arithmetic
        const exactInterestSum = interestPerInstallment * (installments - 1);
        interestAmount = totalInterest - exactInterestSum;

        totalAmount = principalAmount + interestAmount;
      }

      schedule.push({
        installmentNo: i,
        dueDate: currentDate.toISOString().split("T")[0],
        principal: Math.round(principalAmount * 100) / 100,
        interest: Math.round(interestAmount * 100) / 100,
        fees: 0,
        total: Math.round(totalAmount * 100) / 100,
        status: "pending",
      });

      // For the last installment, adjust the rounded values to ensure exact totals
      if (i === installments) {
        const scheduleItem = schedule[schedule.length - 1];
        const principalSum = schedule.reduce((sum, item, index) => {
          if (index === schedule.length - 1) return sum; // Skip the last item we're adjusting
          return sum + item.principal;
        }, 0);
        const interestSum = schedule.reduce((sum, item, index) => {
          if (index === schedule.length - 1) return sum; // Skip the last item we're adjusting
          return sum + item.interest;
        }, 0);
        
        // Adjust the last installment to ensure exact totals
        scheduleItem.principal = Math.round((principal - principalSum) * 100) / 100;
        scheduleItem.interest = Math.round((totalInterest - interestSum) * 100) / 100;
        scheduleItem.total = Math.round((scheduleItem.principal + scheduleItem.interest) * 100) / 100;
      }

      // Increment date based on payment frequency
      if (payFrequency === "Annually") {
        currentDate.setFullYear(currentDate.getFullYear() + 1);
      } else if (payFrequency === "Semi-annually") {
        currentDate.setMonth(currentDate.getMonth() + 6);
      } else if (payFrequency === "Quarterly") {
        currentDate.setMonth(currentDate.getMonth() + 3);
      } else if (payFrequency === "Monthly") {
        currentDate.setMonth(currentDate.getMonth() + 1);
      } else if (payFrequency === "Biweekly") {
        currentDate.setDate(currentDate.getDate() + 14);
      } else if (payFrequency === "Weekly") {
        currentDate.setDate(currentDate.getDate() + 7);
      } else if (payFrequency === "Payday") {
        currentDate.setDate(currentDate.getDate() + 14); // Bi-weekly paydays
      } else if (payFrequency === "Daily") {
        currentDate.setDate(currentDate.getDate() + 1);
      }
    }
  } else if (calcMethod === "Rest Schedule") {
    // Rest Schedule - interest only payments, principal at the end
    const monthlyInterest = principal * periodicRate / paymentPeriodsPerYear;
    
    for (let i = 1; i <= installments; i++) {
      let principalAmount = 0;
      let interestAmount = monthlyInterest;
      
      if (i === installments) {
        principalAmount = principal; // Principal paid at the end
      }

      schedule.push({
        installmentNo: i,
        dueDate: currentDate.toISOString().split("T")[0],
        principal: Math.round(principalAmount * 100) / 100,
        interest: Math.round(interestAmount * 100) / 100,
        fees: 0,
        total: Math.round((principalAmount + interestAmount) * 100) / 100,
        status: "pending",
      });

      // Increment date based on payment frequency
      if (payFrequency === "Annually") {
        currentDate.setFullYear(currentDate.getFullYear() + 1);
      } else if (payFrequency === "Semi-annually") {
        currentDate.setMonth(currentDate.getMonth() + 6);
      } else if (payFrequency === "Quarterly") {
        currentDate.setMonth(currentDate.getMonth() + 3);
      } else if (payFrequency === "Monthly") {
        currentDate.setMonth(currentDate.getMonth() + 1);
      } else if (payFrequency === "Biweekly") {
        currentDate.setDate(currentDate.getDate() + 14);
      } else if (payFrequency === "Weekly") {
        currentDate.setDate(currentDate.getDate() + 7);
      } else if (payFrequency === "Payday") {
        currentDate.setDate(currentDate.getDate() + 14); // Bi-weekly paydays
      } else if (payFrequency === "Daily") {
        currentDate.setDate(currentDate.getDate() + 1);
      }
    }
  }

  return schedule;
}

// Loan data from the seeder
const loans = [
  {
    accountNo: 'LOAN-2024-001',
    principal: 50000.00,
    installments: 24,
    interestRate: 12.00,
    interestFreq: 'Monthly',
    calcMethod: 'Reducing Interest',
    firstPayDate: '2024-10-24',
    payFrequency: 'Monthly',
  },
  {
    accountNo: 'LOAN-2024-002',
    principal: 100000.00,
    installments: 36,
    interestRate: 10.50,
    interestFreq: 'Monthly',
    calcMethod: 'Simple Interest',
    firstPayDate: '2024-10-20',
    payFrequency: 'Monthly',
  },
  {
    accountNo: 'LOAN-2024-003',
    principal: 25000.00,
    installments: 12,
    interestRate: 8.50,
    interestFreq: 'Monthly',
    calcMethod: 'Rest Schedule',
    firstPayDate: '2024-10-21',
    payFrequency: 'Monthly',
  }
];

// Generate payment schedules for all loans
const paymentSchedules = {};

loans.forEach(loan => {
  console.log(`Generating payment schedule for ${loan.accountNo}...`);
  paymentSchedules[loan.accountNo] = calculatePaymentSchedule(loan);
});

// Write to JSON file
fs.writeFileSync(
  path.join(__dirname, 'payment_schedules.json'),
  JSON.stringify(paymentSchedules, null, 2)
);

console.log('Payment schedules generated and saved to payment_schedules.json');
