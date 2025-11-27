<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Case Findings: <?= esc($case['title'] ?? 'N/A'); ?> - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #696cff;
            --light-bg: #f5f5f9;
            --light-content-bg: #f5f5f9;
            --light-card-bg: #fff;
            --light-text: #566a7f;
            --light-text-muted: #a1acb8;
            --light-border: #e7e7e7;
            --light-shadow: rgba(0, 0, 0, 0.1);
            --light-table-bg: #fff;
            --dark-bg: #1a1d2e;
            --dark-content-bg: #1a1d2e;
            --dark-card-bg: #2a2e3f;
            --dark-text: #d1d4dc;
            --dark-text-muted: #6c757d;
            --dark-border: #3a3e4f;
            --dark-shadow: rgba(0, 0, 0, 0.3);
            --dark-table-bg: #2a2e3f;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        body.dark-mode {
            background-color: var(--dark-bg);
        }

        .content {
            padding: 20px;
            background-color: var(--light-content-bg);
            min-height: 100vh;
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

        body.dark-mode .table th, body.dark-mode .table td {
            color: var(--dark-text);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .table-striped tbody tr:hover {
            background-color: rgba(105, 108, 255, 0.1);
        }

        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
            overflow-x: auto;
        }

        .table-responsive::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: var(--light-bg);
        }

        body.dark-mode .table-responsive::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #5a4fd6;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #5a4fd6;
            border-color: #5a4fd6;
        }

        .btn-outline-success {
            color: #28a745;
            border-color: #28a745;
        }

        .btn-outline-success:hover {
            background-color: #28a745;
            color: #fff;
        }

        .theme-toggle {
            cursor: pointer;
            margin-right: 15px;
        }

        .findings-card {
            transition: transform 0.2s;
        }

        .findings-card:hover {
            transform: translateY(-5px);
        }

        @media (max-width: 768px) {
            .content {
                padding: 10px;
            }

            .table-responsive {
                max-height: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar for Theme Toggle -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="d-flex w-100 align-items-center justify-content-end">
                <div class="theme-toggle" id="themeToggle" title="Toggle Theme">
                    <i class="bi bi-moon-stars-fill" style="font-size: 1.2rem;"></i>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        <div class="container mt-4">
            <div class="card shadow">
                <div class="card-header text-white">
                    <h4 class="mb-0">Case Findings: <?= esc($case['title'] ?? 'N/A'); ?></h4>
                </div>
                <div class="card-body">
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

                    <!-- Case Details -->
                    <h5 class="mb-3">Case Details</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <tbody>
                                <tr>
                                    <th scope="row">Case ID</th>
                                    <td><?= esc($case['id'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">Title</th>
                                    <td><?= esc($case['title'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <th scope="row">Status</th>
                                    <td>
                                        <span class="badge <?= ($case['status'] ?? '') === 'Open' ? 'bg-warning' : (($case['status'] ?? '') === 'Closed' ? 'bg-success' : 'bg-danger'); ?>">
                                            <?= esc($case['status'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Date Created</th>
                                    <td><?= esc($case['created_at'] ?? 'N/A'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Findings -->
                    <h5 class="mt-4 mb-3">Findings</h5>
                    <?php if ($findingsData['type'] === 'text'): ?>
                        <div class="card findings-card">
                            <div class="card-body">
                                <h6 class="card-title">Text Findings</h6>
                                <p><strong>Finding Title:</strong> <?= esc($findingsData['finding_title'] ?? 'No title provided'); ?></p>
                                <?php if (($findingsData['description'] ?? 'Not provided') !== 'Not provided'): ?>
                                    <p><strong>Legacy Description:</strong> <?= nl2br(esc($findingsData['description'] ?? 'No description provided')); ?></p>
                                <?php endif; ?>
                                <p><strong>Detailed Description:</strong> <?= nl2br(esc($findingsData['detailed_description'] ?? 'No detailed description provided')); ?></p>
                                <p><strong>Incident Date:</strong> <?= esc($findingsData['incident_datetime'] ?? 'Not provided'); ?></p>
                                <p><strong>Location:</strong> <?= esc($findingsData['location'] ?? 'Not provided'); ?></p>
                                <p><strong>Witness Info:</strong> <?= esc($findingsData['witness_info'] ?? 'Not provided'); ?></p>
                                <p><strong>Evidence:</strong> <?= esc($findingsData['evidence'] ?? 'Not provided'); ?></p>
                                <p><strong>Recommendations:</strong> <?= esc($findingsData['recommendations'] ?? 'Not provided'); ?></p>
                                <p><strong>Conclusions:</strong> <?= esc($findingsData['conclusions'] ?? 'Not provided'); ?></p>
                                <p><strong>Last Updated:</strong> <?= esc($findingsData['updated_at'] ?? 'Not provided'); ?></p>
                            </div>
                        </div>
                    <?php elseif ($findingsData['type'] === 'file'): ?>
                        <div class="card findings-card">
                            <div class="card-body">
                                <h6 class="card-title">File Findings</h6>
                                <p>
                                    <strong>Document:</strong>
                                    <a href="<?= base_url($findingsData['path'] ?? ''); ?>" class="btn btn-sm btn-outline-success" download>
                                        <i class="bi bi-download"></i> Download Findings Document
                                    </a>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <?= esc($findingsData['message'] ?? 'No findings available.'); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Back to Dashboard Button -->
                    <?php
                    $dashboardUrl = match (session()->get('user_role')) {
                        'admin' => 'admin_dashboard',
                        'regionadmin' => 'regionadmin_dashboard',
                        'client' => 'client_dashboard',
                        'staff' => 'dashboard',
                        default => 'dashboard',
                    };
                    ?>
                    <a href="<?= base_url($dashboardUrl); ?>" class="btn btn-primary mt-3">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script>
        // Theme Toggle
        function toggleTheme() {
            const body = document.body;
            const themeToggle = document.getElementById('themeToggle');
            const isDarkMode = body.classList.toggle('dark-mode');
            themeToggle.innerHTML = isDarkMode ? '<i class="bi bi-sun-fill" style="font-size: 1.2rem;"></i>' : '<i class="bi bi-moon-stars-fill" style="font-size: 1.2rem;"></i>';
            localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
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

        // DOM Loaded
        document.addEventListener('DOMContentLoaded', function () {
            initializeTheme();
            document.getElementById('themeToggle').addEventListener('click', toggleTheme);
        });
    </script>
</body>
</html>