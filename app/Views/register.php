<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register New User - Case Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-wrapper {
            margin-top: 50px;
        }
        .generated-credentials {
            background-color: #e9ecef;
            border: 2px dashed #6c757d;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            display: none;
        }
        .credential-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .credential-label {
            font-weight: bold;
            width: 80px;
            margin-right: 10px;
        }
        .credential-value {
            flex-grow: 1;
            font-family: monospace;
            background: white;
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        .copy-btn {
            margin-left: 10px;
            padding: 2px 8px;
            font-size: 12px;
        }
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }
        .alert-info {
            border-left: 4px solid #0dcaf0;
        }
    </style>
</head>
<body>

<div class="container form-wrapper">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Register New User</h5>
                    <small>Admin Dashboard - User Registration</small>
                </div>
                <div class="card-body">

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Registration Process:</strong> A secure password will be automatically generated and sent to the user's email along with their login credentials.
                    </div>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('register') ?>" method="post" id="registrationForm">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" name="full_name" id="full_name" class="form-control" placeholder="Enter full name" value="<?= old('full_name') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" value="<?= old('username') ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Enter email address" value="<?= old('email') ?>" required>
                                <div class="form-text">Login credentials will be sent to this email</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number" value="<?= old('phone') ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="region" class="form-label">Region</label>
                                <input type="text" name="region" id="region" class="form-control" placeholder="Enter region" value="<?= old('region') ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="role" class="form-label">User Role</label>
                                <select name="role" id="role" class="form-select" required>
                                    <option value="">Select Role</option>
                                    <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="staff" <?= old('role') === 'staff' ? 'selected' : '' ?>>Staff</option>
                                    <option value="client" <?= old('role') === 'client' ? 'selected' : '' ?>>Client</option>
                                    <option value="regionadmin" <?= old('role') === 'regionadmin' ? 'selected' : '' ?>>Region Admin</option>
                                </select>
                            </div>
                        </div>

                        <!-- Hidden field for auto-generated password -->
                        <input type="hidden" name="password" id="generatedPassword">
                        <input type="hidden" name="send_email" value="1">

                        <!-- Password Generation Section -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label">Password Generation</label>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="generatePasswordBtn">
                                    <i class="fas fa-key me-1"></i>Generate Secure Password
                                </button>
                            </div>
                            <div class="generated-credentials" id="credentialsDisplay">
                                <h6 class="mb-3"><i class="fas fa-shield-alt me-2"></i>Generated Login Credentials</h6>
                                
                                <div class="credential-item">
                                    <span class="credential-label">Email:</span>
                                    <span class="credential-value" id="displayEmail">-</span>
                                    <button type="button" class="btn btn-outline-primary copy-btn" onclick="copyToClipboard('displayEmail')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                
                                <div class="credential-item">
                                    <span class="credential-label">Password:</span>
                                    <span class="credential-value" id="displayPassword">-</span>
                                    <button type="button" class="btn btn-outline-primary copy-btn" onclick="copyToClipboard('displayPassword')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                                
                                <div class="password-strength" id="passwordStrength"></div>
                                
                                <div class="alert alert-warning mt-3 mb-0">
                                    <i class="fas fa-envelope me-2"></i>
                                    <strong>Note:</strong> These credentials will be automatically sent to the user's email address upon successful registration.
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="fas fa-user-plus me-2"></i>Register User & Send Credentials
                            </button>
                            <a href="<?= base_url('admin_dashboard') ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Password generation function
    function generateSecurePassword(length = 12) {
        const lowercase = 'abcdefghijklmnopqrstuvwxyz';
        const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const numbers = '0123456789';
        const symbols = '!@#$%^&*()_+-=[]{}|;:,.<>?';
        
        const allChars = lowercase + uppercase + numbers + symbols;
        let password = '';
        
        // Ensure at least one character from each category
        password += lowercase[Math.floor(Math.random() * lowercase.length)];
        password += uppercase[Math.floor(Math.random() * uppercase.length)];
        password += numbers[Math.floor(Math.random() * numbers.length)];
        password += symbols[Math.floor(Math.random() * symbols.length)];
        
        // Fill the rest randomly
        for (let i = 4; i < length; i++) {
            password += allChars[Math.floor(Math.random() * allChars.length)];
        }
        
        // Shuffle the password
        return password.split('').sort(() => Math.random() - 0.5).join('');
    }

    // Check password strength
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

    // Copy to clipboard function
    function copyToClipboard(elementId) {
        const element = document.getElementById(elementId);
        const text = element.textContent;
        
        navigator.clipboard.writeText(text).then(() => {
            // Show temporary feedback
            const originalText = element.textContent;
            element.textContent = 'Copied!';
            element.style.color = '#28a745';
            
            setTimeout(() => {
                element.textContent = originalText;
                element.style.color = '';
            }, 1000);
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }

    // Generate password button click handler
    document.getElementById('generatePasswordBtn').addEventListener('click', function() {
        const email = document.getElementById('email').value;
        
        if (!email) {
            alert('Please enter an email address first.');
            document.getElementById('email').focus();
            return;
        }
        
        const password = generateSecurePassword(12);
        const strength = checkPasswordStrength(password);
        
        // Update hidden field
        document.getElementById('generatedPassword').value = password;
        
        // Update display
        document.getElementById('displayEmail').textContent = email;
        document.getElementById('displayPassword').textContent = password;
        document.getElementById('passwordStrength').innerHTML = 
            `<span class="${strength.color}">Password Strength: ${strength.level} (${strength.score}/6)</span>`;
        
        // Show credentials display
        document.getElementById('credentialsDisplay').style.display = 'block';
        
        // Enable submit button
        document.getElementById('submitBtn').disabled = false;
        
        // Update button text
        this.innerHTML = '<i class="fas fa-sync-alt me-1"></i>Regenerate Password';
    });

    // Update email display when email field changes
    document.getElementById('email').addEventListener('input', function() {
        const email = this.value;
        const displayEmail = document.getElementById('displayEmail');
        
        if (displayEmail.textContent !== '-') {
            displayEmail.textContent = email;
        }
    });

    // Form validation
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
        const password = document.getElementById('generatedPassword').value;
        
        if (!password) {
            e.preventDefault();
            alert('Please generate a password before submitting the form.');
            document.getElementById('generatePasswordBtn').focus();
            return false;
        }
    });
</script>
</body>
</html>