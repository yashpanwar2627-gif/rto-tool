# Implementation Plan

- [x] 1. Set up database schema and migrations


  - [x] 1.1 Create migration to enhance users table


    - Add role enum field (super_admin, partner, admin, document_processor, billing_manager, accessories_manager, customer)
    - Add status enum field (active, inactive, suspended, pending)
    - Add partner_id foreign key, phone, address, last_login_at, last_login_ip fields
    - _Requirements: 1.1, 2.5, 4.1_

  - [x] 1.2 Create roles and permissions tables migration

    - Create roles table with name, display_name, description
    - Create permissions table with name, display_name, group
    - Create role_permissions pivot table
    - _Requirements: 4.4, 5.2_


  - [ ] 1.3 Create authentication support tables migration
    - Create email_verification_tokens table with user_id, token, expires_at
    - Create login_attempts table with email, ip_address, successful, attempted_at


    - Create audit_logs table with user_id, action, ip_address, details, created_at
    - _Requirements: 1.4, 2.6, 8.5_




  - [ ] 1.4 Create database seeder for roles and permissions
    - Seed all 7 roles with appropriate permissions
    - Define permission groups: users, applications, billing, accessories, reports, settings
    - _Requirements: 4.4_



- [ ] 2. Implement core models and relationships
  - [x] 2.1 Update User model with new attributes and relationships


    - Add fillable fields, casts for enums, relationship to partner


    - Add role and permission helper methods


    - _Requirements: 1.1, 4.4, 4.5_


  - [-]* 2.2 Write property test for user role assignment



    - **Property 14: Role Permission Inheritance**
    - **Validates: Requirements 4.4**
  - [ ] 2.3 Create Role model with permissions relationship
    - Define belongsToMany relationship with permissions
    - Add helper methods for permission checking
    - _Requirements: 4.4_
  - [ ] 2.4 Create Permission model
    - Define belongsToMany relationship with roles
    - _Requirements: 4.4_
  - [ ] 2.5 Create EmailVerificationToken model
    - Add relationship to user, scope for valid tokens
    - _Requirements: 1.4, 1.5_

  - [ ] 2.6 Create LoginAttempt model
    - Add scopes for recent attempts by email
    - _Requirements: 2.6_
  - [ ] 2.7 Create AuditLog model
    - Add relationship to user, helper method for logging
    - _Requirements: 8.5_

- [ ] 3. Implement authentication services
  - [ ] 3.1 Create AuthService with login logic
    - Implement attempt(), validateCredentials(), checkAccountStatus()
    - Implement session creation with remember me support
    - Implement account lockout checking
    - _Requirements: 2.1, 2.3, 2.5, 2.6_
  - [ ]* 3.2 Write property test for login preconditions
    - **Property 9: Login Precondition Validation**
    - **Validates: Requirements 2.4, 2.5**
  - [ ]* 3.3 Write property test for rate limiting
    - **Property 10: Rate Limiting Lockout**
    - **Validates: Requirements 2.6**
  - [ ]* 3.4 Write property test for remember me session
    - **Property 8: Remember Me Session Duration**
    - **Validates: Requirements 2.3**
  - [x] 3.5 Create UserService with registration and profile logic

    - Implement create(), update(), findByEmail(), verifyEmail()
    - Implement updatePassword() with bcrypt hashing
    - _Requirements: 1.1, 7.2, 8.1_
  - [ ]* 3.6 Write property test for user creation
    - **Property 1: Valid Registration Creates User with Correct Attributes**
    - **Validates: Requirements 1.1**
  - [ ]* 3.7 Write property test for password hashing
    - **Property 22: Bcrypt Password Hashing**
    - **Validates: Requirements 8.1**

  - [x] 3.8 Create TokenService for verification and reset tokens

    - Implement generateVerificationToken() with 24-hour expiry
    - Implement generatePasswordResetToken() with 60-minute expiry
    - Implement validateToken() and invalidateToken()
    - Use cryptographically secure random generation
    - _Requirements: 1.4, 3.1, 3.4, 8.3_
  - [ ]* 3.9 Write property test for token generation
    - **Property 23: Token Cryptographic Security**
    - **Validates: Requirements 8.3**
  - [ ]* 3.10 Write property test for verification token validity
    - **Property 4: Verification Token Generation**
    - **Validates: Requirements 1.4**
  - [ ]* 3.11 Write property test for password reset token validity
    - **Property 11: Password Reset Token Validity**
    - **Validates: Requirements 3.1, 3.4**

  - [x] 3.12 Create RoleService for role and permission management

    - Implement getAllowedRolesForCreator() with hierarchical restrictions
    - Implement getPermissionsForRole(), userHasPermission(), userHasRole()
    - _Requirements: 4.1, 4.2, 4.3, 4.5_
  - [ ]* 3.13 Write property test for hierarchical role assignment
    - **Property 13: Hierarchical Role Assignment**
    - **Validates: Requirements 4.1, 4.2, 4.3**

- [ ] 4. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [-] 5. Implement form requests and validation


  - [x] 5.1 Create LoginRequest with validation rules

    - Validate email format, password required
    - _Requirements: 2.1, 2.2_

  - [x] 5.2 Create RegisterRequest with validation rules

    - Validate name, email uniqueness, phone format
    - Validate password: min 8 chars, mixed case, numbers
    - _Requirements: 1.1, 1.2, 1.3_
  - [ ]* 5.3 Write property test for password validation
    - **Property 3: Password Validation Rules**
    - **Validates: Requirements 1.3**
  - [ ]* 5.4 Write property test for duplicate email rejection
    - **Property 2: Duplicate Email Registration Rejection**
    - **Validates: Requirements 1.2**

  - [x] 5.5 Create ForgotPasswordRequest and ResetPasswordRequest

    - Validate email format for forgot, token and new password for reset
    - _Requirements: 3.1, 3.3_


  - [ ] 5.6 Create UpdateProfileRequest and ChangePasswordRequest
    - Validate profile fields, require current password for password change
    - _Requirements: 7.2, 7.3_
  - [ ]* 5.7 Write property test for password change security
    - **Property 20: Password Change Requires Current Password**



    - **Validates: Requirements 7.3**


- [-] 6. Implement authentication middleware

  - [ ] 6.1 Create RoleMiddleware for role-based access
    - Check user role against allowed roles
    - Return 403 for unauthorized access
    - _Requirements: 5.2_

  - [-] 6.2 Create PermissionMiddleware for permission-based access

    - Check user permissions via RoleService
    - Return 403 for unauthorized access
    - _Requirements: 5.2_
  - [ ]* 6.3 Write property test for authorization enforcement
    - **Property 17: Authorization Enforcement**
    - **Validates: Requirements 5.2**
  - [ ] 6.4 Configure authentication middleware with redirect
    - Preserve intended URL on redirect to login



    - Handle session expiry gracefully
    - _Requirements: 5.1, 5.3_
  - [ ]* 6.5 Write property test for authentication redirect
    - **Property 16: Authentication Redirect Behavior**
    - **Validates: Requirements 5.1, 5.3**

- [ ] 7. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 8. Implement controllers
  - [ ] 8.1 Create AuthController with login/logout actions
    - Implement showLoginForm(), login(), logout()

    - Record login attempts, regenerate session on success

    - Log authentication events to audit log
    - _Requirements: 2.1, 2.2, 7.4, 8.4, 8.5_
  - [ ]* 8.2 Write property test for session regeneration
    - **Property 24: Session Regeneration on Login**

    - **Validates: Requirements 8.4**

  - [ ]* 8.3 Write property test for logout session destruction
    - **Property 21: Logout Session Destruction**
    - **Validates: Requirements 7.4**
  - [x]* 8.4 Write property test for security response consistency

    - **Property 7: Security Response Consistency**

    - **Validates: Requirements 2.2, 3.2**
  - [ ] 8.5 Create RegisterController with registration flow
    - Implement showRegistrationForm(), register(), verify(), resendVerification()
    - Send verification email on registration
    - _Requirements: 1.1, 1.4, 1.5_



  - [ ]* 8.6 Write property test for verification token activation
    - **Property 5: Valid Verification Token Activates Account**
    - **Validates: Requirements 1.5**
  - [ ] 8.7 Create PasswordResetController
    - Implement showForgotForm(), sendResetLink(), showResetForm(), reset()
    - Invalidate sessions on password reset
    - _Requirements: 3.1, 3.2, 3.3, 3.4_
  - [ ]* 8.8 Write property test for password reset session invalidation
    - **Property 12: Password Reset Session Invalidation**
    - **Validates: Requirements 3.3**
  - [ ] 8.9 Create ProfileController
    - Implement show(), update(), changePassword()
    - _Requirements: 7.1, 7.2, 7.3_
  - [-]* 8.10 Write property test for profile update persistence



    - **Property 19: Profile Update Persistence**
    - **Validates: Requirements 7.2**


- [ ] 9. Implement role-based dashboard routing
  - [ ] 9.1 Create DashboardController with role-based redirect
    - Redirect users to appropriate dashboard based on role

    - Super Admin → /admin/dashboard
    - Partner → /partner/dashboard
    - Admin → /project/dashboard

    - Document Processor → /processor/dashboard
    - Billing Manager → /billing/dashboard
    - Accessories Manager → /accessories/dashboard
    - Customer → /customer/dashboard
    - _Requirements: 2.1_
  - [x]* 9.2 Write property test for role-based redirect

    - **Property 6: Valid Login Creates Session with Role-Based Redirect**
    - **Validates: Requirements 2.1**


- [ ] 10. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.


- [ ] 11. Create UI components and views
  - [ ] 11.1 Set up Tailwind CSS with shadcn-inspired design tokens
    - Configure color palette, border radius, shadows
    - Create base component classes
    - _Requirements: 6.5_
  - [ ] 11.2 Create reusable Blade components
    - Create card, input, button, label, alert components
    - Implement loading state for buttons
    - Implement error state for inputs
    - _Requirements: 6.1, 6.3, 6.4_
  - [ ] 11.3 Create login view
    - Centered card with email, password, remember me, login button
    - Link to registration and forgot password
    - _Requirements: 6.1_



  - [ ] 11.4 Create registration view
    - Form with name, email, phone, password, confirm password
    - Inline validation feedback




    - _Requirements: 6.2_
  - [ ]* 11.5 Write property test for form validation error display
    - **Property 18: Form Validation Error Display**
    - **Validates: Requirements 6.3**

  - [ ] 11.6 Create password reset views
    - Forgot password form (email input)
    - Reset password form (new password, confirm)




    - _Requirements: 3.1, 3.3_
  - [ ] 11.7 Create profile view
    - Editable fields for name, phone, address
    - Separate section for password change
    - _Requirements: 7.1, 7.3_
  - [ ] 11.8 Create email verification pending view
    - Message prompting verification
    - Resend verification button
    - _Requirements: 2.4_

- [ ] 12. Configure routes and register middleware
  - [ ] 12.1 Define authentication routes
    - GET/POST /login, /register, /logout
    - GET/POST /password/forgot, /password/reset/{token}
    - GET /email/verify/{token}
    - POST /email/resend
    - _Requirements: 2.1, 1.1, 3.1, 1.5_
  - [ ] 12.2 Define protected routes with middleware
    - Apply auth middleware to protected routes
    - Apply role middleware to role-specific routes
    - Configure guest middleware for auth pages
    - _Requirements: 5.1, 5.2_
  - [ ] 12.3 Register middleware in kernel
    - Register RoleMiddleware as 'role'
    - Register PermissionMiddleware as 'permission'
    - _Requirements: 5.2_

- [ ] 13. Implement audit logging
  - [ ] 13.1 Create AuditService for logging events
    - Log login attempts (success/failure)
    - Log password changes
    - Log role modifications
    - Include timestamp, user_id, IP address
    - _Requirements: 8.5_
  - [ ]* 13.2 Write property test for audit log completeness
    - **Property 25: Audit Log Completeness**
    - **Validates: Requirements 8.5**

- [ ] 14. Implement immediate permission updates
  - [ ] 14.1 Create event listener for role changes
    - Clear cached permissions on role change
    - Update user's effective permissions immediately
    - _Requirements: 4.5_
  - [ ]* 14.2 Write property test for immediate permission update
    - **Property 15: Immediate Permission Update on Role Change**
    - **Validates: Requirements 4.5**

- [ ] 15. Final Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.
