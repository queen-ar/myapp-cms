<?php
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Redirect root to /myapp
$routes->get('/', function() {
    return redirect()->to('/myapp');
});

// Group all routes under 'myapp' prefix
$routes->group('myapp', function($routes) {
    $routes->get('/', 'Auth::login');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::processRegister');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::processLogin');
    $routes->get('logout', 'Auth::logout');

    // User dashboards
    $routes->get('dashboard', 'Dashboard::index'); // General user dashboard
    $routes->post('users/add', 'AdminController::add'); // User registration
    $routes->get('staff_dashboard', 'StaffController::dashboard'); // Staff dashboard
    $routes->get('admin_dashboard', 'AdminController::dashboard');
    $routes->get('client_dashboard', 'ClientController::dashboard');
    $routes->get('regionadmin_dashboard', 'RegionAdminController::dashboard');

    // User related routes
    $routes->post('users/edit_role', 'UsersController::edit_role'); // Edit user role
    $routes->post('users/delete/(:num)', 'UsersController::delete/$1'); // Delete user
    $routes->post('profile/update', 'Profile::update'); // Update profile
    $routes->post('profile/update_password', 'Auth::updatePassword'); // Update password
    $routes->get('users/view/(:num)', 'UsersController::view/$1'); // View user details
    $routes->post('users/toggle_status/(:num)', 'UsersController::toggle_status/$1'); // Toggle user status
    
    // Case-related routes
    $routes->post('cases/create', 'CasesController::create'); // Create case
    $routes->get('cases/view/(:num)', 'CasesController::view/$1'); // View a single case
    $routes->post('cases/assign_staff', 'CasesController::assignStaff'); // Assign staff
    $routes->post('cases/update_status', 'CasesController::update_status'); // Update case status
    $routes->post('cases/update_findings', 'CasesController::update_findings'); // Update findings
    $routes->get('cases/view_findings/(:num)', 'CasesController::view_findings/$1'); // View findings
    $routes->post('cases/delete/(:num)', 'CasesController::delete/$1'); // Delete case
    $routes->post('cases/edit', 'CasesController::edit'); // Edit case

    // Notifications routes
    $routes->get('notifications/fetch', 'NotificationController::fetchNotifications'); // Fetch notifications
    $routes->post('notifications/mark_read', 'NotificationController::markRead'); // Mark notifications as read
    $routes->post('notifications/delete', 'NotificationController::delete'); // Delete selected notifications
    $routes->post('notifications/clear', 'NotificationController::clearNotifications'); // Clear all notifications

    // Reports
    $routes->get('reports', 'ReportsController::index'); // Reports index
    $routes->get('cases/download/(:num)', 'ReportsController::download/$1'); // Download case report

    // Settings
    $routes->get('settings', 'SettingsController::index'); // Settings page

$routes->post('system-settings/update', 'SystemSettingsController::update');
    // Access Log routes
    $routes->get('access_log', 'AccessLog::index'); // Route for accessing logs
    $routes->get('access_log/(:num)', 'AccessLog::index/$1'); // Route for pagination
    $routes->post('access_log/clean', 'AccessLog::cleanOldLogs'); // Clean old logs
    $routes->get('access_log/clean', 'AccessLog::cleanOldLogs'); // Clean old logs (GET)

    // Client-related routes
    $routes->post('cases/submit', 'ClientController::submit_case'); // Submit a case
    $routes->post('update_profile', 'ClientController::update_profile'); // Update profile

    // Client dashboard group
    $routes->group('client', function($routes) {
        $routes->get('client_dashboard', 'ClientController::dashboard'); // Client dashboard
    });

    // Staff dashboard group
    $routes->group('staff', function($routes) {
        $routes->get('dashboard', 'StaffController::dashboard'); // Staff dashboard
    });
});