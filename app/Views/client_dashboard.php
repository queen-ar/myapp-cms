<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Dashboard - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background-color: #28a745;
        }
        .card-body {
            background-color: #ffffff;
        }
        .role-section {
            margin-top: 20px; 
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h4, h5, h6 {
            color: #343a40;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .table {
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .badge {
            font-size: 0.9em;
        }
        footer {
            margin-top: 30px;
            text-align: center;
            color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <!-- Dashboard Section -->
    <div class="card shadow">
        <div class="card-header text-white">
            <h4 class="mb-0">Client Dashboard</h4>
        </div>
        <div class="card-body">
<h5>Welcome, <?= session()->get('user_name'); ?>!</h5>

            <p>Your role: <strong>Client</strong></p>
            <p>You are successfully logged in.</p>

            <div class="role-section">
                <h6>Summary of Active/Open Cases</h6>
                <ul>
                    <li>Case ID: 12345 - Status: In Progress - Last Updated: 2023-05-20</li>
                    <li>Case ID: 12346 - Status: Pending - Last Updated: 2023-05-18</li>
                </ul>
            </div>

            <div class="role-section">
                <h6>Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#submitCaseModal">Submit New Case</a></li>
                    <li><a href="#" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#myCasesModal">My Cases</a></li>
                    <li><a href="#" class="btn btn-info">Provide Feedback</a></li>
                    <li><a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#updateProfileModal">Update Profile</a></li>
                </ul>
            </div>

            <a href="<?= base_url('logout') ?>" class="btn btn-danger mt-3">Logout</a>
        </div>
    </div>

    <!-- Submit New Case Modal -->
    <div class="modal fade" id="submitCaseModal" tabindex="-1" aria-labelledby="submitCaseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="submitCaseModalLabel">Submit New Case</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('cases/submit') ?>" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="caseTitle" class="form-label">Case Title</label>
                            <input type="text" class="form-control" id="caseTitle" name="caseTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description/Problem</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category (optional)</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Select Category</option>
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
                            <label for="fileUpload" class="form-label">File Upload (optional)</label>
                            <input type="file" class="form-control" id="fileUpload" name="fileUpload">
                        </div>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- My Cases Modal -->
    <div class="modal fade" id="myCasesModal" tabindex="-1" aria-labelledby="myCasesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myCasesModalLabel">My Cases</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Case ID</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Assigned Staff</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cases as $case): ?>
                            <tr>
                                <td><?= $case['id']; ?></td>
                                <td><?= $case['title']; ?></td>
                                <td><span class="badge <?= $case['status'] == 'Pending' ? 'bg-secondary' : 'bg-warning'; ?>">
                                    <?= $case['status']; ?></span></td>
                                <td><?= $case['assigned_to'] ? $case['assigned_to'] : 'Not Assigned'; ?></td>
                                <td><?= $case['updated_at']; ?></td>
                                <td><a href="#case-details" class="btn btn-info">View Details</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Profile Modal -->
    <div class="modal fade" id="updateProfileModal" tabindex="-1" aria-labelledby="updateProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateProfileModalLabel">Update Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('profile/update') ?>" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Change Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <button type="submit" class="btn btn-success">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2023 Case Management System</p>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>