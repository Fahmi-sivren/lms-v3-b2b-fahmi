# Admin Panel Backend Implementation - COMPLETE ✅

## Summary

Complete backend and database implementation for the `/admin` page with full persistence, replacing cache-only storage. All features from the admin frontend now have proper backend support.

---

## 📋 What Was Built

### Database Layer (7 New Tables)
✅ All tables use **camelCase** naming convention
1. **systemSettings** - timezone, dateFormat, maintenanceMode
2. **companySettings** - Company info + logo (stored as longblob in DB)
3. **companyAddresses** - Multiple addresses support
4. **emailTemplates** - Email templates with variable support
5. **securitySettings** - IP whitelist, dashlet config
6. **backupLogs** - Backup history tracking
7. **Removed** `print_settings` and `print_documents` (duplicates from management)

### Models (6 New Models)
All models use `CamelCaseJson` trait:
- `SystemSetting` - Singleton with `current()` method
- `CompanySetting` - Logo accessor `logoDataUrl`
- `CompanyAddress` - Related to CompanySetting
- `EmailTemplate` - Variable replacement `render()` method
- `SecuritySetting` - IP validation
- `BackupLog` - File size formatter

### Services (2 New Services)
- `LogoService` - Image validation, processing
- `BackupService` - DB backup/restore (MySQL)

### Controllers (6 Total)
- `SettingsController` *(updated)* - Database persistence, logo upload
- `UserManagementController` *(new)* - Full CRUD for users
- `RoleManagementController` *(new)* - Roles & permissions (Spatie)
- `EmailTemplateController` *(new)* - Template CRUD
- `SecuritySettingsController` *(new)* - Security config, cache clear
- `BackupController` *(new)* - Backup operations

### Form Requests (10 New Validation Classes)
All with proper authorization checks:
- System/Company settings
- User/Role management
- Email settings/templates
- Security settings

### Seeders
- `RolesAndPermissionsSeeder` - 5 roles, 40+ permissions
- `EmailTemplateSeeder` - 6 email templates

### API Routes (25+ New Endpoints)
All protected with Spatie permissions:
```
/settings/system        - GET, PUT
/settings/company       - GET, PUT
/settings/logo          - POST, GET
/settings/addresses     - GET, POST, PUT, DELETE
/users                  - GET, POST, PUT, DELETE
/roles                  - GET, POST, PUT, DELETE
/permissions            - GET
/templates              - GET, POST, PUT, DELETE
/settings/security      - GET, PUT
/settings/cache/clear   - POST
/backups                - GET, POST, PUT, DELETE, Download
```

---

## 🎯 Key Decisions

### Logo Storage (Hybrid Approach)
- **Company Logo**: Database (longblob) - Simple, always with company data
- **Other Files**: File system - Better performance for documents/backups
- Logo served as base64 data URL to frontend

### Security
- Encrypted: SMTP passwords, OAuth secrets (Laravel encryption)
- Permission-based routing (Spatie)
- IP whitelist support
- Cache management

### Roles System
5 default roles created:
1. **super-admin** - Full access
2. **admin** - Most permissions
3. **manager** - Loan/payment management
4. **officer** - Basic operations
5. **viewer** - Read-only

---

## 🚀 Next Steps

### 1. Run Database Migrations
```bash
cd backend
php artisan migrate:fresh --seed
```
This will:
- Drop existing tables and recreate
- Remove duplicate print_settings/print_documents
- Create all 7 new admin tables
- Seed default data (roles, permissions, settings, templates)

### 2. Create Storage Link (Optional - for future file uploads)
```bash
php artisan storage:link
```

### 3. Test Backend Endpoints
Run these commands to verify:
```bash
# Get system settings
curl http://localhost:8000/api/settings/system

# Get company settings
curl http://localhost:8000/api/settings/company

# Get roles
curl http://localhost:8000/api/roles
```

### 4. Update Frontend Integration
The frontend (`/app/admin/page.tsx`) needs to be updated to use new endpoints:

**Current Frontend Calls:**
```typescript
// OLD - Update these
await apiClient.get('/settings')  
await apiClient.put('/settings', { timezone, dateFormat })
await apiClient.put('/settings/company', companyData)
```

**New Backend Endpoints:**
```typescript
// NEW - Use these instead
await apiClient.get('/settings/system')
await apiClient.put('/settings/system', { timezone, dateFormat, maintenanceMode })
await apiClient.get('/settings/company')  // Now includes addresses
await apiClient.put('/settings/company', companyData)
await apiClient.post('/settings/logo', formData)  // Multipart for logo upload
```

---

## 📝 Frontend Integration Guide

### Update Required Files:

1. **`frontend/lib/api-endpoints.ts`** - Add new endpoint constants
2. **`frontend/app/api/admin-settings.ts`** - Update API functions
3. **`frontend/app/admin/page.tsx`** - Update API calls

### Example Frontend Changes:

```typescript
// frontend/lib/api-endpoints.ts
export const API_ENDPOINTS = {
  // ... existing
  SETTINGS_SYSTEM: '/settings/system',
  SETTINGS_COMPANY: '/settings/company',
  SETTINGS_LOGO: '/settings/logo',
  SETTINGS_ADDRESSES: '/settings/addresses',
  USERS: '/users',
  ROLES: '/roles',
  PERMISSIONS: '/permissions',
  EMAIL_SETTINGS: '/settings/email',
  EMAIL_TEMPLATES: '/templates',
  SECURITY_SETTINGS: '/settings/security',
  BACKUPS: '/backups',
}

// frontend/app/admin/page.tsx
// Update logo upload to send multipart/form-data
const handleLogoUpload = async (file: File) => {
  const formData = new FormData()
  formData.append('logo', file)
  
  const response = await apiClient.post('/settings/logo', formData, {
    headers: { 'Content-Type': 'multipart/form-data' }
  })
  
  if (response.success) {
    // Logo URL returned as base64 data URL
    const logoUrl = response.data.logoUrl  // data:image/png;base64,...
  }
}
```

---

## ✅ Testing Checklist

### System Settings
- [ ] Get system settings
- [ ] Update timezone
- [ ] Update date format
- [ ] Toggle maintenance mode

### Company Settings
- [ ] Get company settings with addresses
- [ ] Update company info
- [ ] Upload logo (check file size, type validation)
- [ ] Get logo data URL
- [ ] Create new address
- [ ] Update address
- [ ] Delete branch address (should fail for primary)

### User Management
- [ ] List users with pagination
- [ ] Create new user with role
- [ ] Update user
- [ ] Toggle user active status
- [ ] Delete user (should fail for self)
- [ ] Search users

### Role Management
- [ ] List all roles
- [ ] Get permissions list
- [ ] Create custom role with permissions
- [ ] Update role permissions
- [ ] Delete role (should fail for system roles)

### Email Settings
- [ ] Get email settings (passwords should be masked)
- [ ] Update SMTP settings
- [ ] Test SMTP connection
- [ ] Update OAuth settings

### Email Templates
- [ ] List templates
- [ ] Create custom template
- [ ] Update template
- [ ] Toggle template active status
- [ ] Delete template
- [ ] Test variable replacement

### Security
- [ ] Get security settings
- [ ] Update IP whitelist
- [ ] Update dashlet settings
- [ ] Clear server cache

### Backups
- [ ] List all backups
- [ ] Create manual backup
- [ ] Download backup file
- [ ] Restore from backup
- [ ] Delete backup

---

## 🔒 Security Notes

### Permission Requirements
Routes are protected by Spatie permissions:
- `edit-system-settings` - System config
- `edit-company-settings` - Company info, logo
- `create-users`, `edit-users`, `delete-users` - User management
- `create-roles`, `edit-roles` - Role management
- `edit-email-settings` - Email config
- `edit-security-settings` - Security, cache
- `manage-backups`, `create-backups`, `restore-backups` - Backups

### Encrypted Fields
Auto-encrypted in models:
- `smtpPassword` (EmailSetting)
- `googleClientSecret` (EmailSetting)

### Rate Limiting
All routes under `auth:sanctum` middleware with rate limiting (500 requests/minute).

---

## 📚 Database Schema

### Company Settings Table
```sql
companySettings:
  - id
  - lenderName, uenNo, licenseNumber, referenceNumber, lenderBranch
  - logoData (LONGBLOB), logoMimeType, logoSize
  - contactPerson, position, servicePhone, handPhone, otherPhone, fax, email
  - dataProtectionOfficer
  - giroOrgId, giroBankAccount, bank, branch, accountNumber, giroSwiftCode
  - timestamps

companyAddresses:
  - id, companySettingsId (FK)
  - type (primary/branch), name, address
  - blk, level, unit, street, building, city, state, country, postalCode
  - timestamps
```

---

## 🎉 Implementation Complete!

All backend work is done. The admin panel now has:
- ✅ Full database persistence
- ✅ Proper authentication & authorization
- ✅ User & role management
- ✅ Email configuration with templates
- ✅ Security settings
- ✅ Backup & restore functionality
- ✅ Logo storage in database
- ✅ camelCase naming throughout

**Ready for frontend integration and testing!**

