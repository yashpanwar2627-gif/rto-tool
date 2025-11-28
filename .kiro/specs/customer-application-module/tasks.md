# Implementation Plan

- [x] 1. Create database migrations and models




  - [ ] 1.1 Create applications table migration
    - Add columns: customer_id, reference_number, status, submitted_at, completed_at
    - Add foreign key to users table


    - Add index on customer_id and status
    - _Requirements: 4.1, 5.3, 6.1_


  - [ ] 1.2 Create vehicle_details table migration
    - Add all vehicle and ownership fields from design

    - Add foreign key to applications table

    - _Requirements: 2.1, 2.2, 2.3, 2.5_


  - [ ] 1.3 Create application_documents table migration
    - Add columns for file storage, status, versioning

    - Add foreign keys for application, verified_by, parent_document

    - _Requirements: 3.1, 3.5, 7.5_

  - [-] 1.4 Create application_status_history table migration

    - Add columns for status transitions and notes

    - Add foreign keys for application and changed_by

    - _Requirements: 6.3_




  - [ ] 1.5 Create Application model with relationships
    - Define fillable, casts, status constants
    - Add relationships: customer, vehicleDetail, documents, statusHistory
    - _Requirements: 4.1, 5.3_
  - [ ] 1.6 Create VehicleDetail model with relationships
    - Define all fillable fields and casts
    - Add relationship to application
    - _Requirements: 2.1_
  - [ ] 1.7 Create ApplicationDocument model with relationships
    - Define fillable, casts, status constants
    - Add relationships: application, verifiedBy, previousVersions, parentDocument
    - _Requirements: 3.5, 7.5_
  - [ ] 1.8 Create ApplicationStatusHistory model
    - Define fillable fields

    - Add relationships to application and changedBy

    - _Requirements: 6.3_

- [ ] 2. Implement validation service and rules
  - [x] 2.1 Create ValidationService with validation methods




    - Implement validateVehicleRC with regex pattern
    - Implement validateMobileNumber for 10 digits
    - Implement validateChassisNumber for 17 alphanumeric
    - Implement validateEngineNumber for 6-20 alphanumeric
    - Implement isRCUnique check
    - _Requirements: 2.2, 2.3, 2.5_
  - [ ]* 2.2 Write property test for Vehicle RC validation
    - **Property 4: Vehicle RC Validation**
    - **Validates: Requirements 2.2**
  - [ ]* 2.3 Write property test for Mobile Number validation
    - **Property 5: Mobile Number Validation**
    - **Validates: Requirements 2.3**
  - [ ]* 2.4 Write property test for Chassis and Engine Number validation
    - **Property 6: Chassis and Engine Number Validation**


    - **Validates: Requirements 2.5**
  - [ ] 2.5 Create ApplicationRequest form request
    - Define validation rules for all form fields
    - Add custom error messages
    - _Requirements: 2.2, 2.3, 2.5, 2.6_
  - [ ]* 2.6 Write property test for Required Field validation
    - **Property 7: Required Field Validation Prevents Submission**
    - **Validates: Requirements 2.6**

- [ ] 3. Implement document upload service
  - [ ] 3.1 Create DocumentService with upload methods
    - Implement uploadDocument with file storage
    - Implement validateFile for type and size checks
    - Implement deleteDocument with status check




    - Implement getDocumentsByCategory grouping
    - Implement reuploadDocument with versioning
    - _Requirements: 3.1, 3.2, 3.5, 3.6, 7.1, 7.4, 7.5_
  - [ ]* 3.2 Write property test for File Upload validation
    - **Property 8: File Upload Validation**
    - **Validates: Requirements 3.1**
  - [x]* 3.3 Write property test for Vehicle Photos validation

    - **Property 9: Vehicle Photos Require Four Labeled Images**
    - **Validates: Requirements 3.2**
  - [ ]* 3.4 Write property test for Upload Status assignment
    - **Property 10: Upload Assigns Pending Status and Timestamp**
    - **Validates: Requirements 3.5**
  - [x] 3.5 Create DocumentUploadRequest form request

    - Define validation rules for file, category, label
    - _Requirements: 3.1, 3.2_
  - [ ]* 3.6 Write property test for Rejected Document handling
    - **Property 11: Rejected Document Shows Reason and Allows Re-upload**
    - **Validates: Requirements 3.6**
  - [x]* 3.7 Write property test for Verified Document protection

    - **Property 20: Verified Document Prevents Deletion**
    - **Validates: Requirements 7.4**
  - [ ]* 3.8 Write property test for Document Version History
    - **Property 21: Document Version History**
    - **Validates: Requirements 7.5**

- [x] 4. Checkpoint - Ensure all tests pass

  - Ensure all tests pass, ask the user if questions arise.



- [ ] 5. Implement application service and workflow
  - [ ] 5.1 Create ApplicationService with core methods
    - Implement createApplication with reference number generation
    - Implement updateApplication for draft updates
    - Implement saveDraft with data persistence



    - Implement getCustomerApplications query

    - _Requirements: 4.1, 4.2, 4.4_
  - [ ]* 5.2 Write property test for Draft Save/Load round-trip
    - **Property 12: Draft Save and Load Round-Trip**
    - **Validates: Requirements 4.1, 4.2**
  - [ ] 5.3 Implement calculateCompletionPercentage method
    - Calculate based on filled required fields

    - Return integer percentage
    - _Requirements: 4.5_
  - [ ]* 5.4 Write property test for Completion Percentage calculation
    - **Property 13: Completion Percentage Calculation**
    - **Validates: Requirements 4.5**
  - [ ] 5.5 Implement validateForSubmission method
    - Check all required fields and documents
    - Return array of missing items
    - _Requirements: 5.1, 5.2_
  - [x]* 5.6 Write property test for Submission Validation




    - **Property 14: Submission Validation Returns Missing Items**
    - **Validates: Requirements 5.1, 5.2**
  - [ ] 5.7 Implement submitApplication method
    - Change status to submitted

    - Set submitted_at timestamp

    - Create status history record
    - _Requirements: 5.3_
  - [x]* 5.8 Write property test for Submission Status Change


    - **Property 15: Submission Changes Status and Records Timestamp**
    - **Validates: Requirements 5.3**
  - [x] 5.9 Implement changeStatus method with history tracking

    - Update application status

    - Create ApplicationStatusHistory record
    - _Requirements: 6.1, 6.3_
  - [ ] 5.10 Implement getApplicationSummary for dashboard
    - Return counts: total, pending, completed



    - _Requirements: 1.1_

  - [ ]* 5.11 Write property test for Dashboard Summary Counts
    - **Property 1: Dashboard Summary Counts Match Application Statuses**
    - **Validates: Requirements 1.1**



- [ ] 6. Implement notification service
  - [x] 6.1 Create NotificationService for application events



    - Implement sendSubmissionConfirmation email

    - Implement sendStatusChangeNotification
    - Include application reference number in emails
    - _Requirements: 5.4, 6.2_
  - [ ]* 6.2 Write property test for Submission Email
    - **Property 16: Submission Triggers Email with Reference**
    - **Validates: Requirements 5.4**

  - [ ] 6.3 Implement notification badge count method
    - Count documents requiring attention (rejected status)
    - _Requirements: 1.3_
  - [ ]* 6.4 Write property test for Notification Badge Count
    - **Property 2: Notification Badge Matches Pending Documents**
    - **Validates: Requirements 1.3**


  - [ ]* 6.5 Write property test for Status Change Notification
    - **Property 3: Status Change Creates Notification**
    - **Validates: Requirements 1.5**


- [ ] 7. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.



- [ ] 8. Implement controllers
  - [ ] 8.1 Create ApplicationController with CRUD actions
    - Implement index, create, store, show, edit, update methods
    - Implement saveDraft for AJAX draft saving
    - Implement submit for application submission
    - Implement destroy for draft deletion
    - _Requirements: 2.1, 4.1, 5.1, 5.3_

  - [ ] 8.2 Create DocumentController
    - Implement store for file uploads
    - Implement show for preview/download
    - Implement destroy for document deletion
    - Implement history for version history
    - _Requirements: 3.1, 3.3, 7.2, 7.3, 7.5_

  - [ ] 8.3 Create CustomerDashboardController
    - Implement index with summary and recent applications
    - Implement notifications endpoint
    - Implement markNotificationRead

    - _Requirements: 1.1, 1.2, 1.3, 1.5_
  - [ ] 8.4 Register routes for customer application module
    - Add resource routes for applications
    - Add routes for documents

    - Add dashboard routes

    - Apply customer role middleware
    - _Requirements: 5.1_



- [ ] 9. Implement Blade views for customer dashboard
  - [ ] 9.1 Create customer dashboard view
    - Display summary cards (total, pending, completed)

    - Display recent applications list
    - Display notification badge
    - Add "New Application" button for empty state


    - _Requirements: 1.1, 1.2, 1.3, 1.4_

  - [ ] 9.2 Create applications list view
    - Display all customer applications with status
    - Show vehicle number, status badge, submission date
    - Add action links for view/edit
    - _Requirements: 1.2, 4.5_

- [ ] 10. Implement vehicle registration form views
  - [ ] 10.1 Create application form layout with sections
    - Create Basic Information section
    - Create Ownership Details section
    - Create Vehicle Details section
    - Add section completion indicators
    - _Requirements: 2.1, 8.1, 8.5_
  - [ ]* 10.2 Write property test for Section Completion Checkmark
    - **Property 23: Section Completion Checkmark**
    - **Validates: Requirements 8.5**
  - [ ] 10.3 Implement form field components with validation
    - Add inline validation error display
    - Add loading states for form submission
    - _Requirements: 8.2, 8.4_
  - [ ]* 10.4 Write property test for Inline Validation Errors
    - **Property 22: Inline Validation Error Messages**
    - **Validates: Requirements 8.2**
  - [ ] 10.5 Create document upload section in form
    - Add file upload dropzone for each document type
    - Display preview thumbnails for uploaded files
    - Show upload status indicators
    - _Requirements: 3.1, 3.3, 7.1_
  - [ ] 10.6 Implement vehicle photos upload with 4-image requirement
    - Create upload slots for front, back, left, right views
    - Validate all 4 images present before submission
    - _Requirements: 3.2_

- [ ] 11. Implement application detail and status views
  - [ ] 11.1 Create application detail view
    - Display all application data in read-only format
    - Show document list with status indicators
    - Display progress indicator for current status
    - _Requirements: 6.1, 7.1_
  - [ ]* 11.2 Write property test for Progress Indicator
    - **Property 17: Progress Indicator Reflects Current Status**
    - **Validates: Requirements 6.1**
  - [ ] 11.3 Create status timeline component
    - Display all status changes with timestamps
    - Show notes from processors
    - _Requirements: 6.3_
  - [ ]* 11.4 Write property test for Status Timeline
    - **Property 18: Status Timeline Contains All Changes in Order**
    - **Validates: Requirements 6.3**
  - [ ] 11.5 Create document preview modal
    - Display image preview for photos
    - Display PDF viewer for documents
    - Add download button
    - _Requirements: 7.2_
  - [ ] 11.6 Implement document re-upload for rejected documents
    - Show rejection reason
    - Enable re-upload button
    - Track version history
    - _Requirements: 3.6, 7.5_

- [ ] 12. Implement draft functionality
  - [ ] 12.1 Add auto-save draft JavaScript
    - Implement periodic auto-save (every 30 seconds)
    - Save on field blur for important fields
    - Display save status indicator
    - _Requirements: 4.1, 4.4_
  - [ ] 12.2 Implement unsaved changes warning
    - Detect form changes from saved state
    - Show confirmation dialog on navigation
    - _Requirements: 4.3_
  - [ ] 12.3 Create drafts list in dashboard
    - Display draft applications with completion percentage
    - Add continue editing action
    - _Requirements: 4.5_

- [ ] 13. Implement documents grouped view
  - [ ] 13.1 Create documents section with category grouping
    - Group documents by category
    - Display status indicator for each document
    - _Requirements: 7.1_
  - [ ]* 13.2 Write property test for Documents Grouped by Category
    - **Property 19: Documents Grouped by Category with Status**
    - **Validates: Requirements 7.1**

- [ ] 14. Final Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.
