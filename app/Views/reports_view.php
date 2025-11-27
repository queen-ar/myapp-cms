<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Case Reports - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; height: 100vh; overflow: hidden; }
        .sidebar { min-width: 250px; background-color: #007bff; color: white; padding: 20px; }
        .sidebar a { color: white; text-decoration: none; }
        .sidebar a:hover { text-decoration: underline; }
        .content { flex: 1; padding: 20px; overflow-y: auto; }
        .card-header { background-color: #28a745; }
    </style>
</head>
<body>
<div class="sidebar">
    <h4>Menu</h4>
    <ul class="nav flex-column">
        <?php
        $dashboardUrl = match (session()->get('user_role')) {
            'admin' => 'admin_dashboard',
            'regionadmin' => 'regionadmin_dashboard',
            'client' => 'client_dashboard',
            'staff' => 'staff_dashboard',
            default => 'dashboard',
        };
        ?>
        <li class="nav-item"><a class="nav-link" href="<?= base_url($dashboardUrl) ?>">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url($dashboardUrl) ?>#cases">Cases</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url($dashboardUrl) ?>#profile">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('reports') ?>">Reports</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('logout') ?>">Logout</a></li>
    </ul>
</div>

<div class="content">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header text-white">
                <h4 class="mb-0">Case Reports</h4>
            </div>
            <div class="card-body">
                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
                <?php if (session()->has('success')): ?>
                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>

                <?php if (!empty($cases)): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Region</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Created At</th>
                                <th>Assigned To</th>
                                <th>Findings</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cases as $case): ?>
                                <tr>
                                    <td><?= esc($case['id'] ?? 'N/A') ?></td>
                                    <td><a href="<?= base_url('cases/view/' . ($case['id'] ?? '')) ?>"><?= esc($case['title'] ?? 'N/A') ?></a></td>
                                    <td><?= esc($case['region'] ?? 'N/A') ?></td>
                                    <td><span class="badge <?= ($case['status'] ?? '') === 'Open' ? 'bg-warning' : (($case['status'] ?? '') === 'Closed' ? 'bg-success' : 'bg-danger') ?>"><?= esc($case['status'] ?? 'N/A') ?></span></td>
                                    <td><?= esc($case['priority'] ?? 'N/A') ?></td>
                                    <td><?= esc($case['created_at'] ?? 'N/A') ?></td>
                                    <td><?= esc($case['assigned_to_name'] ?? 'Unassigned') ?></td>
                                    <td>
                                        <?php
                                        $findingsData = $case['findings_data'] ?? ['type' => 'none', 'message' => 'No findings available.'];
                                        if (($findingsData['type'] ?? 'none') === 'none') {
                                            echo '<span class="text-muted">' . esc($findingsData['message'] ?? 'No findings available.') . '</span>';
                                        } elseif (($findingsData['type'] ?? 'none') === 'file') {
                                            echo '<a href="' . base_url($findingsData['path'] ?? '') . '" class="btn btn-sm btn-outline-success" download>Download File</a>';
                                        } else {
                                            echo esc($findingsData['finding_title'] ?? 'No title provided');
                                            echo '<br><a href="' . base_url('cases/view_findings/' . ($case['id'] ?? '')) . '" class="btn btn-sm btn-outline-primary mt-1">View Full Findings</a>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('cases/download/' . ($case['id'] ?? '')) ?>" class="btn btn-sm btn-outline-success">Download Report</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No cases found.</div>
                <?php endif; ?>

                <a href="<?= base_url($dashboardUrl) ?>" class="btn btn-primary mt-3">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>