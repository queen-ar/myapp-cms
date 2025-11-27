<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f5f9; display: flex; min-height: 100vh; overflow: hidden; }
        .sidebar { min-width: 260px; max-width: 260px; background-color: #fff; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); padding: 20px; transition: all 0.3s ease; }
        .sidebar.collapsed { min-width: 80px; max-width: 80px; }
        .sidebar .nav-link { color: #566a7f; padding: 10px; border-radius: 6px; display: flex; align-items: center; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #696cff; color: #fff; }
        .sidebar .nav-icon { margin-right: 10px; font-size: 1.2rem; }
        .navbar { background-color: #fff; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08); padding: 10px 20px; }
        .navbar .profile-dropdown img { width: 32px; height: 32px; border-radius: 50%; }
        .navbar .profile-dropdown .dropdown-toggle { color: #566a7f; font-weight: 500; text-decoration: none; display: flex; align-items: center; }
        .navbar .notification-bell { position: relative; margin-right: 15px; cursor: pointer; }
        .navbar .notification-bell .badge, .sidebar .badge.bg-danger { 
            position: absolute; top: -8px; right: -8px; font-size: 0.65rem; z-index: 10; 
            background-color: #dc3545; color: #fff; border-radius: 50%; padding: 4px 6px; 
            font-weight: 600; min-width: 18px; text-align: center; 
        }
        .navbar .notification-dropdown { width: 320px; max-height: 400px; overflow-y: auto; }
        .navbar .notification-item { padding: 12px; border-bottom: 1px solid #e7e7e7; }
        .navbar .notification-item:hover { background-color: #f8f9fa; }
        .content { flex: 1; padding: 20px; overflow-y: auto; background-color: #f5f5f9; }
        .card { border: none; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
        .card-header { background-color: #696cff; color: #fff; border-radius: 8px 8px 0 0; font-weight: 500; }
        .kpi-card { transition: transform 0.2s; }
        .kpi-card:hover { transform: translateY(-5px); }
        .table { background-color: #fff; border-radius: 8px; overflow: hidden; }
        .table th, .table td { text-align: left; vertical-align: middle; }
        .table .btn { margin: 0 5px; }
        .modal-content { border-radius: 8px; }
        .modal-header { background-color: #696cff; color: #fff; border-radius: 8px 8px 0 0; }
        .hidden { display: none !important; }
        .profile-header { background-color: #e9ecef; padding: 15px; border-radius: 8px; text-align: center; position: relative; }
        .profile-header img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #fff; margin-top: -40px; }
        .profile-header .edit-link { position: absolute; top: 10px; right: 10px; font-size: 0.85rem; color: #696cff; text-decoration: underline; }
        .profile-header .edit-link:hover { color: #5a4fd6; }
        .notification-item { border-bottom: 1px solid #e7e7e7; padding: 12px; transition: background-color 0.2s; background-color: #f8f9fa; }
        .notification-item:hover { background-color: #e9ecef; }
        .notification-item .badge { font-size: 0.7rem; }
        .chart-container { position: relative; width: 100%; transition: all 0.3s ease; }
        .chart-size-small { max-width: 400px; }
        .chart-size-medium { max-width: 600px; }
        .chart-size-large { max-width: 800px; }
        .welcome-area { background-color: #d1e7dd; padding: 8px 15px; border-radius: 8px; margin-left: 10px; margin-bottom: 0; }
        .welcome-area .navbar-text { font-size: 1.1rem; font-weight: 500; color: #333; }
        .password-strength { margin-top: 5px; font-size: 0.85rem; }
        .table-container {
            max-height: 400px; overflow-y: auto; position: relative; border-radius: 8px; background-color: #fff;
        }
        .table-container thead th {
            position: sticky; top: 0; background-color: #696cff; color: #fff; z-index: 1;
        }
        .table-container::-webkit-scrollbar {
            width: 8px;
        }
        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1; border-radius: 4px;
        }
        .table-container::-webkit-scrollbar-thumb {
            background: #696cff; border-radius: 4px;
        }
        .table-container::-webkit-scrollbar-thumb:hover {
            background: #5a4fd6;
        }
        .table-container table {
            width: 100%; min-width: 1000px;
        }
        .notifications-container {
            max-height: 400px; overflow-y: auto; position: relative; border-radius: 8px; background-color: #fff;
        }
        .notifications-container::-webkit-scrollbar {
            width: 8px;
        }
        .notifications-container::-webkit-scrollbar-track {
            background: #f1f1f1; border-radius: 4px;
        }
        .notifications-container::-webkit-scrollbar-thumb {
            background: #696cff; border-radius: 4px;
        }
        .notifications-container::-webkit-scrollbar-thumb:hover {
            background: #5a4fd6;
        }
        @media (max-width: 768px) {
            .sidebar { min-width: 80px; max-width: 80px; }
            .sidebar .nav-text { display: none; }
            .content { margin-left: 80px; }
            .chart-container { max-width: 100% !important; }
            .welcome-area { margin-left: 5px; padding: 6px 10px; }
            .welcome-area .navbar-text { font-size: 1rem; }
            .navbar .notification-dropdown { width: 280px; }
            .table-container table { min-width: 100%; }
        }
        /* Added for superscript notification count */
        .notification-badge-superscript {
            font-size: 0.65rem;
            vertical-align: super;
            margin-left: 2px;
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
                <a class="nav-link active" href="#" id="caseOverviewLink">
                    <i class="bi bi-house-door nav-icon"></i>
                    <span class="nav-text">Case Overview</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="assignedCasesLink">
                    <i class="bi bi-briefcase nav-icon"></i>
                    <span class="nav-text">Assigned Cases</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="activitiesLink">
                    <i class="bi bi-clock-history nav-icon"></i>
                    <span class="nav-text">Activities</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#" id="teamsLink">
                    <i class="bi bi-person-workspace nav-icon"></i>
                    <span class="nav-text">Teams</span>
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
                            Welcome, <?= esc(session()->get('user_name') ?? 'User'); ?>! (Role: <?= esc(session()->get('user_role') ?? 'N/A'); ?>)
                        </span>
                    </div>
                    <!-- Notification Bell -->
                    <div class="notification-bell" id="notificationBell" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell-fill" style="font-size: 1.2rem;"></i>
                        <?php if ($unread_count > 0): ?>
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
                                <a href="<?= isset($notification['link']) ? base_url($notification['link']) : '#'; ?>" class="text-decoration-none text-dark">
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
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change Password</a></li>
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
            <?php if (session()->getFlashdata('status_update')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('status_update')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Profile Section -->
            <div class="card hidden" id="profile">
                <div class="profile-header">
                    <img src="<?= base_url('Uploads/' . (session()->get('profile_image') ?? 'default_head.jpg')); ?>?t=<?= time(); ?>" alt="Profile Picture" class="mb-2" id="profileSectionImage">
                    <h4 class="text-primary mb-1"><?= esc(session()->get('user_name') ?? 'User'); ?></h4>
                    <p class="text-muted small"><?= esc(session()->get('user_role') ?? 'N/A'); ?> | <?= esc($region ?? 'N/A'); ?></p>
                    <p class="small">Case Management Staff</p>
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
                                    <p class="small"><strong>Region:</strong> <?= esc($region ?? 'N/A'); ?></p>
                                    <p class="small"><strong>Email:</strong> <?= esc(session()->get('email') ?? 'N/A'); ?></p>
                                    <p class="small"><strong>Bio:</strong> Case Management Staff handling regional case assignments and updates.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <div class="card">
                                <div class="card-body p-3">
                                    <h5 class="text-primary small">Skills</h5>
                                    <span class="badge bg-primary me-1 small">Case Management</span>
                                    <span class="badge bg-primary me-1 small">Data Analysis</span>
                                    <span class="badge bg-primary small">Reporting</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Case Overview Section -->
            <div class="card" id="caseOverview">
                <div class="card-header">
                    <h4 class="mb-0">Case Overview</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card kpi-card text-bg-primary">
                                <div class="card-body text-center">
                                    <h6>Total Assigned Cases</h6>
                                    <h4><?= esc($total_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card kpi-card text-bg-warning">
                                <div class="card-body text-center">
                                    <h6>Open Cases</h6>
                                    <h4><?= esc($open_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card kpi-card text-bg-success">
                                <div class="card-body text-center">
                                    <h6>Closed Cases</h6>
                                    <h4><?= esc($closed_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card kpi-card text-bg-danger">
                                <div class="card-body text-center">
                                    <h6>Pending Cases</h6>
                                    <h4><?= esc($pending_cases ?? 0); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4">
                        <div class="card-header">Case Distribution (Bar)</div>
                        <div class="card-body">
                            <canvas id="caseBarChartDistribution" height="200"></canvas>
                        </div>
                    </div>
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Case Status Distribution (Bar)</span>
                            <div>
                                <button class="btn btn-outline-primary btn-sm me-2" onclick="resizeChart('small')">Small</button>
                                <button class="btn btn-outline-primary btn-sm me-2" onclick="resizeChart('medium')">Medium</button>
                                <button class="btn btn-outline-primary btn-sm" onclick="resizeChart('large')">Large</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container chart-size-medium" id="barChartContainer">
                                <canvas id="caseBarChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Cases Section -->
            <div class="card hidden" id="assignedCases">
                <div class="card-header">
                    <h4 class="mb-0">Assigned Cases</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <input type="text" id="search" class="form-control w-50" placeholder="Search Assigned Cases...">
                        <button class="btn btn-primary" id="toggleCases">Toggle Assigned Cases</button>
                    </div>
                    <div class="role-section" id="casesSection">
                        <div class="table-container">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Case ID</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Team Members</th>
                                        <th>Date Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="casesTable">
                                    <?php
                                    $assigned_cases = isset($assigned_cases) && is_array($assigned_cases) ? array_slice($assigned_cases, 0, 50) : [];
                                    if (!empty($assigned_cases)):
                                        foreach ($assigned_cases as $case):
                                            if (!isset($case['id'], $case['title'], $case['status'], $case['created_at'])) continue;
                                    ?>
                                        <tr>
                                            <td><?= esc($case['id']); ?></td>
                                            <td><a href="<?= base_url('cases/view/' . $case['id']); ?>"><?= esc($case['title']); ?></a></td>
                                            <td><span class="badge <?= $case['status'] === 'Open' ? 'bg-warning' : ($case['status'] === 'Closed' ? 'bg-success' : 'bg-danger'); ?>"><?= esc($case['status'] ?? 'N/A'); ?></span></td>
                                            <td>
                                                <?php if (!empty($case['team_members']) && is_array($case['team_members'])): ?>
                                                    <?php foreach ($case['team_members'] as $member): ?>
                                                        <a href="#" class="badge bg-info me-1" data-bs-toggle="modal" data-bs-target="#teamMemberModal" data-member-id="<?= esc($member['id'] ?? ''); ?>" data-member-name="<?= esc($member['name'] ?? 'N/A'); ?>" data-member-email="<?= esc($member['email'] ?? 'N/A'); ?>"><?= esc($member['name'] ?? 'N/A'); ?></a>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">No team members</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= esc($case['created_at']); ?></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateFindingsModal" data-case-id="<?= esc($case['id']); ?>">Update Findings</button>
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-case-id="<?= esc($case['id']); ?>">Update Status</button>
                                                <a href="<?= base_url('cases/view_findings/' . $case['id']); ?>" class="btn btn-info btn-sm">View Findings</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-muted">No cases assigned to you.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activities Section -->
            <div class="card hidden" id="activities">
                <div class="card-header">
                    <h4 class="mb-0">Activities</h4>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        <?php
                        $activities = isset($activities) && is_array($activities) ? array_slice($activities, 0, 12) : [];
                        foreach ($activities as $activity):
                            if (!isset($activity['title'], $activity['created_at'])) continue;
                        ?>
                            <div class="activity-item">
                                <p class="mb-1"><strong><?= esc($activity['title']); ?></strong></p>
                                <p class="text-muted small"><?= esc($activity['created_at']); ?></p>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($activities)): ?>
                            <p class="text-muted">No activities available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Teams Section -->
            <div class="card hidden" id="teams">
                <div class="card-header">
                    <h4 class="mb-0">Teams</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Team</th>
                                <th>Role</th>
                                <th>Members</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $teams = isset($teams) && is_array($teams) ? array_slice($teams, 0, 12) : [];
                            foreach ($teams as $team):
                                if (!isset($team['name'], $team['role'], $team['members'])) continue;
                            ?>
                                <tr>
                                    <td><?= esc($team['name']); ?></td>
                                    <td><?= esc($team['role']); ?></td>
                                    <td><?= esc($team['members']); ?></td>
                                    <td><button class="btn btn-outline-primary btn-sm">View</button></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($teams)): ?>
                                <tr><td colspan="4" class="text-muted">No teams available.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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

            <!-- Edit Profile Modal -->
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
                                    <input type="text" class="form-control" id="region" name="region" value="<?= esc($region ?? 'N/A'); ?>" readonly>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Password Modal -->
            <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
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

            <!-- Update Findings Modal -->
            <div class="modal fade" id="updateFindingsModal" tabindex="-1" aria-labelledby="updateFindingsModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateFindingsModalLabel">Update Findings</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="updateFindingsForm" action="<?= base_url('cases/update_findings'); ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field(); ?>
                                <input type="hidden" name="case_id" id="findings_case_id">
                                <div class="mb-3">
                                    <label for="finding_title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="finding_title" name="finding_title" placeholder="Enter findings title" required>
                                </div>
                                
                                <h6>Description Details</h6>
                                
                                <div class="mb-3">
                                    <label for="incident_datetime" class="form-label">Incident Date and Time</label>
                                    <input type="datetime-local" class="form-control" id="incident_datetime" name="incident_datetime">
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label">Location of Incident</label>
                                    <input type="text" class="form-control" id="location" name="location" placeholder="Enter location">
                                </div>

                                <div class="mb-3">
                                    <label for="detailed_description" class="form-label">Detailed Description</label>
                                    <textarea class="form-control" id="detailed_description" name="detailed_description" rows="4" placeholder="Provide a detailed description of the incident"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="witness_info" class="form-label">Witness Information</label>
                                    <textarea class="form-control" id="witness_info" name="witness_info" rows="3" placeholder="List witnesses and their statements"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="evidence" class="form-label">Evidence Collected</label>
                                    <textarea class="form-control" id="evidence" name="evidence" rows="3" placeholder="Document any physical evidence related to the case"></textarea>
                                </div>

                                <h6>Recommendations</h6>
                                <div class="mb-3">
                                    <textarea class="form-control" id="recommendations" name="recommendations" rows="3" placeholder="Enter recommendations related to the findings"></textarea>
                                </div>

                                <h6>Conclusions</h6>
                                <div class="mb-3">
                                    <textarea class="form-control" id="conclusions" name="conclusions" rows="3" placeholder="Enter conclusions based on the findings"></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Submit Findings</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Status Modal -->
            <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateStatusModalLabel">Update Case Status</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="<?= base_url('cases/update_status'); ?>" method="post">
                                <?= csrf_field(); ?>
                                <input type="hidden" name="case_id" id="status_case_id">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Select Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="Open">Open</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Closed">Closed</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="remark" class="form-label">Remarks (Optional)</label>
                                    <textarea class="form-control" id="remark" name="remark" rows="3"></textarea>
                                </div>
                                <button type="submit" class="btn btn-success">Update Status</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Member Details Modal -->
            <div class="modal fade" id="teamMemberModal" tabindex="-1" aria-labelledby="teamMemberModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="teamMemberModalLabel">Team Member Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Name:</strong> <span id="memberName"></span></p>
                            <p><strong>Email:</strong> <span id="memberEmail"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let barChartInstance = null;
        let barChartDistributionInstance = null;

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

        // Password strength check
        function checkPasswordStrength(password) {
            let strength = 0;
            let feedback = [];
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

        // Display alert in password form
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

        // Display notification error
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

        // Sidebar Toggle
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            document.querySelectorAll('.nav-text').forEach(text => {
                text.style.display = sidebar.classList.contains('collapsed') ? 'none' : 'inline';
            });
        });

        // Navigation Links
        document.getElementById('caseOverviewLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('caseOverview');
            setActiveLink(this);
        });
        document.getElementById('assignedCasesLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('assignedCases');
            setActiveLink(this);
        });
        document.getElementById('activitiesLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('activities');
            setActiveLink(this);
        });
        document.getElementById('teamsLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('teams');
            setActiveLink(this);
        });
        document.getElementById('notificationsLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('notifications');
            setActiveLink(this);
            markNotificationsRead();
            fetchNotifications();
        });
        document.getElementById('profileLink').addEventListener('click', function(e) {
            e.preventDefault();
            showSection('profile');
            setActiveLink(this);
        });
        document.getElementById('profileDropdownLink').addEventListener('click', function(e) {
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
            const sections = ['caseOverview', 'assignedCases', 'activities', 'teams', 'notifications', 'profile'];
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    element.classList.toggle('hidden', section !== sectionId);
                }
            });
            const casesSection = document.getElementById('casesSection');
            if (casesSection && sectionId === 'assignedCases') {
                casesSection.style.display = 'block';
                document.getElementById('toggleCases').textContent = 'Hide Assigned Cases';
            } else if (casesSection) {
                casesSection.style.display = 'none';
                document.getElementById('toggleCases').textContent = 'Show Assigned Cases';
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
            if (sectionId === 'caseOverview' && !barChartDistributionInstance) {
                initializeCharts();
            }
        }

        function setActiveLink(link) {
            document.querySelectorAll('.nav-link').forEach(nav => nav.classList.remove('active'));
            link.classList.add('active');
        }

        // Toggle Assigned Cases
        document.getElementById('toggleCases').addEventListener('click', function() {
            const casesSection = document.getElementById('casesSection');
            const isHidden = casesSection.style.display === 'none' || casesSection.style.display === '';
            casesSection.style.display = isHidden ? 'block' : 'none';
            this.textContent = isHidden ? 'Hide Assigned Cases' : 'Show Assigned Cases';
        });

        // Filter Cases
        const filterCases = debounce(function() {
            const input = document.getElementById('search').value.toLowerCase();
            const rows = document.getElementById('casesTable').getElementsByTagName('tr');
            let hasVisibleRows = false;
            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let match = false;
                for (let j = 0; j < cells.length; j++) {
                    if (j === 3) {
                        const badges = cells[j].getElementsByClassName('badge');
                        for (let badge of badges) {
                            if (badge.textContent.toLowerCase().includes(input)) {
                                match = true;
                                break;
                            }
                        }
                    } else if (cells[j] && cells[j].textContent.toLowerCase().includes(input)) {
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
                tr.innerHTML = '<td colspan="6" class="text-muted">No matching cases found.</td>';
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
        const dashboardSearch = debounce(function() {
            const input = document.getElementById('dashboardSearch').value.toLowerCase();
            const sections = ['caseOverview', 'assignedCases', 'activities', 'teams', 'notifications', 'profile'];
            sections.forEach(section => {
                const element = document.getElementById(section);
                if (element) {
                    const content = element.textContent.toLowerCase();
                    element.classList.toggle('hidden', !content.includes(input) && input !== '');
                }
            });
        }, 300);
        document.getElementById('dashboardSearch').addEventListener('keyup', dashboardSearch);

        // Notification Handling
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
                        <a href="${notification.link ? '<?= base_url(); ?>' + notification.link : '#'}" class="text-decoration-none text-dark">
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
            count = parseInt(count) || 0; // Ensure count is a number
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
                        updateNotificationBadges(0); // Update badges to reflect zero count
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

        // Password Update Handling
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
                    bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
                } else {
                    showPasswordFormAlert(result.message || 'Error updating password.');
                }
            } catch (error) {
                console.error('Password update failed:', error);
                showPasswordFormAlert('Error updating password. Please try again.');
            }
        });

        document.getElementById('new_password')?.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            const strengthDisplay = document.getElementById('passwordStrength');
            strengthDisplay.innerHTML = `<span class="${strength.color}">Password Strength: ${strength.level} (${strength.score}/6)</span>`;
            document.getElementById('submitPasswordBtn').disabled = strength.score < 4;
        });

        document.getElementById('confirm_password')?.addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            const strength = checkPasswordStrength(newPassword);
            document.getElementById('submitPasswordBtn').disabled = strength.score < 4 || newPassword !== confirmPassword;
        });

        // DOM Loaded
        document.addEventListener('DOMContentLoaded', function() {
            showSection('caseOverview');
            console.log('Navbar Profile Image URL:', document.getElementById('navbarProfileImage').src);
            console.log('Profile Section Image URL:', document.getElementById('profileSectionImage').src);

            document.getElementById('profileForm').addEventListener('submit', async function(e) {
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
                    console.error('Profile update failed:', error);
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'alert alert-danger alert-dismissible fade show';
                    errorDiv.innerHTML = `
                        Error updating profile. Please try again.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    document.querySelector('.container-fluid.mt-4').prepend(errorDiv);
                }
            });

            document.querySelectorAll('[data-bs-target="#updateFindingsModal"]').forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('findings_case_id').value = this.getAttribute('data-case-id');
                });
            });
            document.querySelectorAll('[data-bs-target="#updateStatusModal"]').forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('status_case_id').value = this.getAttribute('data-case-id');
                });
            });

            document.querySelectorAll('[data-bs-target="#teamMemberModal"]').forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('memberName').textContent = this.getAttribute('data-member-name');
                    document.getElementById('memberEmail').textContent = this.getAttribute('data-member-email');
                });
            });

            document.querySelector('#updateFindingsForm').addEventListener('submit', function(e) {
                const caseId = document.getElementById('findings_case_id').value;
                const title = document.getElementById('finding_title').value;
                const incidentDatetime = document.getElementById('incident_datetime').value;
                const location = document.getElementById('location').value;
                const detailedDescription = document.getElementById('detailed_description').value;
                const witnessInfo = document.getElementById('witness_info').value;
                const evidence = document.getElementById('evidence').value;
                const recommendations = document.getElementById('recommendations').value;
                const conclusions = document.getElementById('conclusions').value;

                if (!caseId) {
                    alert('Case ID is missing.');
                    e.preventDefault();
                } else if (!title) {
                    alert('Please provide a title for the findings.');
                    e.preventDefault();
                } else if (!incidentDatetime && !location && !detailedDescription && !witnessInfo && !evidence && !recommendations && !conclusions) {
                    alert('Please fill in at least one field (besides title) to submit findings.');
                    e.preventDefault();
                }
            });

            fetchNotifications();
            setInterval(fetchNotifications, 60000);
        });

        function initializeCharts() {
            try {
                const openCases = parseInt('<?= $open_cases ?? 0; ?>') || 0;
                const closedCases = parseInt('<?= $closed_cases ?? 0; ?>') || 0;
                const pendingCases = parseInt('<?= $pending_cases ?? 0; ?>') || 0;

                const barDistCtx = document.getElementById('caseBarChartDistribution').getContext('2d');
                barChartDistributionInstance = new Chart(barDistCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Open', 'Closed', 'Pending'],
                        datasets: [{
                            label: 'Case Distribution',
                            data: [openCases, closedCases, pendingCases],
                            backgroundColor: ['#ff9800', '#4caf50', '#f44336'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { display: false } }
                    }
                });

                const barCtx = document.getElementById('caseBarChart').getContext('2d');
                barChartInstance = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Open', 'Closed', 'Pending'],
                        datasets: [{
                            label: 'Case Status',
                            data: [openCases, closedCases, pendingCases],
                            backgroundColor: ['#ff9800', '#4caf50', '#f44336'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { display: false } }
                    }
                });
            } catch (error) {
                console.error('Chart initialization failed:', error);
            }
        }

        function resizeChart(size) {
            const container = document.getElementById('barChartContainer');
            container.classList.remove('chart-size-small', 'chart-size-medium', 'chart-size-large');
            container.classList.add(`chart-size-${size}`);
            if (barChartInstance) barChartInstance.resize();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>