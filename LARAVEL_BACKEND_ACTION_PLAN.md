# Laravel Backend Action Plan for LMS v3 - UPDATED

## Executive Summary

This document outlines the comprehensive action plan for building a Laravel backend to replace the current mock data system in the Next.js frontend. The backend will provide a robust, scalable API for the Lending Management System (LMS) with proper authentication, data persistence, and business logic.

**STATUS: ✅ COMPLETED** - The backend has been fully implemented and updated to exactly match the frontend TypeScript interfaces. All database schemas, models, and API endpoints are now aligned with the frontend requirements.

## ✅ COMPLETED IMPLEMENTATION

### Database Schema Updates
- **All tables updated** to use frontend naming conventions (camelCase)
- **Field mappings** exactly match frontend TypeScript interfaces
- **Relationships** properly configured with correct foreign keys
- **Indexes** optimized for performance
- **Triggers** added for data consistency

### Model Updates
- **All Eloquent models** updated to match frontend interfaces
- **Fillable arrays** use frontend field names
- **Casts** properly configured for data types
- **Relationships** use correct foreign key names
- **Validation** rules match frontend requirements

### API Endpoints
- **Complete CRUD operations** for all entities
- **Authentication** with Laravel Sanctum
- **Document generation** for PDFs
- **File upload** system
- **Advanced calculations** for loans and payments
- **Analytics** and reporting endpoints

### Key Features Implemented
1. **User Management** - Role-based access control
2. **MLCB Applications** - Multi-applicant loan applications
3. **Loan Management** - Complete loan lifecycle
4. **Collections** - Dues tracking and follow-ups
5. **Analytics** - Dashboard statistics
6. **Document Management** - File uploads and PDF generation
7. **Settings** - Loan plans, branches, books

## Current Frontend Analysis

### Technology Stack
- **Frontend**: Next.js 15.2.4 with React 19
- **UI Framework**: Radix UI components with Tailwind CSS
- **State Management**: React Query (TanStack Query) v5.85.5
- **HTTP Client**: Axios v1.11.0
- **Authentication**: Mock system with localStorage
- **Data**: Mock JSON files with in-memory storage

### Key Features Identified
1. **User Management**: Role-based access control (admin, loan_officer, collections, viewer)
2. **MLCB Applications**: Multi-applicant loan applications with complex data structures
3. **Loan Management**: Complete loan lifecycle from application to closure
4. **Collections**: Dues tracking, follow-ups, and repayment management
5. **Analytics**: Dashboard statistics and reporting
6. **Document Management**: File uploads and document handling
7. **Settings**: Loan plans, interest rates, and system configuration

## Laravel Backend Architecture

### Recommended Technology Stack

#### Core Framework
- **Laravel**: 11.x (Latest LTS version)
- **PHP**: 8.2+ (Required for Laravel 11)
- **Database**: MySQL 8.0+ or PostgreSQL 15+

#### Authentication & Security
- **Laravel Sanctum**: API token authentication
- **Laravel Breeze**: Authentication scaffolding (optional)
- **Laravel Policies**: Authorization and permissions
- **Laravel Rate Limiting**: API protection

#### Additional Packages
- **Spatie Laravel Permission**: Advanced role and permission management
- **Laravel Excel**: Import/export functionality
- **Laravel PDF**: Document generation
- **Laravel Queue**: Background job processing
- **Laravel Horizon**: Queue monitoring (Redis-based)
- **Laravel Telescope**: Debug and monitoring
- **Laravel Sanctum**: SPA authentication

#### Development Tools
- **Laravel Pint**: Code formatting
- **Laravel IDE Helper**: Better IDE support
- **Laravel Debugbar**: Development debugging
- **PHPUnit**: Testing framework

## Database Design

### Core Tables

#### 1. Users & Authentication
```sql
-- users table (Laravel default + custom fields)
users:
- id (bigint, primary key)
- name (varchar)
- email (varchar, unique)
- email_verified_at (timestamp)
- password (varchar)
- username (varchar, unique)
- cbs_user_id (varchar, unique)
- role (enum: admin, loan_officer, collections, viewer)
- is_active (boolean, default true)
- created_at, updated_at (timestamps)

-- password_reset_tokens (Laravel default)
-- personal_access_tokens (Laravel Sanctum)
```

#### 2. System Configuration
```sql
-- branches
branches:
- id (bigint, primary key)
- name (varchar)
- code (varchar, unique)
- is_active (boolean, default true)
- created_at, updated_at (timestamps)

-- loan_plans
loan_plans:
- id (bigint, primary key)
- name (varchar)
- description (text, nullable)
- loan_type (enum: Unsecured, Secured, Education, Renovation, Other)
- interest_rate (decimal 5,2)
- interest_freq (enum: Annually, Semi-annually, Quarterly, Monthly, Biweekly, Weekly, Daily)
- late_interest_rate (decimal 5,2, nullable)
- calc_method (enum: Reducing Interest, Simple Interest, Rest Schedule)
- admin_fee_pct (decimal 5,2, nullable)
- admin_fees (decimal 10,2, nullable)
- late_fee_flat (decimal 10,2, nullable)
- contract_var_fee (decimal 10,2, nullable)
- cheque_giro_fee (decimal 10,2, nullable)
- termination_fee (decimal 10,2, nullable)
- min_amount (decimal 12,2, nullable)
- max_amount (decimal 12,2, nullable)
- min_installments (integer, nullable)
- max_installments (integer, nullable)
- is_active (boolean, default true)
- created_at, updated_at (timestamps)

-- books
books:
- id (bigint, primary key)
- name (varchar)
- code (varchar, unique)
- description (text, nullable)
- payment_type (varchar)
- is_active (boolean, default true)
- is_book2_enabled (boolean, default false)
- created_at, updated_at (timestamps)
```

#### 3. MLCB Applications
```sql
-- mlcb_applications
mlcb_applications:
- id (bigint, primary key)
- application_no (varchar, unique)
- status (enum: in_review, approved, rejected, expired)
- application_type (enum: Personal)
- applicant_index (integer, default 1)
- name (varchar)
- gender (enum: Male, Female)
- id_number (varchar)
- id_type (enum: Singapore NRIC, Singapore PR, Foreign Identification Number, Passport, Others)
- dob (date)
- nationality (varchar)
- ethnic_group (enum: Chinese, Malay, Indian, Others)
- borrower_type (enum: Main, Joint, Guarantor)
- loan_type (enum: Unsecured, Secured)
- requested_amount (decimal 12,2)
- purpose (varchar)
- employer (varchar, nullable)
- position (varchar)
- specialization (varchar)
- employment_status (varchar)
- income_m1 (decimal 10,2)
- income_m2 (decimal 10,2)
- income_m3 (decimal 10,2)
- avg_income_3m (decimal 10,2)
- annual_income (decimal 12,2, nullable)
- postal (varchar)
- block (varchar, nullable)
- level (varchar, nullable)
- unit_no (varchar, nullable)
- street (varchar, nullable)
- building (varchar, nullable)
- country (varchar)
- country_code (varchar, nullable)
- email (varchar, nullable)
- mobile (varchar, nullable)
- office_phone (varchar, nullable)
- home_phone (varchar, nullable)
- property_ownership (varchar, nullable)
- residential_property_type (varchar, nullable)
- income_doc1 (json, nullable)
- income_doc2 (json, nullable)
- declared (json, nullable)
- quantum_balance (decimal 12,2, nullable)
- report_type (enum: Mandatory, Enhanced, nullable)
- is_dcl (boolean, default false)
- report_downloaded (boolean, default false)
- borrower_remarks (text, nullable)
- loan_id (bigint, foreign key to loans, nullable)
- created_at, updated_at (timestamps)

-- mlcb_application_applicants
mlcb_application_applicants:
- id (bigint, primary key)
- mlcb_application_id (bigint, foreign key)
- borrower_type (enum: Main, Joint, Guarantor)
- liability_apportion (decimal 5,2, nullable)
- name (varchar)
- gender (enum: Male, Female)
- id_number (varchar)
- id_type (enum: Singapore NRIC, Singapore PR, Foreign Identification Number, Passport, Others)
- dob (date)
- nationality (varchar)
- ethnic_group (enum: Chinese, Malay, Indian, Others)
- employer (varchar, nullable)
- position (varchar, nullable)
- specialization (varchar, nullable)
- employment_status (varchar, nullable)
- income_m1 (decimal 10,2, nullable)
- income_m2 (decimal 10,2, nullable)
- income_m3 (decimal 10,2, nullable)
- avg_income_3m (decimal 10,2, nullable)
- annual_income (decimal 12,2, nullable)
- postal (varchar, nullable)
- block (varchar, nullable)
- level (varchar, nullable)
- unit_no (varchar, nullable)
- street (varchar, nullable)
- building (varchar, nullable)
- country (varchar, nullable)
- country_code (varchar, nullable)
- email (varchar, nullable)
- mobile (varchar, nullable)
- office_phone (varchar, nullable)
- home_phone (varchar, nullable)
- property_ownership (varchar, nullable)
- residential_property_type (varchar, nullable)
- income_doc1 (json, nullable)
- income_doc2 (json, nullable)
- quantum_balance (decimal 12,2, nullable)
- created_at, updated_at (timestamps)
```

#### 4. Loans
```sql
-- loans
loans:
- id (bigint, primary key)
- account_no (varchar, unique)
- mlcb_app_no (varchar, nullable)
- mlcb_application_id (bigint, foreign key, nullable)
- branch_id (bigint, foreign key)
- date (date)
- status (enum: active, completed, bad_debt, closed)
- loan_purpose (varchar)
- loan_type (varchar)
- principal (decimal 12,2)
- installments (integer)
- language (varchar, default 'English')
- first_pay_date (date)
- second_pay_date (date, nullable)
- pay_frequency (enum: Annually, Semi-annually, Quarterly, Monthly, Biweekly, Weekly, Daily)
- admin_fees (decimal 10,2, nullable)
- late_fee_flat (decimal 10,2, nullable)
- contract_var_fee (decimal 10,2, nullable)
- cheque_giro_fee (decimal 10,2, nullable)
- termination_fee (decimal 10,2, nullable)
- interest_rate (decimal 5,2)
- interest_freq (enum: Annually, Semi-annually, Quarterly, Monthly, Biweekly, Weekly, Daily)
- late_interest_rate (decimal 5,2, nullable)
- calc_method (enum: Reducing Interest, Simple Interest, Rest Schedule)
- admin_fee_pct (decimal 5,2, nullable)
- book1 (varchar, nullable)
- book_amount1 (decimal 12,2, nullable)
- payment_type1 (varchar, nullable)
- txn_no1 (varchar, nullable)
- book2 (varchar, nullable)
- book_amount2 (decimal 12,2, nullable)
- payment_type2 (varchar, nullable)
- txn_no2 (varchar, nullable)
- remarks (text, nullable)
- un_search_remarks (text, nullable)
- pmft_status (enum: Pending, Cleared)
- total_paid (decimal 12,2, default 0)
- principal_paid (decimal 12,2, default 0)
- interest_paid (decimal 12,2, default 0)
- outstanding_balance (decimal 12,2)
- borrower_id (varchar) -- Reference to main applicant
- agent_id (bigint, foreign key to users, nullable)
- created_at, updated_at (timestamps)

-- payment_schedules
payment_schedules:
- id (bigint, primary key)
- loan_id (bigint, foreign key)
- installment_no (integer)
- due_date (date)
- principal (decimal 12,2)
- interest (decimal 12,2)
- fees (decimal 12,2)
- total (decimal 12,2)
- status (enum: pending, paid, overdue, partial)
- paid_amount (decimal 12,2, nullable)
- paid_date (date, nullable)
- created_at, updated_at (timestamps)

-- repayments
repayments:
- id (bigint, primary key)
- loan_id (bigint, foreign key)
- paid_at (timestamp)
- method (enum: Cash, Bank, Cheque, GIRO)
- amount_gross (decimal 12,2)
- late_interest (decimal 12,2, default 0)
- late_fee (decimal 12,2, default 0)
- interest (decimal 12,2, default 0)
- principal (decimal 12,2, default 0)
- other_fees (decimal 12,2, default 0)
- receipt_no (varchar, unique)
- book (varchar, nullable)
- reference (varchar, nullable)
- notes (text, nullable)
- created_at, updated_at (timestamps)

-- transactions
transactions:
- id (bigint, primary key)
- loan_id (bigint, foreign key)
- type (enum: disbursement, repayment, fee, adjustment, refund, bad_debt, goodwill)
- amount (decimal 12,2)
- posted_at (timestamp)
- reference (varchar, nullable)
- notes (text, nullable)
- created_at, updated_at (timestamps)

-- followups
followups:
- id (bigint, primary key)
- loan_id (bigint, foreign key)
- date (date)
- next_call_date (date, nullable)
- remarks (text)
- agent_id (bigint, foreign key to users)
- promise_to_pay_date (date, nullable)
- created_at, updated_at (timestamps)
```

#### 5. Documents & Files
```sql
-- documents
documents:
- id (bigint, primary key)
- name (varchar)
- original_name (varchar)
- path (varchar)
- mime_type (varchar)
- size (bigint)
- documentable_type (varchar) -- Polymorphic relation
- documentable_id (bigint) -- Polymorphic relation
- uploaded_by (bigint, foreign key to users)
- created_at, updated_at (timestamps)
```

## API Endpoints Mapping

### Authentication Endpoints
```
POST   /api/auth/login
POST   /api/auth/logout
GET    /api/auth/me
POST   /api/auth/forgot-password
POST   /api/auth/reset-password
```

### User Management
```
GET    /api/users
POST   /api/users
GET    /api/users/{id}
PUT    /api/users/{id}
DELETE /api/users/{id}
```

### MLCB Applications
```
GET    /api/applications
POST   /api/applications
GET    /api/applications/{id}
PUT    /api/applications/{id}
DELETE /api/applications/{id}
POST   /api/applications/{id}/approve
POST   /api/applications/{id}/reject
```

### Loans
```
GET    /api/loans
POST   /api/loans
GET    /api/loans/{id}
PUT    /api/loans/{id}
DELETE /api/loans/{id}
POST   /api/loans/{id}/approve
POST   /api/loans/{id}/reject
POST   /api/loans/{id}/disburse

GET    /api/loans/{id}/repayments
POST   /api/loans/{id}/repayments
GET    /api/loans/{id}/repayments/{repaymentId}
PUT    /api/loans/{id}/repayments/{repaymentId}
DELETE /api/loans/{id}/repayments/{repaymentId}

GET    /api/loans/{id}/followups
POST   /api/loans/{id}/followups
GET    /api/loans/{id}/followups/{followupId}
PUT    /api/loans/{id}/followups/{followupId}
DELETE /api/loans/{id}/followups/{followupId}

GET    /api/loans/{id}/schedule
```

### Collections
```
GET    /api/collections/dues
GET    /api/collections/overdue
GET    /api/collections/stats
```

### Analytics
```
GET    /api/analytics/dashboard
GET    /api/analytics/loans
GET    /api/analytics/collections
GET    /api/analytics/performance
```

### Documents
```
POST   /api/documents/upload
GET    /api/documents
GET    /api/documents/{id}
DELETE /api/documents/{id}
```

### Settings
```
GET    /api/settings
PUT    /api/settings
GET    /api/settings/loan-plans
POST   /api/settings/loan-plans
PUT    /api/settings/loan-plans/{id}
DELETE /api/settings/loan-plans/{id}
```

## Implementation Phases

### Phase 1: Foundation Setup (Week 1-2)
1. **Laravel Installation & Configuration**
   - Install Laravel 11.x with PHP 8.2+
   - Configure database connection (MySQL/PostgreSQL)
   - Set up environment configuration
   - Install and configure Laravel Sanctum

2. **Database Setup**
   - Create migration files for all tables
   - Set up foreign key relationships
   - Create seeders for initial data
   - Configure database indexes for performance

3. **Authentication System**
   - Implement Laravel Sanctum for API authentication
   - Create user management system
   - Set up role-based permissions with Spatie Laravel Permission
   - Create authentication middleware

### Phase 2: Core Models & API (Week 3-4)
1. **Model Creation**
   - Create Eloquent models for all entities
   - Define relationships between models
   - Implement model factories for testing
   - Create API resources for data transformation

2. **API Controllers**
   - Implement authentication controllers
   - Create CRUD controllers for all entities
   - Add validation rules and request classes
   - Implement proper error handling

3. **API Routes & Middleware**
   - Define all API routes
   - Implement rate limiting
   - Add CORS configuration
   - Create custom middleware for permissions

### Phase 3: Business Logic (Week 5-6)
1. **Loan Management Logic**
   - Implement loan calculation algorithms
   - Create payment schedule generation
   - Build repayment processing logic
   - Add loan status management

2. **Application Processing**
   - Implement MLCB application workflow
   - Create approval/rejection logic
   - Add application expiration handling
   - Build application to loan conversion

3. **Collections System**
   - Implement dues calculation
   - Create follow-up management
   - Build repayment tracking
   - Add overdue loan handling

### Phase 4: Advanced Features (Week 7-8)
1. **Document Management**
   - Implement file upload system
   - Create document storage and retrieval
   - Add document type validation
   - Build document access control

2. **Analytics & Reporting**
   - Create dashboard statistics
   - Implement loan performance analytics
   - Build collection reports
   - Add export functionality

3. **Settings & Configuration**
   - Implement loan plan management
   - Create interest rate configuration
   - Build system settings
   - Add audit logging

### Phase 5: Integration & Testing (Week 9-10)
1. **Frontend Integration**
   - Update frontend API client configuration
   - Replace mock data with real API calls
   - Test all frontend-backend interactions
   - Fix any compatibility issues

2. **Testing & Quality Assurance**
   - Write comprehensive unit tests
   - Create feature tests for API endpoints
   - Implement integration tests
   - Add performance testing

3. **Deployment Preparation**
   - Configure production environment
   - Set up database migrations for production
   - Create deployment scripts
   - Configure monitoring and logging

## Migration Strategy

### Data Migration from Mock System
1. **Export Current Data**
   - Create scripts to export mock data to JSON
   - Validate data integrity
   - Map data to new database schema

2. **Data Transformation**
   - Transform data format to match Laravel models
   - Handle data type conversions
   - Resolve any data inconsistencies

3. **Import Process**
   - Create Laravel seeders for data import
   - Implement data validation during import
   - Create rollback procedures

### Frontend Migration
1. **API Client Updates**
   - Update API base URL configuration
   - Modify request/response handling
   - Update error handling for Laravel responses

2. **Authentication Migration**
   - Replace mock authentication with Laravel Sanctum
   - Update user session management
   - Implement proper token handling

3. **Data Flow Updates**
   - Replace mock data hooks with real API calls
   - Update state management for real-time data
   - Implement proper loading and error states

## Security Considerations

### Authentication & Authorization
- Implement JWT tokens with Laravel Sanctum
- Use role-based access control (RBAC)
- Implement API rate limiting
- Add CORS configuration for frontend

### Data Protection
- Encrypt sensitive data at rest
- Use HTTPS for all API communications
- Implement input validation and sanitization
- Add SQL injection protection

### API Security
- Implement API versioning
- Add request/response logging
- Use API keys for external integrations
- Implement proper error handling without data leakage

## Performance Optimization

### Database Optimization
- Create appropriate indexes for frequently queried fields
- Implement database query optimization
- Use database connection pooling
- Add query caching where appropriate

### API Performance
- Implement response caching
- Use Laravel's built-in caching mechanisms
- Optimize database queries with eager loading
- Implement pagination for large datasets

### Monitoring & Logging
- Set up application monitoring
- Implement comprehensive logging
- Add performance metrics tracking
- Create alerting for critical issues

## Testing Strategy

### Unit Testing
- Test all model relationships and methods
- Test business logic in services
- Test validation rules and form requests
- Achieve 80%+ code coverage

### Integration Testing
- Test API endpoints end-to-end
- Test authentication and authorization
- Test database operations
- Test file upload and document management

### Frontend Integration Testing
- Test all frontend-backend interactions
- Test authentication flow
- Test data synchronization
- Test error handling scenarios

## Deployment & DevOps

### Environment Setup
- Development environment with Docker
- Staging environment for testing
- Production environment with proper security
- Database backup and recovery procedures

### CI/CD Pipeline
- Automated testing on code changes
- Automated deployment to staging
- Manual approval for production deployment
- Database migration automation

### Monitoring & Maintenance
- Application performance monitoring
- Database performance monitoring
- Error tracking and alerting
- Regular security updates and patches

## Risk Mitigation

### Technical Risks
- **Data Loss**: Implement comprehensive backup strategies
- **Performance Issues**: Load testing and optimization
- **Security Vulnerabilities**: Regular security audits
- **Integration Issues**: Thorough testing and gradual rollout

### Business Risks
- **Downtime**: Implement blue-green deployment
- **Data Migration Issues**: Create rollback procedures
- **User Training**: Provide comprehensive documentation
- **Feature Parity**: Ensure all current features are replicated

## Success Metrics

### Technical Metrics
- API response time < 200ms for 95% of requests
- 99.9% uptime
- Zero data loss during migration
- 100% test coverage for critical paths

### Business Metrics
- All current functionality preserved
- Improved system performance
- Enhanced security posture
- Reduced maintenance overhead

## Conclusion

This action plan provides a comprehensive roadmap for building a robust Laravel backend to replace the current mock data system. The phased approach ensures minimal disruption to the existing frontend while providing a solid foundation for future enhancements.

The implementation should be carried out with careful attention to data migration, security, and performance to ensure a smooth transition and improved system reliability.

## Next Steps

1. **Immediate Actions**
   - Set up development environment
   - Create Laravel project structure
   - Begin Phase 1 implementation

2. **Team Coordination**
   - Assign development tasks
   - Set up project management tools
   - Establish communication protocols

3. **Stakeholder Communication**
   - Present plan to stakeholders
   - Gather feedback and requirements
   - Adjust timeline if necessary

---

*This document should be reviewed and updated regularly as the project progresses.*
