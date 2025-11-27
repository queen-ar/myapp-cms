<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Settings - Case Management System</title>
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

<?php
$dashboardUrl = match (session()->get('user_role')) {
    'admin' => 'admin_dashboard',
    'regionadmin' => 'regionadmin_dashboard',
    'client' => 'client_dashboard',
    'staff' => 'staff_dashboard',
    default => 'dashboard',
};
?>

<div class="sidebar">
    <h4>Menu</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url($dashboardUrl) ?>">← Back to Dashboard</a>
        </li>
    </ul>
</div>

<div class="content">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header text-white">
                <h4 class="mb-0">System Settings</h4>
            </div>
            <div class="card-body">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('/system-settings/update'); ?>" method="post">
                    <h5>1. Organization Info</h5>
                    <div class="mb-3">
                        <label for="site_name" class="form-label">System Name</label>
                        <input type="text" class="form-control" id="site_name" name="site_name" value="<?= esc($settings['site_name']['setting_value'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?= esc($settings['contact_email']['setting_value'] ?? '') ?>" required>
                    </div>

                    <h5>2. Security Settings</h5>
                    <div class="mb-3">
                        <label for="session_timeout" class="form-label">Session Timeout (in minutes)</label>
                        <input type="number" class="form-control" id="session_timeout" name="session_timeout" value="<?= esc($settings['session_timeout']['setting_value'] ?? '30') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_policy" class="form-label">Minimum Password Length</label>
                        <input type="number" class="form-control" id="password_policy" name="password_policy" value="<?= esc($settings['password_policy']['setting_value'] ?? '8') ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary" name="submit">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>