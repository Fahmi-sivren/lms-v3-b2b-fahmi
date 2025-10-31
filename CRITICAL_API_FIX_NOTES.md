# Critical API Fix Notes

## Frontend API URL Construction Issue - RESOLVED

### Problem Description
The `authenticatedFetch` method in `frontend/lib/api-client.ts` was incorrectly constructing URLs by adding the base URL (`/api/internal`) to URLs that already included `/api/internal`, resulting in double paths like `/api/internal/api/internal/endpoint`.

### Symptoms
- Recurring 404 errors across ALL management pages
- Print documents, blacklisted borrowers, agents, ledgers, banks, etc. all failing
- Error: `HTTP error! status: 404`
- URLs showing as `/api/internal/api/internal/endpoint` instead of `/api/internal/endpoint`

### Root Cause
In the `authenticatedFetch` method, the URL construction logic was:
```typescript
const baseURL = getApiBaseUrl()  // Returns "/api/internal"
const apiVersion = getApiVersion()  // Returns ""
const fullUrl = apiVersion ? `${baseURL}/${apiVersion}${url}` : `${baseURL}${url}`
```

When `url` was already `/api/internal/print-documents`, this resulted in:
`/api/internal` + `/api/internal/print-documents` = `/api/internal/api/internal/print-documents`

### Solution Applied
Changed the `authenticatedFetch` method to use the URL parameter directly:
```typescript
// For client-side requests, the URL should already include /api/internal
// So we just use the URL as-is
const fullUrl = url
```

### Files Modified
- `frontend/lib/api-client.ts` - Fixed `authenticatedFetch` method

### Prevention
- Always check URL construction in API client methods
- Verify that URLs are not being double-prefixed
- Test API endpoints after any changes to URL construction logic
- Look for patterns like `/api/internal/api/internal/` in network requests

### Impact
This fix resolves 404 errors for ALL management pages:
- ✅ Print Documents
- ✅ Blacklisted Borrowers  
- ✅ Agents
- ✅ Ledgers
- ✅ Banks
- ✅ CAS Lookups
- ✅ Receipts
- ✅ Payments
- ✅ Book Transfers
- ✅ Account Transfers
- ✅ All other management endpoints

### Date Fixed
January 2025

### Notes for Future Development
- This issue would recur whenever changes were made to the system
- Always verify API URL construction when debugging 404 errors
- The `authenticatedFetch` method should NOT construct URLs - it should use them as-is
- Check browser console for URL construction debug logs if issues persist

---

## Inconsistent API Paths Issue - RESOLVED

### Problem Description
The loans page was using inconsistent API paths compared to other pages, causing it to break whenever the `authenticatedFetch` method was fixed.

### Symptoms
- Loans page would break when print documents were fixed
- Recurring 404 errors specifically on loans page
- Error: `HTTP error! status: 404`
- Loans page calling `/loans` instead of `/api/loans`

### Root Cause
The loans page was calling incorrect API endpoints:
- ❌ **Loans page**: Called `/loans` (missing `/api/` prefix)
- ✅ **Print Documents page**: Called `/api/internal/print-documents` (correct)
- ❌ **Delete operations**: Called `/loans/${id}` instead of `/api/loans/${id}`

### Solution Applied
Fixed all API calls in the loans page to use consistent paths:
```typescript
// Before (incorrect)
const url = `/loans?${queryParams.toString()}`
await apiClient.authenticatedFetch(`/loans/${loanToDelete.id}`, { method: "DELETE" })

// After (correct)
const url = `/api/loans?${queryParams.toString()}`
await apiClient.authenticatedFetch(`/api/loans/${loanToDelete.id}`, { method: "DELETE" })
```

### Files Modified
- `frontend/app/loans/page.tsx` - Fixed all API calls to use `/api/loans` prefix

### Prevention
- Ensure all pages use consistent API path patterns
- Management pages should use `/api/internal/endpoint`
- Other pages should use `/api/endpoint` (not just `/endpoint`)
- Always verify API paths match the frontend route structure

### Impact
This fix ensures consistent API calling patterns across all pages:
- ✅ **Management pages**: `/api/internal/endpoint`
- ✅ **Loans page**: `/api/loans`
- ✅ **All API calls**: Properly prefixed with `/api/`

### Date Fixed
January 2025

### Notes for Future Development
- All pages must use consistent API path patterns
- When fixing one page, verify others don't break
- The frontend route structure determines the correct API paths
- Always check that API calls match the existing frontend routes
