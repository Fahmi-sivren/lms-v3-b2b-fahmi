// Test script to verify management API endpoints
const baseUrl = 'http://localhost:8000/api';

const endpoints = [
  'rejected-borrowers',
  'blacklist-reasons', 
  'agents',
  'ledgers',
  'banks',
  'cas-lookups',
  'receipts',
  'payments',
  'book-transfers',
  'account-transfers',
  'bad-debt-recoveries'
];

async function testEndpoints() {
  console.log('Testing Management API Endpoints...\n');
  
  for (const endpoint of endpoints) {
    try {
      const response = await fetch(`${baseUrl}/${endpoint}`);
      const data = await response.json();
      
      if (response.ok && data.success) {
        console.log(`✅ ${endpoint}: ${data.data.length} records`);
      } else {
        console.log(`❌ ${endpoint}: Failed - ${data.message || 'Unknown error'}`);
      }
    } catch (error) {
      console.log(`❌ ${endpoint}: Network error - ${error.message}`);
    }
  }
  
  console.log('\nTest completed!');
}

testEndpoints();
