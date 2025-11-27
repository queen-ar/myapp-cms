<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'User Details') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fa; /* Light gray background */
            font-family: 'Arial', sans-serif;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #007bff; /* Blue color for the header */
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .table {
            background-color: #ffffff; /* White background for the table */
            border-radius: 5px;
        }
        .table th {
            background-color: transparent; /* No background for table headers */
            color: #007bff; /* Blue text for headers */
            text-align: left; /* Align headers to the left */
        }
        .table td {
            text-align: left; /* Align data to the left */
        }
        .table tbody tr:hover {
            background-color: #e9ecef; /* Light gray on hover */
        }
        .btn-back {
            background-color: #007bff; /* Blue */
            color: white;
            border-radius: 5px;
        }
        .btn-back:hover {
            background-color: #0056b3; /* Darker blue */
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-center text-primary">User Details</h1>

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

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-center">User Information</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Full Name</th>
                            <td><?= esc($user['full_name'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= esc($user['email'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Username</th>
                            <td><?= esc($user['username'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td><?= esc($user['role'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><?= esc($user['status'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?= esc($user['phone'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Region</th>
                            <td><?= esc($user['region'] ?? 'N/A'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="<?= base_url('admin_dashboard'); ?>" class="btn btn-back">Back to Dashboard</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>