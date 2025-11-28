# Design Document: Authentication System

## Overview

The Authentication System provides a secure, multi-role authentication solution for the RTO Tool application. Built on Laravel 12 with PHP 8.2, it implements industry best practices including bcrypt password hashing, CSRF protection, rate limiting, and role-based access control. The UI follows a clean, minimal aesthetic inspired by shadcn/ui components using Tailwind CSS.

The system supports seven user roles with hierarchical permissions: Super Admin, Partner, Admin, Document Processor, Billing Manager, Accessories Manager, and Customer. Each role has specific access rights enforced through middleware and database-driven permissions.

## Architecture

```mermaid
graph TB
    subgraph "Presentation Layer"
        LP[Login Page]
        RP[Registration Page]
        PP[Profile Page]
        PWR[Password Reset Page]
    end
    
    subgraph "Controller Layer"
        AC[AuthController]
        RC[RegisterController]
        PRC[PasswordResetController]
        PC[ProfileController]
    end
    
    subgraph "Middleware Layer"
        AM[Authenticate Middleware]
        RM[Role Middleware]
        PM[Permission Middleware]
        TM[Throttle Middleware]
    end
    
    subgraph "Service Layer"
        AS[AuthService]
        US[UserService]
        RS[RoleService]
        TS[TokenService]
        NS[NotificationService]
    end
    
    subgraph "Repository Layer"
        UR[UserRepository]
        RR[RoleRepository]
        PR[PermissionRepository]
        ALR[AuditLogRepository]
    end
    
    subgraph "Data Layer"
        DB[(MySQL Database)]
    end
    
    LP --> AC
    RP --> RC
    PP --> PC
    PWR --> PRC
    
    AC --> AM
    AC --> TM
    AC --> AS
    
    RC --> AS
    RC --> US
    
    PRC --> TS
    PRC --> NS
    
    PC --> AM
    PC --> US
    
    AS --> UR
    AS --> RS
    AS --> ALR
    
    US --> UR
    RS --> RR
    RS --> PR
    
    UR --> DB
    RR --> DB
    PR --> DB
    ALR --> DB
```

## Components and Interfaces

### Controllers

#### AuthController
```php
interface AuthControllerInterface
{
    public function showLoginForm(): View;
    public function login(LoginRequest $request): RedirectResponse;
    public function logout(Request $request): RedirectResponse;
}
```

#### RegisterController
```php
interface RegisterControllerInterface
{
    public function showRegistrationForm(): View;
    public function register(RegisterRequest $request): RedirectResponse;
    public function verify(string $token): RedirectResponse;
    public function resendVerification(Request $request): JsonResponse;
}
```

#### PasswordResetController
```php
interface PasswordResetControllerInterface
{
    public function showForgotForm(): View;
    public function sendResetLink(ForgotPasswordRequest $request): RedirectResponse;
    public function showResetForm(string $token): View;
    public function reset(ResetPasswordRequest $request): RedirectResponse;
}
```

#### ProfileController
```php
interface ProfileControllerInterface
{
    public function show(): View;
    public function update(UpdateProfileRequest $request): RedirectResponse;
    public function changePassword(ChangePasswordRequest $request): RedirectResponse;
}
```

### Services

#### AuthService
```php
interface AuthServiceInterface
{
    public function attempt(array $credentials, bool $remember = false): bool;
    public function validateCredentials(User $user, string $password): bool;
    public function createSession(User $user, bool $remember): void;
    public function destroySession(): void;
    public function checkAccountStatus(User $user): array;
    public function recordLoginAttempt(string $email, bool $success, string $ip): void;
    public function isAccountLocked(string $email): bool;
}
```

#### UserService
```php
interface UserServiceInterface
{
    public function create(array $data): User;
    public function update(User $user, array $data): User;
    public function findByEmail(string $email): ?User;
    public function verifyEmail(User $user): void;
    public function updatePassword(User $user, string $password): void;
    public function assignRole(User $user, Role $role): void;
}
```

#### RoleService
```php
interface RoleServiceInterface
{
    public function getAllowedRolesForCreator(User $creator): Collection;
    public function getPermissionsForRole(Role $role): Collection;
    public function userHasPermission(User $user, string $permission): bool;
    public function userHasRole(User $user, string $role): bool;
}
```

#### TokenService
```php
interface TokenServiceInterface
{
    public function generateVerificationToken(User $user): string;
    public function generatePasswordResetToken(User $user): string;
    public function validateToken(string $token, string $type): ?User;
    public function invalidateToken(string $token): void;
}
```

### Middleware

#### RoleMiddleware
```php
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response;
}
```

#### PermissionMiddleware
```php
class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): Response;
}
```

## Data Models

### Users Table Enhancement
```php
Schema::table('users', function (Blueprint $table) {
    $table->enum('role', [
        'super_admin', 'partner', 'admin', 
        'document_processor', 'billing_manager', 
        'accessories_manager', 'customer'
    ])->default('customer');
    $table->enum('status', ['active', 'inactive', 'suspended', 'pending'])->default('pending');
    $table->foreignId('partner_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('phone', 20)->nullable();
    $table->text('address')->nullable();
    $table->timestamp('email_verified_at')->nullable();
    $table->timestamp('last_login_at')->nullable();
    $table->string('last_login_ip', 45)->nullable();
});
```

### Roles Table
```php
Schema::create('roles', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('display_name');
    $table->text('description')->nullable();
    $table->timestamps();
});
```

### Permissions Table
```php
Schema::create('permissions', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('display_name');
    $table->string('group')->nullable();
    $table->timestamps();
});
```

### Role_Permissions Pivot Table
```php
Schema::create('role_permissions', function (Blueprint $table) {
    $table->foreignId('role_id')->constrained()->cascadeOnDelete();
    $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
    $table->primary(['role_id', 'permission_id']);
});
```

### Password_Reset_Tokens Table
```php
Schema::create('password_reset_tokens', function (Blueprint $table) {
    $table->string('email')->primary();
    $table->string('token');
    $table->timestamp('created_at')->nullable();
});
```

### Email_Verification_Tokens Table
```php
Schema::create('email_verification_tokens', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('token', 64)->unique();
    $table->timestamp('expires_at');
    $table->timestamp('created_at')->nullable();
});
```

### Login_Attempts Table
```php
Schema::create('login_attempts', function (Blueprint $table) {
    $table->id();
    $table->string('email');
    $table->string('ip_address', 45);
    $table->boolean('successful')->default(false);
    $table->timestamp('attempted_at');
    $table->index(['email', 'attempted_at']);
});
```

### Audit_Logs Table
```php
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->string('action');
    $table->string('ip_address', 45);
    $table->text('details')->nullable();
    $table->timestamp('created_at');
    $table->index(['user_id', 'action', 'created_at']);
});
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Valid Registration Creates User with Correct Attributes
*For any* valid registration data (name, email, phone, password meeting requirements), creating a user SHALL result in a user record with role "customer" and status "pending".
**Validates: Requirements 1.1**

### Property 2: Duplicate Email Registration Rejection
*For any* email that already exists in the system, attempting to register with that email SHALL be rejected with an appropriate error.
**Validates: Requirements 1.2**

### Property 3: Password Validation Rules
*For any* password that is shorter than 8 characters OR lacks uppercase letters OR lacks lowercase letters OR lacks numbers, the password validation SHALL reject it.
**Validates: Requirements 1.3**

### Property 4: Verification Token Generation
*For any* newly created user, a verification token SHALL be generated that is unique and has an expiry time of 24 hours from creation.
**Validates: Requirements 1.4**

### Property 5: Valid Verification Token Activates Account
*For any* valid, non-expired verification token, using it SHALL change the associated user's email_verified_at to a non-null timestamp.
**Validates: Requirements 1.5**

### Property 6: Valid Login Creates Session with Role-Based Redirect
*For any* user with valid credentials, verified email, and active status, logging in SHALL create a session and the redirect path SHALL correspond to their role.
**Validates: Requirements 2.1**

### Property 7: Security Response Consistency
*For any* login attempt with invalid credentials (wrong email OR wrong password), the error response SHALL be identical to prevent information disclosure.
**Validates: Requirements 2.2, 3.2**

### Property 8: Remember Me Session Duration
*For any* successful login with remember_me=true, the session expiry SHALL be set to 30 days; with remember_me=false, the session SHALL use default duration.
**Validates: Requirements 2.3**

### Property 9: Login Precondition Validation
*For any* user with unverified email OR status in ['suspended', 'inactive'], login attempts SHALL be rejected with an appropriate status-specific message.
**Validates: Requirements 2.4, 2.5**

### Property 10: Rate Limiting Lockout
*For any* email with 5 or more failed login attempts within 15 minutes, subsequent login attempts SHALL be blocked for 15 minutes.
**Validates: Requirements 2.6**

### Property 11: Password Reset Token Validity
*For any* password reset token, it SHALL be valid for exactly 60 minutes from creation and SHALL become invalid after use.
**Validates: Requirements 3.1, 3.4**

### Property 12: Password Reset Session Invalidation
*For any* successful password reset, all existing sessions for that user SHALL be invalidated.
**Validates: Requirements 3.3**

### Property 13: Hierarchical Role Assignment
*For any* user creating another user, the assignable roles SHALL be restricted based on creator's role: super_admin can assign all roles, partner can assign [admin, document_processor, billing_manager, accessories_manager], admin can assign [document_processor, billing_manager, accessories_manager].
**Validates: Requirements 4.1, 4.2, 4.3**

### Property 14: Role Permission Inheritance
*For any* role assignment, the user SHALL automatically receive all permissions associated with that role.
**Validates: Requirements 4.4**

### Property 15: Immediate Permission Update on Role Change
*For any* role change, the user's effective permissions SHALL immediately reflect the new role's permissions.
**Validates: Requirements 4.5**

### Property 16: Authentication Redirect Behavior
*For any* unauthenticated request to a protected route OR expired session, the system SHALL redirect to login with the intended URL preserved.
**Validates: Requirements 5.1, 5.3**

### Property 17: Authorization Enforcement
*For any* authenticated user accessing a route outside their role permissions, the system SHALL return a 403 status.
**Validates: Requirements 5.2**

### Property 18: Form Validation Error Display
*For any* form submission with invalid data, each invalid field SHALL have an associated error message displayed.
**Validates: Requirements 6.3**

### Property 19: Profile Update Persistence
*For any* valid profile update (name, phone, address), the changes SHALL be persisted to the database.
**Validates: Requirements 7.2**

### Property 20: Password Change Requires Current Password
*For any* password change request, it SHALL only succeed if the provided current password matches the stored password.
**Validates: Requirements 7.3**

### Property 21: Logout Session Destruction
*For any* logout action, the user's session SHALL be invalidated and subsequent requests SHALL require re-authentication.
**Validates: Requirements 7.4**

### Property 22: Bcrypt Password Hashing
*For any* stored password, it SHALL be hashed using bcrypt with a cost factor of at least 10.
**Validates: Requirements 8.1**

### Property 23: Token Cryptographic Security
*For any* generated verification or password reset token, it SHALL have sufficient entropy (at least 256 bits) and be unique.
**Validates: Requirements 8.3**

### Property 24: Session Regeneration on Login
*For any* successful authentication, the session ID SHALL be different from the pre-authentication session ID.
**Validates: Requirements 8.4**

### Property 25: Audit Log Completeness
*For any* authentication event (login attempt, password change, role modification), an audit log entry SHALL be created with timestamp, user_id, action, and IP address.
**Validates: Requirements 8.5**

## Error Handling

### Authentication Errors
| Error Code | Condition | User Message |
|------------|-----------|--------------|
| AUTH_001 | Invalid credentials | "Invalid email or password" |
| AUTH_002 | Account not verified | "Please verify your email address" |
| AUTH_003 | Account suspended | "Your account has been suspended" |
| AUTH_004 | Account inactive | "Your account is inactive" |
| AUTH_005 | Account locked | "Too many failed attempts. Try again in 15 minutes" |
| AUTH_006 | Session expired | "Your session has expired. Please log in again" |

### Registration Errors
| Error Code | Condition | User Message |
|------------|-----------|--------------|
| REG_001 | Email exists | "This email is already registered" |
| REG_002 | Invalid password | "Password must be at least 8 characters with uppercase, lowercase, and numbers" |
| REG_003 | Invalid phone | "Please enter a valid phone number" |

### Token Errors
| Error Code | Condition | User Message |
|------------|-----------|--------------|
| TOK_001 | Token expired | "This link has expired. Please request a new one" |
| TOK_002 | Token invalid | "Invalid verification link" |
| TOK_003 | Token used | "This link has already been used" |

### Authorization Errors
| Error Code | Condition | Response |
|------------|-----------|----------|
| AUTHZ_001 | Insufficient permissions | 403 Forbidden page |
| AUTHZ_002 | Invalid role for action | 403 with specific message |

## Testing Strategy

### Unit Testing
Unit tests will verify individual components in isolation:
- Password validation rules
- Token generation and validation
- Role permission checks
- User service methods
- Audit logging

### Property-Based Testing
Using **Pest PHP with Faker** for property-based testing. Each property test will run a minimum of 100 iterations with randomly generated inputs.

Property tests will be tagged with format: `**Feature: authentication-system, Property {number}: {property_text}**`

Key property tests:
1. Registration with valid data always creates user with correct attributes
2. Invalid passwords are always rejected regardless of other valid fields
3. Role assignment restrictions are enforced based on creator's role
4. Session behavior matches remember_me flag
5. Rate limiting triggers after exactly 5 failed attempts

### Integration Testing
- Full registration flow including email verification
- Login flow with various account states
- Password reset complete flow
- Role-based route access
- Middleware chain execution

### Test Data Generation
```php
// Example generator for valid registration data
$validRegistration = [
    'name' => fake()->name(),
    'email' => fake()->unique()->safeEmail(),
    'phone' => fake()->numerify('##########'),
    'password' => fake()->regexify('[A-Z][a-z]{4}[0-9]{3}'),
    'password_confirmation' => // same as password
];

// Example generator for invalid passwords
$invalidPasswords = [
    fake()->regexify('[a-z]{7}'),           // too short, no upper, no number
    fake()->regexify('[a-z]{10}'),          // no upper, no number
    fake()->regexify('[A-Z]{10}'),          // no lower, no number
    fake()->regexify('[A-Za-z]{10}'),       // no number
    fake()->regexify('[0-9]{10}'),          // no letters
];
```

## UI Components (Shadcn-Inspired)

### Design Tokens
```css
:root {
    --background: 0 0% 100%;
    --foreground: 222.2 84% 4.9%;
    --card: 0 0% 100%;
    --card-foreground: 222.2 84% 4.9%;
    --primary: 222.2 47.4% 11.2%;
    --primary-foreground: 210 40% 98%;
    --secondary: 210 40% 96.1%;
    --secondary-foreground: 222.2 47.4% 11.2%;
    --muted: 210 40% 96.1%;
    --muted-foreground: 215.4 16.3% 46.9%;
    --accent: 210 40% 96.1%;
    --accent-foreground: 222.2 47.4% 11.2%;
    --destructive: 0 84.2% 60.2%;
    --destructive-foreground: 210 40% 98%;
    --border: 214.3 31.8% 91.4%;
    --input: 214.3 31.8% 91.4%;
    --ring: 222.2 84% 4.9%;
    --radius: 0.5rem;
}
```

### Component Structure
- **Card**: Centered container with subtle shadow and rounded corners
- **Input**: Full-width with border, focus ring, and error state styling
- **Button**: Primary action with hover/active states and loading spinner
- **Alert**: Success/error messages with appropriate colors
- **Label**: Associated with inputs, required indicator for mandatory fields
