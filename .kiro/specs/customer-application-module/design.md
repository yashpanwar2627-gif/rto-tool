# Design Document: Customer Application Module

## Overview

The Customer Application Module provides a comprehensive interface for customers to submit vehicle registration applications, upload required documents, and track their application progress. Built on Laravel 12 with Blade templates and Tailwind CSS, the module integrates with the existing authentication system and follows the established RBAC patterns.

The module consists of four main components:
1. **Customer Dashboard** - Central hub for application management and notifications
2. **Vehicle Registration Form** - Multi-section form for capturing vehicle and ownership details
3. **Document Upload System** - File management with validation, preview, and versioning
4. **Application Workflow** - State machine managing application lifecycle

## Architecture

```mermaid
graph TB
    subgraph "Presentation Layer"
        CD[Customer Dashboard]
        VRF[Vehicle Registration Form]
        DUS[Document Upload UI]
    end
    
    subgraph "Controller Layer"
        AC[ApplicationController]
        DC[DocumentController]
        DBC[DashboardController]
    end
    
    subgraph "Service Layer"
        AS[ApplicationService]
        DS[DocumentService]
        NS[NotificationService]
        VS[ValidationService]
    end
    
    subgraph "Data Layer"
        App[Application Model]
        Doc[ApplicationDocument Model]
        VD[VehicleDetail Model]
        ASH[ApplicationStatusHistory Model]
    end
    
    subgraph "Storage"
        DB[(MySQL Database)]
        FS[File Storage]
    end
    
    CD --> DBC
    VRF --> AC
    DUS --> DC
    
    DBC --> AS
    AC --> AS
    AC --> VS
    DC --> DS
    
    AS --> App
    AS --> VD
    AS --> ASH
    AS --> NS
    DS --> Doc
    DS --> FS
    
    App --> DB
    Doc --> DB
    VD --> DB
    ASH --> DB


## Components and Interfaces

### Controllers

#### ApplicationController
```php
class ApplicationController extends Controller
{
    public function index(): View;                    // List customer's applications
    public function create(): View;                   // Show new application form
    public function store(ApplicationRequest $request): RedirectResponse;  // Create application
    public function show(Application $application): View;  // View application details
    public function edit(Application $application): View;  // Edit draft application
    public function update(ApplicationRequest $request, Application $application): RedirectResponse;
    public function saveDraft(ApplicationRequest $request, ?Application $application = null): JsonResponse;
    public function submit(Application $application): RedirectResponse;
    public function destroy(Application $application): RedirectResponse;  // Delete draft
}
```

#### DocumentController
```php
class DocumentController extends Controller
{
    public function store(DocumentUploadRequest $request, Application $application): JsonResponse;
    public function show(ApplicationDocument $document): Response;  // Preview/download
    public function destroy(ApplicationDocument $document): JsonResponse;
    public function history(ApplicationDocument $document): JsonResponse;  // Version history
}
```

#### CustomerDashboardController
```php
class CustomerDashboardController extends Controller
{
    public function index(): View;  // Dashboard with summary and recent applications
    public function notifications(): JsonResponse;  // Get notifications
    public function markNotificationRead(Notification $notification): JsonResponse;
}
```

### Services

#### ApplicationService
```php
interface ApplicationServiceInterface
{
    public function createApplication(array $data, User $customer): Application;
    public function updateApplication(Application $application, array $data): Application;
    public function saveDraft(Application $application, array $data): Application;
    public function submitApplication(Application $application): Application;
    public function getCustomerApplications(User $customer): Collection;
    public function getApplicationSummary(User $customer): array;
    public function calculateCompletionPercentage(Application $application): int;
    public function validateForSubmission(Application $application): array;  // Returns missing items
    public function changeStatus(Application $application, string $status, ?string $notes = null): Application;
}
```

#### DocumentService
```php
interface DocumentServiceInterface
{
    public function uploadDocument(Application $application, UploadedFile $file, string $category, ?string $label = null): ApplicationDocument;
    public function validateFile(UploadedFile $file, string $category): array;  // Returns validation result
    public function deleteDocument(ApplicationDocument $document): bool;
    public function getDocumentsByCategory(Application $application): Collection;
    public function getDocumentHistory(ApplicationDocument $document): Collection;
    public function reuploadDocument(ApplicationDocument $document, UploadedFile $file): ApplicationDocument;
}
```

#### ValidationService
```php
interface ValidationServiceInterface
{
    public function validateVehicleRC(string $rc): bool;
    public function validateMobileNumber(string $mobile): bool;
    public function validateChassisNumber(string $chassis): bool;
    public function validateEngineNumber(string $engine): bool;
    public function isRCUnique(string $rc, ?int $excludeApplicationId = null): bool;
}
```

### Form Requests

#### ApplicationRequest
```php
class ApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Basic Information
            'vehicle_rc' => ['required', 'string', 'regex:/^[A-Z]{2}[0-9]{2}[A-Z]{1,2}[0-9]{4}$/'],
            'insurance_policy' => ['required', 'string', 'max:50'],
            'pucc_number' => ['required', 'string', 'max:30'],
            'aadhar_number' => ['required', 'digits:12'],
            
            // Ownership Details
            'owner_name' => ['required', 'string', 'max:100'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'co_owner_name' => ['nullable', 'string', 'max:100'],
            'mobile_number' => ['required', 'digits:10'],
            'location' => ['required', 'string'],
            
            // Vehicle Details
            'city' => ['required', 'string'],
            'state' => ['required', 'string'],
            'vehicle_number' => ['required', 'string', 'max:20'],
            'chassis_number' => ['required', 'string', 'regex:/^[A-Z0-9]{17}$/'],
            'engine_number' => ['required', 'string', 'regex:/^[A-Z0-9]{6,20}$/'],
            'registration_form_number' => ['nullable', 'string', 'max:30'],
        ];
    }
}
```

#### DocumentUploadRequest
```php
class DocumentUploadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'file' => ['required', 'file'],
            'category' => ['required', 'string', Rule::in([
                'vehicle_rc', 'insurance', 'pucc', 'aadhar', 
                'vehicle_photo', 'owner_photo'
            ])],
            'label' => ['nullable', 'string', Rule::in([
                'front', 'back', 'left_side', 'right_side'
            ])],
        ];
    }
}
```


## Data Models

### Application Model
```php
class Application extends Model
{
    protected $fillable = [
        'customer_id',
        'reference_number',
        'status',
        'submitted_at',
        'completed_at',
    ];
    
    protected $casts = [
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
    
    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_VERIFIED = 'verified';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REJECTED = 'rejected';
    
    public function customer(): BelongsTo;
    public function vehicleDetail(): HasOne;
    public function documents(): HasMany;
    public function statusHistory(): HasMany;
}
```

### VehicleDetail Model
```php
class VehicleDetail extends Model
{
    protected $fillable = [
        'application_id',
        // Basic Information
        'vehicle_rc',
        'insurance_policy',
        'insurance_expiry',
        'pucc_number',
        'pucc_expiry',
        'aadhar_number',
        // Ownership Details
        'owner_name',
        'driver_name',
        'co_owner_name',
        'mobile_number',
        'location',
        // Vehicle Details
        'city',
        'state',
        'vehicle_number',
        'chassis_number',
        'engine_number',
        'registration_form_number',
    ];
    
    protected $casts = [
        'insurance_expiry' => 'date',
        'pucc_expiry' => 'date',
    ];
    
    public function application(): BelongsTo;
}
```

### ApplicationDocument Model
```php
class ApplicationDocument extends Model
{
    protected $fillable = [
        'application_id',
        'category',
        'label',
        'original_filename',
        'stored_filename',
        'file_path',
        'file_type',
        'file_size',
        'status',
        'rejection_reason',
        'verified_at',
        'verified_by',
        'version',
        'parent_document_id',
    ];
    
    protected $casts = [
        'verified_at' => 'datetime',
    ];
    
    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';
    
    public function application(): BelongsTo;
    public function verifiedBy(): BelongsTo;
    public function previousVersions(): HasMany;
    public function parentDocument(): BelongsTo;
}
```

### ApplicationStatusHistory Model
```php
class ApplicationStatusHistory extends Model
{
    protected $fillable = [
        'application_id',
        'from_status',
        'to_status',
        'changed_by',
        'notes',
    ];
    
    public function application(): BelongsTo;
    public function changedBy(): BelongsTo;
}
```

### Database Schema

```sql
-- applications table
CREATE TABLE applications (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    customer_id BIGINT UNSIGNED NOT NULL,
    reference_number VARCHAR(20) UNIQUE,
    status ENUM('draft', 'submitted', 'under_review', 'verified', 'completed', 'rejected') DEFAULT 'draft',
    submitted_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- vehicle_details table
CREATE TABLE vehicle_details (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    application_id BIGINT UNSIGNED NOT NULL UNIQUE,
    vehicle_rc VARCHAR(20),
    insurance_policy VARCHAR(50),
    insurance_expiry DATE,
    pucc_number VARCHAR(30),
    pucc_expiry DATE,
    aadhar_number VARCHAR(12),
    owner_name VARCHAR(100),
    driver_name VARCHAR(100),
    co_owner_name VARCHAR(100),
    mobile_number VARCHAR(10),
    location VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    vehicle_number VARCHAR(20),
    chassis_number VARCHAR(17),
    engine_number VARCHAR(20),
    registration_form_number VARCHAR(30),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- application_documents table
CREATE TABLE application_documents (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    application_id BIGINT UNSIGNED NOT NULL,
    category VARCHAR(30) NOT NULL,
    label VARCHAR(30),
    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(20) NOT NULL,
    file_size INT UNSIGNED NOT NULL,
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    rejection_reason TEXT,
    verified_at TIMESTAMP NULL,
    verified_by BIGINT UNSIGNED,
    version INT UNSIGNED DEFAULT 1,
    parent_document_id BIGINT UNSIGNED,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_document_id) REFERENCES application_documents(id) ON DELETE SET NULL
);

-- application_status_history table
CREATE TABLE application_status_history (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    application_id BIGINT UNSIGNED NOT NULL,
    from_status VARCHAR(20),
    to_status VARCHAR(20) NOT NULL,
    changed_by BIGINT UNSIGNED,
    notes TEXT,
    created_at TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
);
```


## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Dashboard Summary Counts Match Application Statuses
*For any* set of applications belonging to a customer, the dashboard summary counts (total, pending, completed) SHALL equal the actual count of applications in each respective status category.
**Validates: Requirements 1.1**

### Property 2: Notification Badge Matches Pending Documents
*For any* customer with applications, the notification badge count SHALL equal the number of documents with status 'rejected' or requiring re-upload across all their applications.
**Validates: Requirements 1.3**

### Property 3: Status Change Creates Notification
*For any* application status change, a notification record SHALL be created containing the application reference, new status, timestamp, and action link.
**Validates: Requirements 1.5**

### Property 4: Vehicle RC Validation
*For any* string input, the Vehicle RC validation SHALL return true only for strings matching the pattern `[A-Z]{2}[0-9]{2}[A-Z]{1,2}[0-9]{4}` and false for all other strings.
**Validates: Requirements 2.2**

### Property 5: Mobile Number Validation
*For any* string input, the mobile number validation SHALL return true only for strings containing exactly 10 numeric digits and false for all other strings.
**Validates: Requirements 2.3**

### Property 6: Chassis and Engine Number Validation
*For any* string input, chassis number validation SHALL return true only for 17-character alphanumeric strings, and engine number validation SHALL return true only for 6-20 character alphanumeric strings.
**Validates: Requirements 2.5**

### Property 7: Required Field Validation Prevents Submission
*For any* application with one or more empty required fields, the submission validation SHALL return false and include all missing field names in the error list.
**Validates: Requirements 2.6**

### Property 8: File Upload Validation
*For any* uploaded file, the validation SHALL accept files where (type is JPG/PNG AND size ≤ 5MB) OR (type is PDF AND size ≤ 10MB), and reject all other combinations.
**Validates: Requirements 3.1**

### Property 9: Vehicle Photos Require Four Labeled Images
*For any* application submission, the vehicle photos validation SHALL require exactly 4 images with labels 'front', 'back', 'left_side', and 'right_side', rejecting submissions with fewer, more, or incorrectly labeled photos.
**Validates: Requirements 3.2**

### Property 10: Upload Assigns Pending Status and Timestamp
*For any* successfully uploaded document, the document record SHALL have status 'pending' and a non-null created_at timestamp within 1 second of upload time.
**Validates: Requirements 3.5**

### Property 11: Rejected Document Shows Reason and Allows Re-upload
*For any* document with status 'rejected', the document record SHALL have a non-empty rejection_reason field, and the system SHALL allow uploading a new version linked to the original.
**Validates: Requirements 3.6**

### Property 12: Draft Save and Load Round-Trip
*For any* application data saved as draft, loading that draft SHALL return data equivalent to the original input for all fields that were populated.
**Validates: Requirements 4.1, 4.2**

### Property 13: Completion Percentage Calculation
*For any* draft application, the completion percentage SHALL equal (number of filled required fields / total required fields) × 100, rounded to the nearest integer.
**Validates: Requirements 4.5**

### Property 14: Submission Validation Returns Missing Items
*For any* application, the submission validation SHALL return an empty list if all required fields and documents are present, or a list containing exactly the names of missing items otherwise.
**Validates: Requirements 5.1, 5.2**

### Property 15: Submission Changes Status and Records Timestamp
*For any* valid application submission, the application status SHALL change from 'draft' to 'submitted' and submitted_at SHALL be set to a timestamp within 1 second of submission time.
**Validates: Requirements 5.3**

### Property 16: Submission Triggers Email with Reference
*For any* successful application submission, an email SHALL be queued containing the application reference_number and customer email address.
**Validates: Requirements 5.4**

### Property 17: Progress Indicator Reflects Current Status
*For any* application with a given status, the progress indicator SHALL mark all stages up to and including the current status as complete, and subsequent stages as incomplete.
**Validates: Requirements 6.1**

### Property 18: Status Timeline Contains All Changes in Order
*For any* application, the status history timeline SHALL contain all status change records ordered by created_at ascending, with no gaps in the sequence.
**Validates: Requirements 6.3**

### Property 19: Documents Grouped by Category with Status
*For any* application's document list, documents SHALL be grouped by category, and each document SHALL display its current status indicator.
**Validates: Requirements 7.1**

### Property 20: Verified Document Prevents Deletion
*For any* document with status 'verified', the delete operation SHALL return false and the document SHALL remain in the database unchanged.
**Validates: Requirements 7.4**

### Property 21: Document Version History
*For any* document that has been re-uploaded, the version history SHALL contain all previous versions linked via parent_document_id with incrementing version numbers.
**Validates: Requirements 7.5**

### Property 22: Inline Validation Error Messages
*For any* form field that fails validation, an error message SHALL be displayed adjacent to that specific field, and the message SHALL describe the validation failure.
**Validates: Requirements 8.2**

### Property 23: Section Completion Checkmark
*For any* form section where all required fields within that section are filled with valid values, the section header SHALL display a completion indicator.
**Validates: Requirements 8.5**


## Error Handling

### Validation Errors
- **Form Validation**: Return 422 with field-specific error messages in JSON format for AJAX requests, or redirect back with errors for form submissions
- **File Upload Errors**: Return specific error codes for invalid type (INVALID_FILE_TYPE), oversized files (FILE_TOO_LARGE), and upload failures (UPLOAD_FAILED)
- **Duplicate RC**: Return 422 with message indicating the RC number is already registered

### Application Errors
- **Draft Not Found**: Return 404 when accessing non-existent or deleted draft
- **Unauthorized Access**: Return 403 when customer attempts to access another customer's application
- **Invalid Status Transition**: Return 422 when attempting invalid status change (e.g., submitting already submitted application)

### System Errors
- **Storage Failure**: Log error, return 500 with user-friendly message, trigger admin notification
- **Email Failure**: Queue retry, log failure, continue with application process
- **Database Errors**: Wrap in transactions, rollback on failure, return 500

### Error Response Format
```json
{
    "success": false,
    "message": "Human-readable error message",
    "errors": {
        "field_name": ["Specific validation error"]
    },
    "code": "ERROR_CODE"
}
```

## Testing Strategy

### Testing Framework
- **Unit Tests**: PHPUnit (Laravel's default)
- **Property-Based Tests**: PhpQuickCheck library for property-based testing
- **Feature Tests**: Laravel's built-in HTTP testing

### Unit Testing Approach
Unit tests will cover:
- Individual validation methods in ValidationService
- File type and size validation logic
- Completion percentage calculation
- Status transition logic
- Reference number generation

### Property-Based Testing Approach
Property-based tests will use PhpQuickCheck to verify correctness properties:
- Each property from the Correctness Properties section will have a corresponding PBT
- Tests will run minimum 100 iterations with generated inputs
- Generators will create valid and invalid inputs for comprehensive coverage
- Each test will be tagged with format: `**Feature: customer-application-module, Property {number}: {property_text}**`

### Test Categories

#### Validation Tests
- RC number format validation (Property 4)
- Mobile number validation (Property 5)
- Chassis/Engine number validation (Property 6)
- File upload validation (Property 8)
- Required field validation (Property 7)

#### Application Workflow Tests
- Draft save/load round-trip (Property 12)
- Submission validation (Property 14)
- Status transitions (Property 15)
- Completion percentage (Property 13)

#### Document Management Tests
- Upload status assignment (Property 10)
- Rejection handling (Property 11)
- Verified document protection (Property 20)
- Version history (Property 21)

#### Dashboard Tests
- Summary count accuracy (Property 1)
- Notification badge count (Property 2)
- Status change notifications (Property 3)

### Integration Tests
- Complete application submission flow
- Document upload and verification flow
- Email notification delivery
- File storage operations

### Test Data Generators
```php
// Example generators for property-based tests
class ApplicationGenerators
{
    public static function validVehicleRC(): Generator;      // Generates valid RC formats
    public static function invalidVehicleRC(): Generator;    // Generates invalid RC formats
    public static function validMobileNumber(): Generator;   // 10-digit numbers
    public static function applicationData(): Generator;     // Complete application data
    public static function documentFile(): Generator;        // Valid file uploads
}
```
