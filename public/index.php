<?php
// Public router
require_once __DIR__ . '/../controllers/authController.php';
require_once __DIR__ . '/../controllers/systemController.php';
require_once __DIR__ . '/../controllers/apartmentController.php';
require_once __DIR__ . '/../controllers/residentController.php';
require_once __DIR__ . '/../controllers/feeController.php';
require_once __DIR__ . '/../controllers/feedbackController.php';
require_once __DIR__ . '/../controllers/notificationController.php';

session_start();

$action = $_GET['action'] ?? null;

// If not logged in, allow only login handling
if (empty($_SESSION['user'])) {
    if ($action === 'login' || !$action) {
        auth_handle_login();
        exit;
    }
    header('Location: index.php?action=login');
    exit;
}

// Define which roles are allowed for each action ("admin", "staff").
// null = not explicitly restricted (useful for shared/simple actions).
$actionRoleMap = [
    // admin-only
    'admin_dashboard' => ['admin'],
    'system_users_index' => ['admin'],
    'system_users_add' => ['admin'],
    'system_users_edit' => ['admin'],
    'system_users_delete' => ['admin'],

    // staff-only
    'dashboard' => ['staff'],
    'apartments_index' => ['staff'],
    'apartments_add' => ['staff'],
    'apartments_edit' => ['staff'],
    'apartments_delete' => ['staff'],
    'residents_index' => ['staff'],
    'residents_add' => ['staff'],
    'residents_edit' => ['staff'],
    'residents_delete' => ['staff'],
    'fees_index' => ['staff'],
    'fees_add' => ['staff'],
    'fees_edit' => ['staff'],
    'feedbacks_index' => ['staff'],
    'feedbacks_update' => ['staff'],
    'notifications_index' => ['staff'],
    'notifications_add' => ['staff'],

    // actions available to any logged-in user
    'logout' => ['admin', 'staff'],
];

$role = $_SESSION['user']['role'];

// Authorization check
if ($action && array_key_exists($action, $actionRoleMap)) {
    $allowed = $actionRoleMap[$action];
    if (!in_array($role, $allowed, true)) {
        http_response_code(403);
        echo "403 Forbidden - bạn không có quyền truy cập hành động này.";
        exit;
    }
}

// Dispatch actions (controllers handle further request method checks)
switch ($action) {
    case 'logout':
        auth_logout();
        break;

    // Admin routes
    case 'admin_dashboard':
        admin_dashboard();
        break;
    case 'system_users_index':
        system_users_index();
        break;
    case 'system_users_add':
        system_users_add();
        break;
    case 'system_users_edit':
        system_users_edit();
        break;
    case 'system_users_delete':
        system_users_delete();
        break;

    // Staff dashboard
    case 'dashboard':
        include __DIR__ . '/../views/staff/dashboard.php';
        break;

    // Apartments
    case 'apartments_index':
        apartments_index();
        break;
    case 'apartments_add':
        apartments_add();
        break;
    case 'apartments_edit':
        apartments_edit();
        break;
    case 'apartments_delete':
        apartments_delete();
        break;

    // Residents
    case 'residents_index':
        residents_index();
        break;
    case 'residents_add':
        residents_add();
        break;
    case 'residents_edit':
        residents_edit();
        break;
    case 'residents_delete':
        residents_delete();
        break;

    // Fees
    case 'fees_index':
        fees_index();
        break;
    case 'fees_add':
        fees_add();
        break;
    case 'fees_edit':
        fees_edit();
        break;

    // Feedbacks
    case 'feedbacks_index':
        feedbacks_index();
        break;
    case 'feedbacks_update':
        feedbacks_update();
        break;

    // Notifications
    case 'notifications_index':
        notifications_index();
        break;
    case 'notifications_add':
        notifications_add();
        break;

    default:
        // default landing after login
        if ($role === 'admin') {
            header('Location: index.php?action=admin_dashboard');
        } else {
            header('Location: index.php?action=dashboard');
        }
        break;
}
