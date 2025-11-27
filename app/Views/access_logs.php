<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?> - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
            font-family: 'Nunito', sans-serif;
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

        .pagination .page-link {
            color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
        }

        .pagination .page-link:hover {
            background-color: rgba(105, 108, 255, 0.1);
            color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #5a4fd6;
            border-color: #5a4fd6;
        }

        .input-group .form-control {
            border-color: var(--light-border);
        }

        body.dark-mode .input-group .form-control {
            border-color: var(--dark-border);
            background-color: var(--dark-card-bg);
            color: var(--dark-text);
        }

        body.dark-mode .input-group .form-control::placeholder {
            color: var(--dark-text-muted);
        }

        .theme-toggle {
            cursor: pointer;
            margin-right: 15px;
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
                <!-- Theme Toggle -->
                <div class="theme-toggle" id="themeToggle" title="Toggle Theme">
                    <i class="bi bi-moon-stars-fill" style="font-size: 1.2rem;"></i>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content">
        <div class="container mt-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><?= esc($title); ?></h4>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form method="GET" action="<?= site_url('access_log'); ?>" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search by username or IP address" aria-label="Search" value="<?= esc($search ?? ''); ?>">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </div>
                    </form>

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

                    <!-- Logs Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Username</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">IP Address</th>
                                    <th scope="col">Device Info</th>
                                    <th scope="col">Login Time</th>
                                    <th scope="col">Logout Time</th>
                                    <th scope="col">Activity Time</th>
                                    <th scope="col">Activity Type</th>
                                    <th scope="col">Activity Description</th>
                                    <th scope="col">Session ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($logs)): ?>
                                    <tr>
                                        <td colspan="11" class="text-center">No logs available.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td><?= esc($log['id']); ?></td>
                                            <td><?= esc($log['username']); ?></td>
                                            <td><?= esc($log['role']); ?></td>
                                            <td><?= esc($log['ip_address']); ?></td>
                                            <td><?= esc($log['device_info']); ?></td>
                                            <td><?= esc($log['login_time']); ?></td>
                                            <td><?= esc($log['logout_time']); ?></td>
                                            <td><?= esc($log['activity_time']); ?></td>
                                            <td><?= esc($log['activity_type']); ?></td>
                                            <td><?= esc($log['activity_desc']); ?></td>
                                            <td><?= esc($log['session_id']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination">
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item <?= ($current_page == 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="<?= ($current_page > 1) ? site_url('access_log/' . ($current_page - 1)) : '#'; ?>" tabindex="-1">Previous</a>
                                    </li>
                                    <li class="page-item disabled">
                                        <span class="page-link"><?= (($current_page - 1) * $per_page + 1) . '-' . min($current_page * $per_page, $total_logs); ?> of <?= $total_logs; ?></span>
                                    </li>
                                    <li class="page-item <?= ($current_page == $total_pages) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="<?= ($current_page < $total_pages) ? site_url('access_log/' . ($current_page + 1)) : '#'; ?>">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    </div>

                    <!-- Back to Dashboard Button -->
                    <a href="<?= base_url('admin_dashboard'); ?>" class="btn btn-primary mt-3">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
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