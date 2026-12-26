<?php

return [
    'app_name' => 'Celik Ilmu FinTrack',
    'center_name' => 'Celik Ilmu MA & Mior Tuition Center',
    'center_address' => 'Taman Desa Jasmin, 71800 Bandar Baru Nilai, Negeri Sembilan',
    'live_myt' => 'Live MYT Time',
    'active_cycle' => 'Active Cycle',

    // Navigation
    'nav_dashboard' => 'Dashboard',
    'nav_programs' => 'Program Packages',
    'nav_students' => 'Student Directory',
    'nav_invoices' => 'Invoices & Payments',
    'nav_expenses' => 'Operating Expenses',
    'nav_reports' => 'Financial Reports',
    'nav_users' => 'User Management',
    'nav_audit_logs' => 'Audit Trail',
    'nav_profile' => 'Profile & QR Card',
    'nav_logout' => 'Sign Out',

    // Auth & Session
    'login_title' => 'Financial Portal Sign In',
    'register_title' => 'Parent / Guardian Account Registration',
    'invalid_credentials' => 'The provided email address or password is incorrect.',
    'account_disabled' => 'This account has been disabled. Please contact the tuition center administration.',
    'unauthorized_access' => 'You do not have permission to access that resource.',
    'welcome_back' => 'Welcome back, :name.',
    'register_success' => 'Guardian account registered successfully. Welcome to Celik Ilmu FinTrack.',
    'logout_success' => 'You have been signed out safely.',
    'password_updated' => 'Account password updated successfully.',

    // Users
    'user_created' => 'New user account created successfully.',
    'user_updated' => 'User details updated successfully.',
    'user_status_toggled' => 'Account status changed to :status.',
    'user_deleted' => 'User account deleted.',
    'cannot_disable_self' => 'You cannot disable your own active account.',
    'cannot_delete_self' => 'You cannot delete your currently logged-in account.',
    'user_has_financial_records' => 'This user has linked financial transactions. Please disable the account instead to preserve audit integrity.',

    // CRUD Modules & PDF
    'program_created' => 'New program package saved successfully.',
    'program_updated' => 'Program package updated successfully.',
    'program_deleted' => 'Program package removed.',
    'program_in_use' => 'This package is assigned to registered students and cannot be deleted.',

    'student_created' => 'New student record registered successfully.',
    'student_updated' => 'Student details updated successfully.',
    'student_archived' => 'Student record moved to archive (Soft Delete).',
    'student_restored' => 'Student record restored from archive.',

    'invoice_created' => 'Student fee invoice generated successfully.',
    'invoice_bulk_generated' => 'Generated :count new monthly invoices for cycle :month.',
    'invoice_bulk_none' => 'All active students already have invoices for cycle :month.',
    'invoice_duplicate_month' => 'This student already has an invoice for the selected billing month.',
    'invoice_already_paid' => 'This invoice has already been paid in full.',
    'invoice_updated' => 'Invoice details updated successfully.',
    'invoice_archived' => 'Invoice moved to archive (Soft Delete).',
    'invoice_restored' => 'Invoice restored from archive.',

    'payment_submitted' => 'Payment proof submitted and awaiting administrator verification.',
    'payment_pending_exists' => 'There is already a payment proof awaiting administrator verification for this invoice.',
    'payment_approved' => 'Payment approved. Official PDF receipt is now unlocked for download.',
    'payment_rejected' => 'Payment proof rejected. Guardian may upload a new receipt.',
    'receipt_locked_until_approved' => 'Official PDF receipt can only be downloaded after administrator approval.',

    'expense_created' => 'Operating expense recorded successfully.',
    'expense_updated' => 'Operating expense updated successfully.',
    'expense_archived' => 'Expense record moved to archive (Soft Delete).',
    'expense_restored' => 'Expense record restored from archive.',
    'category_created' => 'New budget category box added successfully.',
    'category_updated' => 'Budget category box updated successfully.',
    'category_deleted' => 'Budget category ":name" has been removed.',
    'category_in_use' => 'Category ":name" has :count active expense records. Please reassign or confirm deletion.',
    'category_reassign_invalid' => 'Please select a valid target category to reassign linked expenses.',
];
