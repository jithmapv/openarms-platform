<?php

namespace App\Enums;

enum Permission: string
{
    // User Management
    case MANAGE_USERS = 'manage_users';
    case VIEW_USERS = 'view_users';
    case CREATE_USERS = 'create_users';
    case EDIT_USERS = 'edit_users';
    case DELETE_USERS = 'delete_users';

    // Verification Management
    case MANAGE_VERIFICATIONS = 'manage_verifications';
    case APPROVE_PROFESSIONALS = 'approve_professionals';
    case REJECT_PROFESSIONALS = 'reject_professionals';

    // Booking Management
    case VIEW_ALL_BOOKINGS = 'view_all_bookings';
    case MANAGE_BOOKINGS = 'manage_bookings';

    // Payment Management
    case VIEW_PAYMENTS = 'view_payments';
    case MANAGE_REFUNDS = 'manage_refunds';

    // Review Management
    case MANAGE_REVIEWS = 'manage_reviews';
    case MODERATE_REVIEWS = 'moderate_reviews';

    // Report Management
    case VIEW_REPORTS = 'view_reports';
    case MANAGE_REPORTS = 'manage_reports';

    // Feedback Management
    case VIEW_FEEDBACK = 'view_feedback';
    case MANAGE_FEEDBACK = 'manage_feedback';

    // Settings Management
    case MANAGE_SETTINGS = 'manage_settings';

    // Analytics
    case VIEW_ANALYTICS = 'view_analytics';
    case EXPORT_DATA = 'export_data';

    public function label(): string
    {
        return match($this) {
            self::MANAGE_USERS => 'Manage Users',
            self::VIEW_USERS => 'View Users',
            self::CREATE_USERS => 'Create Users',
            self::EDIT_USERS => 'Edit Users',
            self::DELETE_USERS => 'Delete Users',
            self::MANAGE_VERIFICATIONS => 'Manage Verifications',
            self::APPROVE_PROFESSIONALS => 'Approve Professionals',
            self::REJECT_PROFESSIONALS => 'Reject Professionals',
            self::VIEW_ALL_BOOKINGS => 'View All Bookings',
            self::MANAGE_BOOKINGS => 'Manage Bookings',
            self::VIEW_PAYMENTS => 'View Payments',
            self::MANAGE_REFUNDS => 'Manage Refunds',
            self::MANAGE_REVIEWS => 'Manage Reviews',
            self::MODERATE_REVIEWS => 'Moderate Reviews',
            self::VIEW_REPORTS => 'View Reports',
            self::MANAGE_REPORTS => 'Manage Reports',
            self::VIEW_FEEDBACK => 'View Feedback',
            self::MANAGE_FEEDBACK => 'Manage Feedback',
            self::MANAGE_SETTINGS => 'Manage Settings',
            self::VIEW_ANALYTICS => 'View Analytics',
            self::EXPORT_DATA => 'Export Data',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::MANAGE_USERS => 'Full access to user management',
            self::VIEW_USERS => 'View user list and details',
            self::CREATE_USERS => 'Create new users and admins',
            self::EDIT_USERS => 'Edit user information and permissions',
            self::DELETE_USERS => 'Delete or deactivate users',
            self::MANAGE_VERIFICATIONS => 'Manage professional verification requests',
            self::APPROVE_PROFESSIONALS => 'Approve professional verification',
            self::REJECT_PROFESSIONALS => 'Reject professional verification',
            self::VIEW_ALL_BOOKINGS => 'View all platform bookings',
            self::MANAGE_BOOKINGS => 'Manage and modify bookings',
            self::VIEW_PAYMENTS => 'View payment transactions',
            self::MANAGE_REFUNDS => 'Process refunds',
            self::MANAGE_REVIEWS => 'Full review management',
            self::MODERATE_REVIEWS => 'Moderate and hide reviews',
            self::VIEW_REPORTS => 'View user reports',
            self::MANAGE_REPORTS => 'Resolve and dismiss reports',
            self::VIEW_FEEDBACK => 'View platform feedback',
            self::MANAGE_FEEDBACK => 'Manage and resolve feedback',
            self::MANAGE_SETTINGS => 'Manage platform settings',
            self::VIEW_ANALYTICS => 'View platform analytics',
            self::EXPORT_DATA => 'Export platform data',
        };
    }

    /**
     * Get all permissions grouped by category
     */
    public static function grouped(): array
    {
        return [
            'User Management' => [
                self::MANAGE_USERS,
                self::VIEW_USERS,
                self::CREATE_USERS,
                self::EDIT_USERS,
                self::DELETE_USERS,
            ],
            'Verification' => [
                self::MANAGE_VERIFICATIONS,
                self::APPROVE_PROFESSIONALS,
                self::REJECT_PROFESSIONALS,
            ],
            'Bookings' => [
                self::VIEW_ALL_BOOKINGS,
                self::MANAGE_BOOKINGS,
            ],
            'Payments' => [
                self::VIEW_PAYMENTS,
                self::MANAGE_REFUNDS,
            ],
            'Reviews' => [
                self::MANAGE_REVIEWS,
                self::MODERATE_REVIEWS,
            ],
            'Reports' => [
                self::VIEW_REPORTS,
                self::MANAGE_REPORTS,
            ],
            'Feedback' => [
                self::VIEW_FEEDBACK,
                self::MANAGE_FEEDBACK,
            ],
            'Settings' => [
                self::MANAGE_SETTINGS,
            ],
            'Analytics' => [
                self::VIEW_ANALYTICS,
                self::EXPORT_DATA,
            ],
        ];
    }
}
