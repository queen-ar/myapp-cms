<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-wrapper {
            margin-top: 100px;
        }
        .header-title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
        }
        .footer-text {
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
        }
        .security-note {
            font-size: 12px;
            color: gray;
            text-align: center;
            margin-top: 10px;
        }
        .card {
            border-radius: 15px;
        }
        .btn-success {
            background-color: #28a745;
            border: none;
        }
    </style>
</head>
<body>

<div class="container form-wrapper">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-success text-white text-center rounded-top">
                    <h5 class="mb-0">Case Management System</h5>
                </div>
                <div class="card-body">
                    <div class="header-title">Welcome to the Case Management Portal</div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('/login') ?>" method="post">
                        <?= csrf_field() ?> <!-- CSRF protection token -->

                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Login</button>
                        </div>
                    </form>

                    <div class="security-note">Your credentials are encrypted and secure.</div>
                </div>
                <div class="card-footer text-center py-2 footer-text">
                    <small><a href="mailto:ng oedominic@gmail.com">Need help? Contact support at ngoedominic@gmail.com</a></small>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>