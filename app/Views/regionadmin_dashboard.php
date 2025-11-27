<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regional Admin Dashboard - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #696cff;
            --light-bg: #f5f5f9;
            --light-sidebar-bg: #fff;
            --light-content-bg: #f5f5f9;
            --light-card-bg: #fff;
            --light-text: #566a7f;
            --light-text-muted: #a1acb8;
            --light-border: #e7e7e7;
            --light-shadow: rgba(0, 0, 0, 0.1);
            --light-welcome-bg: #d1e7dd;
            --light-table-bg: #fff;
            --light-modal-bg: #fff;
            --light-profile-bg: #e9ecef;

            --dark-bg: #1a1d2e;
            --dark-sidebar-bg: #232333;
            --dark-content-bg: #1a1d2e;
            --dark-card-bg: #2a2e3f;
            --dark-text: #d1d4dc;
            --dark-text-muted: #6c757d;
            --dark-border: #3a3e4f;
            --dark-shadow: rgba(0, 0, 0, 0.3);
            --dark-welcome-bg: #344e41;
            --dark-table-bg: #2a2e3f;
            --dark-modal-bg: #2a2e3f;
            --dark-profile-bg: #3a3e4f;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--light-bg);
            display: flex;
            min-height: 100vh;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        body.dark-mode {
            background-color: var(--dark-bg);
        }

        .sidebar {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--light-sidebar-bg);
            box-shadow: 0 2px 8px var(--light-shadow);
            padding: 20px;
            transition: all 0.3s ease;
        }

        body.dark-mode .sidebar {
            background-color: var(--dark-sidebar-bg);
            box-shadow: 0 2px 8px var(--dark-shadow);
        }

        .sidebar.collapsed {
            min-width: 80px;
            max-width: 80px;
        }

        .sidebar .nav-link {
            color: var(--light-text);
            padding: 10px;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        body.dark-mode .sidebar .nav-link {
            color: var(--dark-text);
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: #fff;
        }

        .sidebar .nav-icon {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .sidebar .nav-text {
            display: inline;
        }

        .sidebar.collapsed .nav-text {
            display: none;
        }

        .navbar {
            background-color: var(--light-sidebar-bg);
            box-shadow: 0 2px 4px var(--light-shadow);
            padding: 10px 20px;
        }

        body.dark-mode .navbar {
            background-color: var(--dark-sidebar-bg);
            box-shadow: 0 2px 4px var(--dark-shadow);
        }

        .navbar .profile-dropdown img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
        }

        .navbar .profile-dropdown .dropdown-toggle {
            color: var(--light-text);
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        body.dark-mode .navbar .profile-dropdown .dropdown-toggle {
            color: var(--dark-text);
        }

        .navbar .notification-bell {
            position: relative;
            margin-right: 15px;
            cursor: pointer;
            color: var(--light-text);
        }

        body.dark-mode .navbar .notification-bell {
            color: var(--dark-text);
        }

        .navbar .notification-bell .badge, .sidebar .badge.bg-danger {
            position: absolute;
            top: -8px;
            right: -8px;
            font-size: 0.65rem;
            z-index: 10;
            background-color: #dc3545;
            color: #fff;
            border-radius: 50%;
            padding: 4px 6px;
            font-weight: 600;
            min-width: 18px;
            text-align: center;
        }

        .navbar .notification-dropdown {
            width: 320px;
            max-height: 400px;
            overflow-y: auto;
            background-color: var(--light-sidebar-bg);
            border: 1px solid var(--light-border);
        }

        body.dark-mode .navbar .notification-dropdown {
            background-color: var(--dark-card-bg);
            border-color: var(--dark-border);
        }

        .navbar .notification-item {
            padding: 12px;
            border-bottom: 1px solid var(--light-border);
        }

        body.dark-mode .navbar .notification-item {
            border-bottom-color: var(--dark-border);
        }

        .navbar .notification-item:hover {
            background-color: #f8f9fa;
        }

        body.dark-mode .navbar .notification-item:hover {
            background-color: #3a3e4f;
        }

        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background-color: var(--light-content-bg);
        }

        body.dark-mode .content {
            background-color: var(--dark-content-bg);
        }

        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px var(--light-shadow);
            background-color: var(--light-card-bg);
        }

        body.dark-mode .card {
            background-color: var(--dark-card-bg);
            box-shadow: 0 2px 8px var(--dark-shadow);
        }

        .card-header {
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 8px 8px 0 0;
            font-weight: 500;
        }

        .kpi-card {
            transition: transform 0.2s;
        }

        .kpi-card:hover {
            transform: translateY(-5px);
        }

        .table {
            background-color: var(--light-table-bg);
            border-radius: 8px;
            overflow: hidden;
        }

        body.dark-mode .table {
            background-color: var(--dark-table-bg);
        }

        .table th, .table td {
            text-align: left;
            vertical-align: middle;
            color: var(--light-text);
        }

        body.dark-mode .table th,
        body.dark-mode .table td {
            color: var(--dark-text);
        }

        .modal-content {
            background-color: var(--light-modal-bg);
            border-radius: 8px;
        }

        body.dark-mode .modal-content {
            background-color: var(--dark-modal-bg);
        }

        .modal-header {
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 8px 8px 0 0;
        }

        body.dark-mode .modal-content .btn-close {
            filter: invert(1);
        }

        .hidden {
            display: none !important;
        }

        .welcome-area {
            background-color: var(--light-welcome-bg);
            padding: 8px 15px;
            border-radius: 8px;
            margin-left: 10px;
            margin-bottom: 0;
        }

        body.dark-mode .welcome-area {
            background-color: var(--dark-welcome-bg);
        }

        .welcome-area .navbar-text {
            font-size: 1.1rem;
            font-weight: 500;
            color: #333;
        }

        body.dark-mode .welcome-area .navbar-text {
            color: var(--dark-text);
        }

        .chart-container {
            position: relative;
            width: 100%;
            transition: max-width 0.3s ease;
        }

        .chart-size-small {
            max-width: 400px;
        }

        .chart-size-medium {
            max-width: 600px;
        }

        .chart-size-large {
            max-width: 800px;
        }

        .profile-header {
            background-color: var(--light-profile-bg);
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            position: relative;
        }

        body.dark-mode .profile-header {
            background-color: var(--dark-profile-bg);
        }

        .profile-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            margin-top: -40px;
        }

        body.dark-mode .profile-header img {
            border-color: #333;
        }

        .profile-header h4 {
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .profile-header .text-muted {
            color: var(--light-text-muted) !important;
            font-size: 0.85rem;
        }

        body.dark-mode .profile-header .text-muted {
            color: var(--dark-text-muted) !important;
        }

        .profile-header .small {
            font-size: 0.85rem;
            color: var(--light-text);
        }

        body.dark-mode .profile-header .small {
            color: var(--dark-text);
        }

        .profile-header .edit-link {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 0.85rem;
            color: var(--primary-color);
            text-decoration: underline;
        }

        .profile-header .edit-link:hover {
            color: #5a4fd6;
        }

        .theme-toggle {
            cursor: pointer;
            margin-right: 15px;
        }

        /* Password strength styles */
        .password-strength {
            margin-top: 5px;
            font-size: 0.85rem;
        }

        /* Add scrollbar to table-responsive in cases section */
        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
        }

        /* Notifications container styles */
        .notifications-container {
            max-height: 400px;
            overflow-y: auto;
            position: relative;
            border-radius: 8px;
            background-color: var(--light-table-bg);
        }

        body.dark-mode .notifications-container {
            background-color: var(--dark-table-bg);
        }

        .notifications-container::-webkit-scrollbar {
            width: 8px;
        }

        .notifications-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        body.dark-mode .notifications-container::-webkit-scrollbar-track {
            background: #3a3e4f;
        }

        .notifications-container::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        .notifications-container::-webkit-scrollbar-thumb:hover {
            background: #5a4fd6;
        }

        .notification-item {
            border-bottom: 1px solid var(--light-border);
            padding: 12px;
            transition: background-color 0.2s;
            background-color: #f8f9fa;
        }

        body.dark-mode .notification-item {
            border-bottom-color: var(--dark-border);
            background-color: #3a3e4f;
        }

        .notification-item:hover {
            background-color: #e9ecef;
        }

        body.dark-mode .notification-item:hover {
            background-color: #4a4e5f;
        }

        .notification-item .badge {
            font-size: 0.7rem;
        }

        .notification-badge-superscript {
            font-size: 0.65rem;
            vertical-align: super;
            margin-left: 2px;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-width: 80px;
                max-width: 80px;
            }
            .sidebar .nav-text {
                display: none;
            }
            .content {
                margin-left: 80px;
            }
            .chart-container {
                max-width: 100% !important;
            }
            .welcome-area {
                margin-left: 5px;
                padding: 6px 10px;
            }
            .welcome-area .navbar-text {
                font-size: 1rem;
            }
            .navbar .notification-dropdown {
                width: 280px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Menu</h4>
            <button class="btn btn-link text-dark" id="toggleSidebar">
                <i class="bi bi-list"></i>
            </button>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#" id="dashboardLink">
                    <i class="bi bi-house-door nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="casesLink">
                    <i class="bi bi-briefcase nav-icon"></i>
                    <span class="nav-text">Cases</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="caseOverviewLink" data-bs-toggle="modal" data-bs-target="#caseOverviewModal">
                    <i class="bi bi-bar-chart nav-icon"></i>
                    <span class="nav-text">Case Overview</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="addCaseLink" data-bs-toggle="modal" data-bs-target="#addCaseModal">
                    <i class="bi bi-plus-circle nav-icon"></i>
                    <span class="nav-text">Add Case</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="notificationsLink">
                    <i class="bi bi-bell nav-icon"></i>
                    <span class="nav-text">Notifications</span>
                    <?php
                    $unread_count = isset($notifications) && is_array($notifications) ? count(array_filter($notifications, fn($n) => isset($n['is_new']) && $n['is_new'])) : 0;
                    if ($unread_count > 0):
                    ?>
                    <span class="badge bg-danger ms-2" id="sidebarNotificationBadge">N<sup><?= $unread_count; ?></sup></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="profileLink">
                    <i class="bi bi-person nav-icon"></i>
                    <span class="nav-text">Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('logout') ?>">
                    <i class="bi bi-box-arrow-right nav-icon"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="container-fluid">
                <div class="d-flex w-100 align-items-center">
                    <input type="text" id="dashboardSearch" class="form-control me-2" style="max-width: 300px;" placeholder="Search Dashboard...">
                    <div class="welcome-area">
                        <span class="navbar-text">
                            Welcome, <?= esc(session()->get('user_name') ?? 'User'); ?>! (Region: <?= esc(session()->get('region') ?? 'N/A'); ?>)
                        </span>
                    </div>
                    <!-- Theme Toggle -->
                    <div class="theme-toggle" id="themeToggle" title="Toggle Theme">
                        <i class="bi bi-moon-stars-fill" style="font-size: 1.2rem;"></i>
                    </div>
                    <!-- Notification Bell -->
                    <div class="notification-bell" id="notificationBell" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell-fill" style="font-size: 1.2rem;"></i>
                        <?php
                        $unread_count = isset($notifications) && is_array($notifications) ? count(array_filter($notifications, fn($n) => isset($n['is_new']) && $n['is_new'])) : 0;
                        if ($unread_count > 0):
                        ?>
                            <span class="badge bg-danger" id="navbarNotificationBadge">N<sup><?= $unread_count; ?></sup></span>
                        <?php endif; ?>
                    </div>
                    <ul class="dropdown-menu notification-dropdown" aria-labelledby="notificationBell">
                        <?php
                        $notifications = isset($notifications) && is_array($notifications) ? array_slice($notifications, 0, 5) : [];
                        if (!empty($notifications)):
                            foreach ($notifications as $notification):
                                if (!isset($notification['title'], $notification['description'], $notification['created_at'])) continue;
                        ?>
                            <li class="notification-item">
                                <a href="<?= isset($notification['link']) ? base_url($notification['link']) : '#'; ?>" class="text-decoration-none text-body">
                                    <h6 class="mb-1 small"><?= esc($notification['title']); ?>
                                        <?php if (isset($notification['is_new']) && $notification['is_new']): ?>
                                            <span class="badge bg-primary">New</span>
                                        <?php endif; ?>
                                    </h6>
                                    <p class="text-muted mb-0 small"><?= esc($notification['description']); ?></p>
                                    <small class="text-muted"><?= esc($notification['created_at']); ?></small>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <?php else: ?>
                            <li class="notification-item text-muted">No new notifications</li>
                        <?php endif; ?>
                        <li class="dropdown-item text-center">
                            <a href="#" id="viewAllNotifications">View All Notifications</a>
                        </li>
                    </ul>
                    <!-- Profile Dropdown -->
                    <div class="profile-dropdown dropdown ms-auto">
                        <a class="dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= base_url('Uploads/' . (session()->get('profile_image') ?? 'default_head.jpg')); ?>?t=<?= time(); ?>" alt="Profile Picture" class="me-2" id="navbarProfileImage">
                            <?= esc(session()->get('user_name') ?? 'User'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="#" id="profileDropdownLink">Profile</a></li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#updatePasswordModal">Update Password</a></li>
                            <li><a class="dropdown-item" href="<?= base_url('logout'); ?>">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid mt-4">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('success')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('error')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Dashboard Section -->
            <div class="card" id="dashboard">
                <div class="card-header">
                    <h4 class="mb-0">Dashboard</h4>
                </div>
                <div class="card-body">
                    <!-- Quick Statistics -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card kpi-card text-bg-primary">
                                <div class="card-body text-center">
                                    <h6>Open Cases</h6>
                                    <h4><?= esc($open_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card kpi-card text-bg-success">
                                <div class="card-body text-center">
                                    <h6>Closed Cases</h6>
                                    <h4><?= esc($closed_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card kpi-card text-bg-info">
                                <div class="card-body text-center">
                                    <h6>Total Cases</h6>
                                    <h4><?= esc($total_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Bar Graph -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Case Status Distribution</span>
                            <div>
                                <button class="btn btn-outline-primary btn-sm me-2" onclick="resizeChart('small')">Small</button>
                                <button class="btn btn-outline-primary btn-sm me-2" onclick="resizeChart('medium')">Medium</button>
                                <button class="btn btn-outline-primary btn-sm" onclick="resizeChart('large')">Large</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container chart-size-medium" id="barChartContainer">
                                <canvas id="caseBarChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cases Section -->
            <div class="card hidden" id="cases">
                <div class="card-header">
                    <h4 class="mb-0">Cases in <?= esc(session()->get('region') ?? 'N/A'); ?></h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <input type="text" id="search" class="form-control w-50" placeholder="Search Cases...">
                        <button class="btn btn-primary" id="toggleCases">Show Cases</button>
                    </div>
                    <div class="case-list" id="casesSection" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Case ID</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Assigned To</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="casesTable">
                                    <?php
                                    $userModel = new \App\Models\UserModel();
                                    foreach ($cases as $case):
                                        if ($case['region'] === session()->get('region')):
                                            $assignedTo = $case['assigned_to'] ? ($userModel->find($case['assigned_to'])['full_name'] ?? 'Unknown') : 'Not Assigned';
                                    ?>
                                            <tr>
                                                <td><?= esc($case['id']); ?></td>
                                                <td><a href="<?= base_url('cases/view/' . $case['id']); ?>"><?= esc($case['title']); ?></a></td>
                                                <td>
                                                    <span class="badge <?= $case['status'] === 'pending' ? 'bg-warning' : ($case['status'] === 'closed' ? 'bg-success' : 'bg-info'); ?>">
                                                        <?= esc(ucfirst($case['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?= esc($assignedTo); ?></td>
                                                <td>
                                                    <a href="<?= base_url('cases/view/' . $case['id']); ?>" class="btn btn-sm btn-info me-1">View</a>
                                                    <a href="<?= base_url('cases/view_findings/' . $case['id']); ?>" class="btn btn-sm btn-success me-1">View Findings</a>
                                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignStaffModal" onclick="document.getElementById('case_id').value='<?= $case['id']; ?>'">Assign</button>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php if (empty($cases) || !array_filter($cases, fn($case) => $case['region'] === session()->get('region'))): ?>
                                        <tr><td colspan="5" class="text-muted">No cases available.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="card hidden" id="notifications">
                <div class="card-header">
                    <h4 class="mb-0">Notifications</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <input type="text" id="notificationSearch" class="form-control w-50" placeholder="Search Notifications...">
                        <div>
                            <button class="btn btn-outline-secondary btn-sm me-2" id="clearNotificationSearch">Clear Search</button>
                            <button class="btn btn-danger btn-sm" id="clearNotifications">Clear Notifications</button>
                        </div>
                    </div>
                    <div id="notificationsList" class="notifications-container">
                        <?php
                        $notifications = isset($notifications) && is_array($notifications) ? array_slice($notifications, 0, 12) : [];
                        if (!empty($notifications)):
                            foreach ($notifications as $notification):
                                if (!isset($notification['title'], $notification['description'], $notification['created_at'])) continue;
                        ?>
                                <div class="notification-item" data-notification-id="<?= esc($notification['id'] ?? ''); ?>">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1"><?= esc($notification['title']); ?>
                                                <?php if (isset($notification['is_new']) && $notification['is_new']): ?>
                                                    <span class="badge bg-primary">New</span>
                                                <?php endif; ?>
                                            </h6>
                                            <p class="text-muted mb-1"><?= esc($notification['description']); ?></p>
                                            <a href="<?= isset($notification['link']) ? base_url($notification['link']) : '#'; ?>" class="small">View</a>
                                        </div>
                                        <small class="text-muted"><?= esc($notification['created_at']); ?></small>
                                    </div>
                                </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">No notifications available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Profile Section -->
            <div class="card hidden" id="profile">
                <div class="profile-header">
                    <img src="<?= base_url('Uploads/' . (session()->get('profile_image') ?? 'default_head.jpg')); ?>?t=<?= time(); ?>" alt="Profile Picture" class="mb-2" id="profileSectionImage">
                    <h4 class="text-primary mb-1"><?= esc(session()->get('user_name') ?? 'User'); ?></h4>
                    <p class="text-muted small"><?= esc(session()->get('user_role') ?? 'N/A'); ?> | <?= esc(session()->get('region') ?? 'N/A'); ?></p>
                    <p class="small">Regional Admin</p>
                    <div class="d-flex justify-content-center gap-2 mb-2">
                        <a href="#" class="text-primary"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-primary"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-primary"><i class="bi bi-github"></i></a>
                    </div>
                    <a href="#" class="edit-link" data-bs-toggle="modal" data-bs-target="#editProfileModal">Edit Profile</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-12 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h5 class="text-primary small">About</h5>
                                    <p class="small"><strong>Full Name:</strong> <?= esc(session()->get('user_name') ?? 'User'); ?></p>
                                    <p class="small"><strong>Role:</strong> <?= esc(session()->get('user_role') ?? 'N/A'); ?></p>
                                    <p class="small"><strong>Region:</strong> <?= esc(session()->get('region') ?? 'N/A'); ?></p>
                                    <p class="small"><strong>Email:</strong> <?= esc(session()->get('email') ?? 'N/A'); ?></p>
                                    <p class="small"><strong>Bio:</strong> Regional Admin managing case assignments and oversight.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h5 class="text-primary small">Skills</h5>
                                    <span class="badge bg-primary me-1 small">Case Management</span>
                                    <span class="badge bg-primary me-1 small">Team Coordination</span>
                                    <span class="badge bg-primary small">Reporting</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modals -->
            <div class="modal fade" id="addCaseModal" tabindex="-1" aria-labelledby="addCaseModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="<?= base_url('cases/create'); ?>" method="POST" enctype="multipart/form-data">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addCaseModalLabel">Add New Case</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Case Title</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="Legal">Legal</option>
                                        <option value="Support">Support</option>
                                        <option value="Complaint">Complaint</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select class="form-select" id="priority" name="priority" required>
                                        <option value="Medium">Medium</option>
                                        <option value="Low">Low</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="attachments" class="form-label">Attachments</label>
                                    <input type="file" class="form-control" id="attachments" name="attachments[]" multiple>
                                </div>
                                <div class="mb-3">
                                    <label for="region" class="form-label">Region</label>
                                    <input type="text" class="form-control" id="region" name="region" value="<?= esc(session()->get('region')); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <input type="text" class="form-control" id="status" name="status" value="Pending" readonly>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Add Case</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="assignStaffModal" tabindex="-1" aria-labelledby="assignStaffModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="<?= base_url('cases/assign_staff') ?>" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title" id="assignStaffModalLabel">Assign Staff to Case</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="case_id" id="case_id">
                                <div class="mb-3">
                                    <label for="staff_id" class="form-label">Select Staff</label>
                                    <select name="staff_id" id="staff_id" class="form-select" required>
                                        <?php foreach ($staff as $officer): ?>
                                            <?php if ($officer['region'] === session()->get('region')): ?>
                                                <option value="<?= esc($officer['id']); ?>"><?= esc($officer['full_name']); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Assign</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="caseOverviewModal" tabindex="-1" aria-labelledby="caseOverviewModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="caseOverviewModalLabel">Case Overview - <?= esc(session()->get('region') ?? 'N/A'); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <div class="card text-bg-primary mb-3">
                                        <div class="card-body">
                                            <h6>Total Cases</h6>
                                            <h4><?= esc($total_cases ?? 0); ?></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-bg-warning mb-3">
                                        <div class="card-body">
                                            <h6>Open Cases</h6>
                                            <h4><?= esc($open_cases ?? 0); ?></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-bg-success mb-3">
                                        <div class="card-body">
                                            <h6>Closed Cases</h6>
                                            <h4><?= esc($closed_cases ?? 0); ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="profileForm" action="<?= base_url('profile/update'); ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field(); ?>
                                <div class="mb-3">
                                    <label for="profile_image" class="form-label">Profile Image</label>
                                    <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                                </div>
                                <div class="mb-3">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?= esc(session()->get('user_name') ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= esc(session()->get('email') ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="region" class="form-label">Region</label>
                                    <input type="text" class="form-control" id="region" name="region" value="<?= esc(session()->get('region') ?? 'N/A'); ?>" readonly>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Update Password Modal -->
            <div class="modal fade" id="updatePasswordModal" tabindex="-1" aria-labelledby="updatePasswordModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updatePasswordModalLabel">Update Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="passwordFormAlerts"></div>
                            <form id="passwordUpdateForm" action="<?= base_url('profile/update_password'); ?>" method="post">
                                <?= csrf_field(); ?>
                                <div class="mb-3">
                                    <label for="current_password" class="form-label small">Current Password</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password" required>
                                </div>
                                <div class="mb-3">
                                    <label for="new_password" class="form-label small">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
                                    <div class="password-strength small" id="passwordStrength"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label small">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm" id="submitPasswordBtn" disabled>Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let barChartInstance = null;

        // Debounce function
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Theme Toggle
        function toggleTheme() {
            const body = document.body;
            const themeToggle = document.getElementById('themeToggle');
            const isDarkMode = body.classList.toggle('dark-mode');
            themeToggle.innerHTML = isDarkMode ? '<i class="bi bi-sun-fill" style="font-size: 1.2rem;"></i>' : '<i class="bi bi-moon-stars-fill" style="font-size: 1.2rem;"></i>';
            localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
            updateChartColors();
        }

        // Update Chart Colors
        function updateChartColors() {
            if (barChartInstance) {
                const isDarkMode = document.body.classList.contains('dark-mode');
                barChartInstance.options.scales.x.grid.borderColor = isDarkMode ? '#444' : '#e7e7e7';
                barChartInstance.options.scales.y.grid.borderColor = isDarkMode ? '#444' : '#e7e7e7';
                barChartInstance.options.scales.x.ticks.color = isDarkMode ? '#d1d4dc' : '#566a7f';
                barChartInstance.options.scales.y.ticks.color = isDarkMode ? '#d1d4dc' : '#566a7f';
                barChartInstance.options.plugins.legend.labels.color = isDarkMode ? '#d1d4dc' : '#566a7f';
                barChartInstance.options.plugins.title.color = isDarkMode ? '#d1d4dc' : '#566a7f';
                barChartInstance.update();
            }
        }

        // Initialize Theme
        function initializeTheme() {
            const savedTheme = localStorage.getItem('theme');
            const themeToggle = document.getElementById('themeToggle');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                themeToggle.innerHTML = '<i class="bi bi-sun-fill" style="font-size: 1.2rem;"></i>';
            } else {
                themeToggle.innerHTML = '<i class="bi bi-moon-stars-fill" style="font-size: 1.2rem;"></i>';
            }
        }

        // Sidebar Toggle
        document.getElementById('toggleSidebar').addEventListener('click', function () {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            document.querySelectorAll('.nav-text').forEach(text => {
                text.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
            });
        });

        // Navigation Links
        document.getElementById('dashboardLink').addEventListener('click', function (e) {
            e.preventDefault();
            showSection('dashboard');
            setActiveLink(this);
        });
        document.getElementById('casesLink').addEventListener('click', function (e) {
            e.preventDefault();
            showSection('cases');
            setActiveLink(this);
        });
        document.getElementById('caseOverviewLink').addEventListener('click', function (e) {
            e.preventDefault(); // Modal trigger
            setActiveLink(this);
        });
        document.getElementById('addCaseLink').addEventListener('click', function (e) {
            e.preventDefault(); // Modal trigger
            setActiveLink(this);
        });
        document.getElementById('notificationsLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('notifications');
            setActiveLink(this);
            markNotificationsRead();
            fetchNotifications();
        });
        document.getElementById('profileLink').addEventListener('click', function (e) {
            e.preventDefault();
            showSection('profile');
            setActiveLink(this);
        });
        document.getElementById('profileDropdownLink').addEventListener('click', function (e) {
            e.preventDefault();
            showSection('profile');
            setActiveLink(document.getElementById('profileLink'));
        });
        document.getElementById('viewAllNotifications').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('notifications');
            setActiveLink(document.getElementById('notificationsLink'));
            markNotificationsRead();
            fetchNotifications();
        });

        function showSection(sectionId) {
            const sections = ['dashboard', 'cases', 'notifications', 'profile'];
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    element.classList.toggle('hidden', section !== sectionId);
                    element.style.display = section === sectionId ? 'block' : 'none';
                }
            });
            const casesSection = document.getElementById('casesSection');
            if (casesSection && sectionId === 'cases') {
                casesSection.style.display = 'block';
                document.getElementById('toggleCases').textContent = 'Hide Cases';
            } else if (casesSection) {
                casesSection.style.display = 'none';
                document.getElementById('toggleCases').textContent = 'Show Cases';
            }
            document.getElementById('dashboardSearch').value = '';
            const notificationSearch = document.getElementById('notificationSearch');
            if (notificationSearch) notificationSearch.value = '';
            const notificationItems = document.getElementsByClassName('notification-item');
            for (let item of notificationItems) {
                item.style.display = '';
            }
            const caseSearch = document.getElementById('search');
            if (caseSearch) {
                caseSearch.value = '';
                filterCases();
            }
            if (sectionId === 'dashboard' && !barChartInstance) {
                initializeBarChart();
            }
        }

        function setActiveLink(link) {
            document.querySelectorAll('.nav-link').forEach(nav => nav.classList.remove('active'));
            if (link.id !== 'addCaseLink' && link.id !== 'caseOverviewLink') {
                link.classList.add('active');
            }
        }

        // Toggle Cases
        function toggleCases() {
            const casesSection = document.getElementById('casesSection');
            const button = document.getElementById('toggleCases');
            const isHidden = casesSection.style.display === 'none' || casesSection.style.display === '';
            casesSection.style.display = isHidden ? 'block' : 'none';
            button.textContent = isHidden ? 'Hide Cases' : 'Show Cases';
        }

        // Filter Cases
        const filterCases = debounce(function () {
            const input = document.getElementById('search').value.toLowerCase();
            const rows = document.getElementById('casesTable').getElementsByTagName('tr');
            let hasVisibleRows = false;
            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    if (cells[j] && cells[j].textContent.toLowerCase().includes(input)) {
                        match = true;
                        break;
                    }
                }
                rows[i].style.display = match ? '' : 'none';
                if (match) hasVisibleRows = true;
            }
            const noResultsRow = document.querySelector('#casesTable tr.no-results');
            if (!hasVisibleRows && !noResultsRow) {
                const tr = document.createElement('tr');
                tr.className = 'no-results';
                tr.innerHTML = '<td colspan="5" class="text-muted">No matching cases found.</td>';
                document.getElementById('casesTable').appendChild(tr);
            } else if (hasVisibleRows && noResultsRow) {
                noResultsRow.remove();
            }
        }, 300);
        document.getElementById('search').addEventListener('keyup', filterCases);

        // Filter Notifications
        const filterNotifications = debounce(function() {
            const input = document.getElementById('notificationSearch').value.toLowerCase();
            const items = document.getElementById('notificationsList').getElementsByClassName('notification-item');
            for (let i = 0; i < items.length; i++) {
                const content = items[i].textContent.toLowerCase();
                items[i].style.display = content.includes(input) ? '' : 'none';
            }
        }, 300);
        document.getElementById('notificationSearch')?.addEventListener('keyup', filterNotifications);

        // Clear Notification Search
        document.getElementById('clearNotificationSearch')?.addEventListener('click', function() {
            const searchInput = document.getElementById('notificationSearch');
            searchInput.value = '';
            const items = document.getElementById('notificationsList').getElementsByClassName('notification-item');
            for (let item of items) {
                item.style.display = '';
            }
        });

        // Clear Notifications
        document.getElementById('clearNotifications')?.addEventListener('click', function() {
            fetch('<?= base_url('notifications/clear'); ?>', {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': '<?= csrf_token(); ?>',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('Notifications cleared:', data.message);
                        const notificationsList = document.getElementById('notificationsList');
                        notificationsList.innerHTML = '<p class="text-muted">No notifications available.</p>';
                        document.getElementById('sidebarNotificationBadge')?.remove();
                        document.getElementById('navbarNotificationBadge')?.remove();
                        document.querySelector('.notification-dropdown').innerHTML = `
                            <li class="notification-item text-muted">No new notifications</li>
                            <li class="dropdown-item text-center">
                                <a href="#" id="viewAllNotifications">View All Notifications</a>
                            </li>`;
                        const successDiv = document.createElement('div');
                        successDiv.className = 'alert alert-success alert-dismissible fade show';
                        successDiv.innerHTML = `
                            ${data.message || 'Notifications cleared successfully!'}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        `;
                        document.querySelector('.container-fluid.mt-4').prepend(successDiv);
                    } else {
                        console.error('Failed to clear notifications:', data);
                        showNotificationError('Failed to clear notifications.', data.message || '');
                    }
                })
                .catch(error => {
                    console.error('Error clearing notifications:', error);
                    showNotificationError('Error clearing notifications. Please try again.', error.message);
                });
        });

        // Dashboard Search
        const dashboardSearch = debounce(function () {
            const input = document.getElementById('dashboardSearch').value.toLowerCase();
            const sections = ['dashboard', 'cases', 'notifications', 'profile'];
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const content = element.textContent.toLowerCase();
                    element.classList.toggle('hidden', !content.includes(input) && input !== '');
                    element.style.display = content.includes(input) || input === '' ? 'block' : 'none';
                }
            });
        }, 300);
        document.getElementById('dashboardSearch').addEventListener('keyup', dashboardSearch);

        // Notification Handling
        function showNotificationError(message, errorDetail = '') {
            const notificationsList = document.getElementById('notificationsList');
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-warning alert-dismissible fade show';
            errorDiv.innerHTML = `
                ${message}${errorDetail ? `<br><small>${errorDetail}</small>` : ''}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            notificationsList.prepend(errorDiv);
        }

        function fetchNotifications() {
            fetch('<?= base_url('notifications/fetch'); ?>', {
                method: 'GET',
                headers: { 
                    'X-CSRF-TOKEN': '<?= csrf_token(); ?>',
                    'Accept': 'application/json'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && Array.isArray(data.notifications)) {
                        console.log('Notifications fetched:', data.notifications);
                        console.log('Unread count:', data.unread_count);
                        updateNotificationDropdown(data.notifications);
                        updateNotificationBadges(data.unread_count || 0);
                        updateNotificationsSection(data.notifications);
                    } else {
                        console.error('Invalid response data:', data);
                        showNotificationError('Failed to load notifications.');
                    }
                })
                .catch(error => {
                    console.error('Error fetching notifications:', error);
                    showNotificationError('Error fetching notifications. Please try again.');
                });
        }

        function updateNotificationDropdown(notifications) {
            const dropdown = document.querySelector('.notification-dropdown');
            const existingItems = dropdown.querySelectorAll('.notification-item');
            existingItems.forEach(item => item.remove());
            if (notifications.length === 0) {
                const li = document.createElement('li');
                li.className = 'notification-item text-muted';
                li.textContent = 'No new notifications';
                dropdown.insertBefore(li, dropdown.lastElementChild);
            } else {
                notifications.slice(0, 5).forEach(notification => {
                    const li = document.createElement('li');
                    li.className = 'notification-item';
                    li.setAttribute('data-notification-id', notification.id || '');
                    li.innerHTML = `
                        <a href="${notification.link ? '<?= base_url(); ?>' + notification.link : '#'}" class="text-decoration-none text-body">
                            <h6 class="mb-1 small">${notification.title || 'Untitled'}
                                ${notification.is_new ? '<span class="badge bg-primary">New</span>' : ''}
                            </h6>
                            <p class="text-muted mb-0 small">${notification.description || ''}</p>
                            <small class="text-muted">${notification.created_at || ''}</small>
                        </a>`;
                    dropdown.insertBefore(li, dropdown.lastElementChild);
                });
            }
        }

        function updateNotificationsSection(notifications) {
            const notificationsList = document.getElementById('notificationsList');
            const existingItems = notificationsList.querySelectorAll('.notification-item');
            existingItems.forEach(item => item.remove());
            const noNotificationsMessage = notificationsList.querySelector('p.text-muted');
            if (noNotificationsMessage) noNotificationsMessage.remove();
            if (notifications.length === 0) {
                const p = document.createElement('p');
                p.className = 'text-muted';
                p.textContent = 'No notifications available.';
                notificationsList.appendChild(p);
            } else {
                notifications.slice(0, 12).forEach(notification => {
                    const div = document.createElement('div');
                    div.className = 'notification-item';
                    div.setAttribute('data-notification-id', notification.id || '');
                    div.innerHTML = `
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">${notification.title || 'Untitled'}
                                    ${notification.is_new ? '<span class="badge bg-primary">New</span>' : ''}
                                </h6>
                                <p class="text-muted mb-1">${notification.description || ''}</p>
                                <a href="${notification.link ? '<?= base_url(); ?>' + notification.link : '#'}" class="small">View</a>
                            </div>
                            <small class="text-muted">${notification.created_at || ''}</small>
                        </div>`;
                    notificationsList.appendChild(div);
                });
            }
        }

        function updateNotificationBadges(count) {
            const sidebarBadge = document.getElementById('sidebarNotificationBadge');
            const navbarBadge = document.getElementById('navbarNotificationBadge');
            const sidebarNavText = document.querySelector('#notificationsLink .nav-text');
            count = parseInt(count) || 0;
            if (count > 0) {
                const countText = count > 99 ? '99+' : count;
                if (!sidebarBadge && sidebarNavText) {
                    const badge = document.createElement('span');
                    badge.id = 'sidebarNotificationBadge';
                    badge.className = 'badge bg-danger ms-2';
                    badge.innerHTML = `N<sup>${countText}</sup>`;
                    sidebarNavText.appendChild(badge);
                } else if (sidebarBadge) {
                    sidebarBadge.innerHTML = `N<sup>${countText}</sup>`;
                }
                if (!navbarBadge) {
                    const badge = document.createElement('span');
                    badge.id = 'navbarNotificationBadge';
                    badge.className = 'badge bg-danger';
                    badge.innerHTML = `N<sup>${countText}</sup>`;
                    document.getElementById('notificationBell').appendChild(badge);
                } else {
                    navbarBadge.innerHTML = `N<sup>${countText}</sup>`;
                }
            } else {
                sidebarBadge?.remove();
                navbarBadge?.remove();
            }
        }

        function markNotificationsRead() {
            fetch('<?= base_url('notifications/mark_read'); ?>', {
                method: 'POST',
                headers: { 
                    'X-CSRF-TOKEN': '<?= csrf_token(); ?>',
                    'Content-Type': 'application/json'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('Notifications marked as read');
                        document.getElementById('sidebarNotificationBadge')?.remove();
                        document.getElementById('navbarNotificationBadge')?.remove();
                        document.querySelectorAll('.notification-item .badge.bg-primary').forEach(badge => badge.remove());
                        updateNotificationBadges(0);
                    } else {
                        console.error('Failed to mark notifications as read:', data);
                        showNotificationError('Failed to mark notifications as read.');
                    }
                })
                .catch(error => {
                    console.error('Error marking notifications read:', error);
                    showNotificationError('Error marking notifications as read. Please try again.');
                });
        }

        // Initialize Bar Chart
        function initializeBarChart() {
            try {
                const openCases = parseInt('<?= $open_cases ?? 0; ?>') || 0;
                const closedCases = parseInt('<?= $closed_cases ?? 0; ?>') || 0;
                const totalCases = parseInt('<?= $total_cases ?? 0; ?>') || 0;
                const isDarkMode = document.body.classList.contains('dark-mode');
                const ctx = document.getElementById('caseBarChart').getContext('2d');
                barChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Open Cases', 'Closed Cases', 'Total Cases'],
                        datasets: [{
                            label: 'Case Counts',
                            data: [openCases, closedCases, totalCases],
                            backgroundColor: ['#ffc107', '#28a745', '#17a2b8'],
                            borderColor: isDarkMode ? '#444' : '#fff',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        animation: {
                            duration: 1000,
                            easing: 'easeInOutCubic'
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    borderColor: isDarkMode ? '#444' : '#e7e7e7',
                                    color: isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.1)'
                                },
                                ticks: {
                                    color: isDarkMode ? '#d1d4dc' : '#566a7f'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: isDarkMode ? '#d1d4dc' : '#566a7f'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            title: {
                                display: true,
                                text: 'Case Status Distribution',
                                color: isDarkMode ? '#d1d4dc' : '#566a7f'
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Bar chart initialization failed:', error);
            }
        }

        // Resize Chart
        function resizeChart(size) {
            const container = document.getElementById('barChartContainer');
            container.classList.remove('chart-size-small', 'chart-size-medium', 'chart-size-large');
            container.classList.add(`chart-size-${size}`);
            if (barChartInstance) barChartInstance.resize();
        }

        // Password Strength Check
        function checkPasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z\d]/.test(password)) strength++;
            if (strength <= 2) {
                return { level: 'Weak', color: 'text-danger', score: strength };
            } else if (strength <= 4) {
                return { level: 'Medium', color: 'text-warning', score: strength };
            } else {
                return { level: 'Strong', color: 'text-success', score: strength };
            }
        }

        // Display Alert in Password Form
        function showPasswordFormAlert(message, type = 'danger') {
            const alertContainer = document.getElementById('passwordFormAlerts');
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            alertContainer.innerHTML = '';
            alertContainer.appendChild(alertDiv);
        }

        // DOM Loaded
        document.addEventListener('DOMContentLoaded', function () {
            initializeTheme();
            document.getElementById('themeToggle').addEventListener('click', toggleTheme);
            showSection('dashboard');
            initializeBarChart();

            // Profile Form Submission
            document.getElementById('profileForm').addEventListener('submit', async function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();
                    if (result.success) {
                        const newImageUrl = result.data.profile_image ? `<?= base_url('Uploads/'); ?>${result.data.profile_image}?t=${Date.now()}` : `<?= base_url('Uploads/default_head.jpg'); ?>?t=${Date.now()}`;
                        document.getElementById('navbarProfileImage').src = newImageUrl;
                        document.getElementById('profileSectionImage').src = newImageUrl;
                        const successDiv = document.createElement('div');
                        successDiv.className = 'alert alert-success alert-dismissible fade show';
                        successDiv.innerHTML = `
                            Profile updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        `;
                        document.querySelector('.container-fluid.mt-4').prepend(successDiv);
                        bootstrap.Modal.getInstance(document.getElementById('editProfileModal')).hide();
                    } else {
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'alert alert-danger alert-dismissible fade show';
                        errorDiv.innerHTML = `
                            Error: ${result.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        `;
                        document.querySelector('.container-fluid.mt-4').prepend(errorDiv);
                    }
                } catch (error) {
                    console.error('Error updating profile:', error);
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'alert alert-danger alert-dismissible fade show';
                    errorDiv.innerHTML = `
                        Error updating profile. Please try again.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    document.querySelector('.container-fluid.mt-4').prepend(errorDiv);
                }
            });

            // Update Password Form Submission
            document.getElementById('passwordUpdateForm')?.addEventListener('submit', async function(e) {
                e.preventDefault();
                const newPassword = document.getElementById('new_password').value;
                const confirmPassword = document.getElementById('confirm_password').value;
                const strength = checkPasswordStrength(newPassword);

                if (newPassword !== confirmPassword) {
                    showPasswordFormAlert('New password and confirmation do not match.');
                    return;
                }

                if (strength.score < 4) {
                    showPasswordFormAlert('Please choose a stronger password (Medium or Strong).');
                    return;
                }

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="<?= csrf_token(); ?>"]').value }
                    });
                    const result = await response.json();
                    if (result.success) {
                        showPasswordFormAlert('Password updated successfully!', 'success');
                        document.getElementById('passwordUpdateForm').reset();
                        document.getElementById('passwordStrength').textContent = '';
                        document.getElementById('submitPasswordBtn').disabled = true;
                        bootstrap.Modal.getInstance(document.getElementById('updatePasswordModal')).hide();
                    } else {
                        showPasswordFormAlert(result.message || 'Error updating password.');
                    }
                } catch (error) {
                    console.error('Password update failed:', error);
                    showPasswordFormAlert('Error updating password. Please try again.');
                }
            });

            // Password Strength Event
            document.getElementById('new_password')?.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);
                const strengthDisplay = document.getElementById('passwordStrength');
                strengthDisplay.innerHTML = `<span class="${strength.color}">Password Strength: ${strength.level} (${strength.score}/6)</span>`;
                document.getElementById('submitPasswordBtn').disabled = strength.score < 4;
            });

            // Confirm Password Event
            document.getElementById('confirm_password')?.addEventListener('input', function() {
                const newPassword = document.getElementById('new_password').value;
                const confirmPassword = this.value;
                const strength = checkPasswordStrength(newPassword);
                document.getElementById('submitPasswordBtn').disabled = strength.score < 4 || newPassword !== confirmPassword;
            });

            // Modal Bindings
            document.querySelectorAll('[data-bs-target="#assignStaffModal"]').forEach(button => {
                button.addEventListener('click', function () {
                    document.getElementById('case_id').value = this.getAttribute('data-case-id') || this.getAttribute('onclick').match(/'(\d+)'/)[1];
                });
            });

            // Start Notification Polling
            fetchNotifications();
            setInterval(fetchNotifications, 60000);
        });
    </script>
</body>
</html>