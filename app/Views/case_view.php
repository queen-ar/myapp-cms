<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Case Details - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        .sidebar {
            min-width: 250px;
            background-color: #007bff;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            text-decoration: underline;
        }
        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .card-header {
            background-color: #28a745; /* Match admin_dashboard.php and findings_view.php */
        }
        .horizontal-row {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h4>Menu</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url(session()->get('user_role') === 'admin' ? 'admin_dashboard' : 'regionadmin_dashboard') ?>">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url(session()->get('user_role') === 'admin' ? 'admin_dashboard' : 'regionadmin_dashboard') ?>#cases">Cases</a>
        </li>
    </ul>
</div>

<div class="content">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header text-white">
                <h4 class="mb-0">Case Details: <?= esc($case['title'] ?? 'N/A') ?></h4>
            </div>
            <div class="card-body">
                <?php if ($case): ?>
                    <h5>Case Information</h5>
                    <div class="horizontal-row">
                        <div>
                            <strong>Case ID:</strong> <?= esc($case['id'] ?? 'N/A') ?>
                        </div>
                        <div>
                            <strong>Description:</strong> <?= esc($case['description'] ?? 'N/A') ?>
                        </div>
                    </div>
                    <table class="table table-bordered mt-3">
                        <tbody>
                            <tr>
                                <th>Title</th>
                                <td><?= esc($case['title'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?= esc($case['category'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Priority</th>
                                <td><?= esc($case['priority'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Region</th>
                                <td><?= esc($case['region'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge <?= ($case['status'] ?? '') === 'Open' ? 'bg-warning' : (($case['status'] ?? '') === 'Closed' ? 'bg-success' : 'bg-danger') ?>"><?= esc($case['status'] ?? 'N/A') ?></span></td>
                            </tr>
                            <tr>
                                <th>Assigned To</th>
                                <td><?= esc($case['assigned_to'] ?? 'Unassigned') ?></td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td><?= esc($case['created_at'] ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <th>Remarks</th>
                                <td><?= esc($case['remark'] ?? 'None') ?></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <?php if (!empty($case['attachments'])): ?>
                        <div class="mb-3">
                            <strong>Attachments:</strong>
                            <ul>
                                <?php foreach (json_decode($case['attachments'] ?? '[]', true) as $attachment): ?>
                                    <li><a href="<?= base_url($attachment) ?>" download>Download Attachment</a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <a href="<?= base_url(session()->get('user_role') === 'admin' ? 'admin_dashboard' : 'regionadmin_dashboard') ?>" class="btn btn-primary mt-3">Back to Dashboard</a>
                <?php else: ?>
                    <div class="alert alert-danger">Case not found.</div>
                    <a href="<?= base_url(session()->get('user_role') === 'admin' ? 'admin_dashboard' : 'regionadmin_dashboard') ?>" class="btn btn-primary mt-3">Back to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>