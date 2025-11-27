<?php

namespace App\Services;

use Config\Email as EmailConfig;

class EmailService
{
    protected $email;
    protected $config;

    public function __construct()
    {
        $this->email = \Config\Services::email();
        $this->config = new EmailConfig();

        // Load configuration from environment
        $this->config->fromEmail = env('email.fromEmail', 'noreply@casemanagementsystem.com');
        $this->config->fromName = env('email.fromName', 'Case Management System');
        $this->config->protocol = env('email.protocol', 'smtp');
        $this->config->SMTPHost = env('email.SMTPHost', 'smtp.gmail.com');
        $this->config->SMTPUser = env('email.SMTPUser', '');
        $this->config->SMTPPass = env('email.SMTPPass', '');
        $this->config->SMTPPort = (int)env('email.SMTPPort', 587);
        $this->config->SMTPCrypto = env('email.SMTPCrypto', 'tls');
        $this->config->mailType = env('email.mailType', 'html');
        $this->config->charset = env('email.charset', 'UTF-8');
        $this->config->newline = "\r\n"; // Explicitly set newline for RFC 822 compliance
        $this->config->CRLF = "\r\n";

        $this->email->initialize((array)$this->config);
    }

    public function sendWelcomeEmail($userData, $plainPassword)
    {
        try {
            $adminName = session()->get('user_name') ?? 'System Administrator';
            $systemName = 'Case Management System';
            $loginUrl = base_url('/login');

            $subject = "Welcome to {$systemName} - Your Account Has Been Created";
            $message = $this->getWelcomeEmailTemplate($userData, $plainPassword, $adminName, $systemName, $loginUrl);

            // For testing simpler content (uncomment if needed)
            /*
            $message = "
                <h1>Welcome to {$systemName}</h1>
                <p>Hello {$userData['full_name']},</p>
                <p>Email: {$userData['email']}</p>
                <p>Password: {$plainPassword}</p>
                <p>Login: <a href='{$loginUrl}'>Click here</a></p>
            ";
            */

            $this->email->clear();
            $this->email->setTo($userData['email']);
            $this->email->setFrom($this->config->fromEmail, $this->config->fromName);
            $this->email->setSubject($subject);
            $this->email->setMessage($message);

            if ($this->email->send()) {
                log_message('info', "Welcome email sent successfully to: " . $userData['email']);
                return [
                    'success' => true,
                    'message' => 'Email sent successfully'
                ];
            } else {
                $error = $this->email->printDebugger(['headers', 'subject', 'body']);
                log_message('error', 'Email sending failed: ' . $error);
                return [
                    'success' => false,
                    'message' => 'Failed to send email: Check logs for details',
                    'debug' => $error
                ];
            }
        } catch (\Exception $e) {
            $errorDetails = $e->getMessage() . ' (File: ' . $e->getFile() . ', Line: ' . $e->getLine() . ')';
            log_message('error', 'Email sending exception: ' . $errorDetails);
            return [
                'success' => false,
                'message' => 'Email sending failed: ' . $e->getMessage(),
                'debug' => $errorDetails
            ];
        }
    }

    private function getWelcomeEmailTemplate($userData, $plainPassword, $adminName, $systemName, $loginUrl)
    {
        $roleDisplay = ucfirst($userData['role']);
        $currentDate = date('F j, Y \a\t g:i A');

        return "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Welcome to {$systemName}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    background-color: #f5f5f5; 
                }
                .email-container { 
                    max-width: 600px; 
                    margin: 20px auto; 
                    background-color: #ffffff; 
                    border-radius: 10px; 
                    overflow: hidden; 
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1); 
                }
                .header { 
                    background: linear-gradient(135deg, #007bff, #0056b3); 
                    color: white; 
                    padding: 30px 20px; 
                    text-align: center; 
                }
                .header h1 { 
                    font-size: 28px; 
                    margin-bottom: 5px; 
                    font-weight: 600; 
                }
                .header p { 
                    font-size: 16px; 
                    opacity: 0.9; 
                }
                .content { 
                    padding: 40px 30px; 
                }
                .welcome-message { 
                    margin-bottom: 25px; 
                }
                .welcome-message h2 { 
                    color: #007bff; 
                    margin-bottom: 15px; 
                    font-size: 24px; 
                }
                .credentials-section { 
                    background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
                    border: 2px solid #007bff; 
                    border-radius: 10px; 
                    padding: 25px; 
                    margin: 25px 0; 
                }
                .credentials-title { 
                    color: #007bff; 
                    font-size: 18px; 
                    font-weight: 600; 
                    margin-bottom: 20px; 
                    display: flex; 
                    align-items: center; 
                }
                .credentials-title::before { 
                    content: '🔐'; 
                    margin-right: 10px; 
                    font-size: 20px; 
                }
                .credential-item { 
                    display: flex; 
                    justify-content: space-between; 
                    align-items: center; 
                    margin: 15px 0; 
                    padding: 10px 0; 
                    border-bottom: 1px solid #dee2e6; 
                }
                .credential-item:last-child { 
                    border-bottom: none; 
                }
                .credential-label { 
                    font-weight: 600; 
                    color: #495057; 
                    flex: 0 0 100px; 
                }
                .credential-value { 
                    background-color: #ffffff; 
                    padding: 8px 15px; 
                    border-radius: 5px; 
                    border: 1px solid #ced4da; 
                    font-family: 'Courier New', monospace; 
                    font-size: 14px; 
                    font-weight: 500; 
                    color: #212529; 
                    flex-grow: 1; 
                    margin-left: 15px; 
                }
                .warning-box { 
                    background: linear-gradient(135deg, #fff3cd, #ffeaa7); 
                    border: 2px solid #ffc107; 
                    border-radius: 8px; 
                    padding: 20px; 
                    margin: 25px 0; 
                }
                .warning-title { 
                    color: #856404; 
                    font-weight: 600; 
                    margin-bottom: 10px; 
                    display: flex; 
                    align-items: center; 
                }
                .warning-title::before { 
                    content: '⚠️'; 
                    margin-right: 10px; 
                }
                .warning-text { 
                    color: #856404; 
                    line-height: 1.5; 
                }
                .login-button { 
                    display: block; 
                    width: 200px; 
                    margin: 30px auto; 
                    background: linear-gradient(135deg, #007bff, #0056b3); 
                    color: white; 
                    text-decoration: none; 
                    padding: 15px 20px; 
                    border-radius: 8px; 
                    text-align: center; 
                    font-weight: 600; 
                    font-size: 16px; 
                    transition: all 0.3s ease; 
                }
                .login-button:hover { 
                    background: linear-gradient(135deg, #0056b3, #004085); 
                    transform: translateY(-2px); 
                    box-shadow: 0 4px 15px rgba(0,123,255,0.3); 
                }
                .steps-section { 
                    margin: 30px 0; 
                }
                .steps-title { 
                    color: #007bff; 
                    font-size: 18px; 
                    font-weight: 600; 
                    margin-bottom: 15px; 
                }
                .steps-list { 
                    padding-left: 0; 
                    list-style: none; 
                }
                .steps-list li { 
                    background: #f8f9fa; 
                    margin: 10px 0; 
                    padding: 12px 15px; 
                    border-radius: 6px; 
                    border-left: 4px solid #007bff; 
                    position: relative; 
                    padding-left: 45px; 
                }
                .steps-list li::before { 
                    content: counter(step-counter); 
                    counter-increment: step-counter; 
                    position: absolute; 
                    left: 15px; 
                    top: 12px; 
                    background: #007bff; 
                    color: white; 
                    width: 20px; 
                    height: 20px; 
                    border-radius: 50%; 
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                    font-size: 12px; 
                    font-weight: bold; 
                }
                .steps-list { 
                    counter-reset: step-counter; 
                }
                .footer { 
                    background-color: #f8f9fa; 
                    padding: 25px 30px; 
                    border-top: 1px solid #dee2e6; 
                    text-align: center; 
                }
                .footer-text { 
                    color: #6c757d; 
                    font-size: 14px; 
                    margin: 5px 0; 
                }
                .support-info { 
                    background: #e3f2fd; 
                    border: 1px solid #2196f3; 
                    border-radius: 8px; 
                    padding: 20px; 
                    margin: 25px 0; 
                    text-align: center; 
                }
                .support-title { 
                    color: #1976d2; 
                    font-weight: 600; 
                    margin-bottom: 10px; 
                }
                .support-text { 
                    color: #1565c0; 
                }
                @media (max-width: 600px) {
                    .email-container { 
                        margin: 10px; 
                        border-radius: 0; 
                    }
                    .content { 
                        padding: 20px 15px; 
                    }
                    .credential-item { 
                        flex-direction: column; 
                        align-items: flex-start; 
                    }
                    .credential-value { 
                        margin-left: 0; 
                        margin-top: 5px; 
                        width: 100%; 
                    }
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <h1>Welcome to {$systemName}</h1>
                    <p>Your account has been successfully created</p>
                </div>
                
                <div class='content'>
                    <div class='welcome-message'>
                        <h2>Hello, {$userData['full_name']}!</h2>
                        <p>Welcome to our Case Management System! Your account has been created by <strong>{$adminName}</strong> and you're now ready to access the system.</p>
                        <p>You have been assigned the role of <strong>{$roleDisplay}</strong> and have been assigned to the <strong>{$userData['region']}</strong> region.</p>
                    </div>

                    <div class='credentials-section'>
                        <div class='credentials-title'>Your Login Credentials</div>
                        <div class='credential-item'>
                            <span class='credential-label'>Email:</span>
                            <span class='credential-value'>{$userData['email']}</span>
                        </div>
                        <div class='credential-item'>
                            <span class='credential-label'>Password:</span>
                            <span class='credential-value'>{$plainPassword}</span>
                        </div>
                        <div class='credential-item'>
                            <span class='credential-label'>Username:</span>
                            <span class='credential-value'>{$userData['username']}</span>
                        </div>
                    </div>

                    <div class='warning-box'>
                        <div class='warning-title'>Important Security Notice</div>
                        <div class='warning-text'>
                            For your security, please change your password immediately after your first login. 
                            Keep your login credentials secure and never share them with anyone.
                        </div>
                    </div>

                    <a href='{$loginUrl}' class='login-button'>Login to System</a>

                    <div class='steps-section'>
                        <div class='steps-title'>Getting Started - Follow These Steps:</div>
                        <ol class='steps-list'>
                            <li>Click the 'Login to System' button above or visit: {$loginUrl}</li>
                            <li>Enter your email and the temporary password provided</li>
                            <li>Once logged in, go to your profile settings and change your password</li>
                            <li>Explore your dashboard and familiarize yourself with the available features</li>
                            <li>If you need help, contact your system administrator</li>
                        </ol>
                    </div>

                    <div class='support-info'>
                        <div class='support-title'>Need Help?</div>
                        <div class='support-text'>
                            If you have any questions or need assistance getting started, please contact your system administrator or IT support team.
                        </div>
                    </div>
                </div>

                <div class='footer'>
                    <p class='footer-text'><strong>Case Management System Team</strong></p>
                    <p class='footer-text'>This is an automated message. Please do not reply to this email.</p>
                    <p class='footer-text'>Email sent on: {$currentDate}</p>
                </div>
            </div>
        </body>
        </html>";
    }

    public function sendPasswordUpdateEmail($user)
    {
        try {
            $systemName = 'Case Management System';
            $loginUrl = base_url('/login');
            $currentDate = date('F j, Y \a\t g:i A');

            $subject = "Password Updated - {$systemName}";
            $message = $this->getPasswordUpdateEmailTemplate($user, $systemName, $loginUrl, $currentDate);

            $this->email->clear();
            $this->email->setTo($user['email']);
            $this->email->setFrom($this->config->fromEmail, $this->config->fromName);
            $this->email->setSubject($subject);
            $this->email->setMessage($message);

            if ($this->email->send()) {
                log_message('info', "Password update email sent successfully to: " . $user['email']);
                return [
                    'success' => true,
                    'message' => 'Email sent successfully'
                ];
            } else {
                $error = $this->email->printDebugger(['headers', 'subject', 'body']);
                log_message('error', 'Email sending failed: ' . $error);
                return [
                    'success' => false,
                    'message' => 'Failed to send email: Check logs for details',
                    'debug' => $error
                ];
            }
        } catch (\Exception $e) {
            $errorDetails = $e->getMessage() . ' (File: ' . $e->getFile() . ', Line: ' . $e->getLine() . ')';
            log_message('error', 'Email sending exception: ' . $errorDetails);
            return [
                'success' => false,
                'message' => 'Email sending failed: ' . $e->getMessage(),
                'debug' => $errorDetails
            ];
        }
    }

    private function getPasswordUpdateEmailTemplate($user, $systemName, $loginUrl, $currentDate)
    {
        $roleDisplay = ucfirst($user['role']);

        return "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Password Updated - {$systemName}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                    line-height: 1.6; 
                    color: #333; 
                    background-color: #f5f5f5; 
                }
                .email-container { 
                    max-width: 600px; 
                    margin: 20px auto; 
                    background-color: #ffffff; 
                    border-radius: 10px; 
                    overflow: hidden; 
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1); 
                }
                .header { 
                    background: linear-gradient(135deg, #007bff, #0056b3); 
                    color: white; 
                    padding: 30px 20px; 
                    text-align: center; 
                }
                .header h1 { 
                    font-size: 28px; 
                    margin-bottom: 5px; 
                    font-weight: 600; 
                }
                .header p { 
                    font-size: 16px; 
                    opacity: 0.9; 
                }
                .content { 
                    padding: 40px 30px; 
                }
                .message { 
                    margin-bottom: 25px; 
                }
                .message h2 { 
                    color: #007bff; 
                    margin-bottom: 15px; 
                    font-size: 24px; 
                }
                .info-section { 
                    background: linear-gradient(135deg, #f8f9fa, #e9ecef); 
                    border: 2px solid #007bff; 
                    border-radius: 10px; 
                    padding: 25px; 
                    margin: 25px 0; 
                }
                .info-title { 
                    color: #007bff; 
                    font-size: 18px; 
                    font-weight: 600; 
                    margin-bottom: 20px; 
                    display: flex; 
                    align-items: center; 
                }
                .info-title::before { 
                    content: '🔐'; 
                    margin-right: 10px; 
                    font-size: 20px; 
                }
                .info-item { 
                    display: flex; 
                    justify-content: space-between; 
                    align-items: center; 
                    margin: 15px 0; 
                    padding: 10px 0; 
                    border-bottom: 1px solid #dee2e6; 
                }
                .info-item:last-child { 
                    border-bottom: none; 
                }
                .info-label { 
                    font-weight: 600; 
                    color: #495057; 
                    flex: 0 0 100px; 
                }
                .info-value { 
                    background-color: #ffffff; 
                    padding: 8px 15px; 
                    border-radius: 5px; 
                    border: 1px solid #ced4da; 
                    font-family: 'Courier New', monospace; 
                    font-size: 14px; 
                    font-weight: 500; 
                    color: #212529; 
                    flex-grow: 1; 
                    margin-left: 15px; 
                }
                .warning-box { 
                    background: linear-gradient(135deg, #fff3cd, #ffeaa7); 
                    border: 2px solid #ffc107; 
                    border-radius: 8px; 
                    padding: 20px; 
                    margin: 25px 0; 
                }
                .warning-title { 
                    color: #856404; 
                    font-weight: 600; 
                    margin-bottom: 10px; 
                    display: flex; 
                    align-items: center; 
                }
                .warning-title::before { 
                    content: '⚠️'; 
                    margin-right: 10px; 
                }
                .warning-text { 
                    color: #856404; 
                    line-height: 1.5; 
                }
                .login-button { 
                    display: block; 
                    width: 200px; 
                    margin: 30px auto; 
                    background: linear-gradient(135deg, #007bff, #0056b3); 
                    color: white; 
                    text-decoration: none; 
                    padding: 15px 20px; 
                    border-radius: 8px; 
                    text-align: center; 
                    font-weight: 600; 
                    font-size: 16px; 
                    transition: all 0.3s ease; 
                }
                .login-button:hover { 
                    background: linear-gradient(135deg, #0056b3, #004085); 
                    transform: translateY(-2px); 
                    box-shadow: 0 4px 15px rgba(0,123,255,0.3); 
                }
                .support-info { 
                    background: #e3f2fd; 
                    border: 1px solid #2196f3; 
                    border-radius: 8px; 
                    padding: 20px; 
                    margin: 25px 0; 
                    text-align: center; 
                }
                .support-title { 
                    color: #1976d2; 
                    font-weight: 600; 
                    margin-bottom: 10px; 
                }
                .support-text { 
                    color: #1565c0; 
                }
                .footer { 
                    background-color: #f8f9fa; 
                    padding: 25px 30px; 
                    border-top: 1px solid #dee2e6; 
                    text-align: center; 
                }
                .footer-text { 
                    color: #6c757d; 
                    font-size: 14px; 
                    margin: 5px 0; 
                }
                @media (max-width: 600px) {
                    .email-container { 
                        margin: 10px; 
                        border-radius: 0; 
                    }
                    .content { 
                        padding: 20px 15px; 
                    }
                    .info-item { 
                        flex-direction: column; 
                        align-items: flex-start; 
                    }
                    .info-value { 
                        margin-left: 0; 
                        margin-top: 5px; 
                        width: 100%; 
                    }
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <h1>Password Updated</h1>
                    <p>Your password has been successfully updated</p>
                </div>
                
                <div class='content'>
                    <div class='message'>
                        <h2>Hello, {$user['full_name']}!</h2>
                        <p>Your password for the {$systemName} has been successfully updated on {$currentDate}.</p>
                        <p>If you did not initiate this change, please contact your system administrator or IT support team immediately.</p>
                    </div>

                    <div class='info-section'>
                        <div class='info-title'>Account Details</div>
                        <div class='info-item'>
                            <span class='info-label'>Email:</span>
                            <span class='info-value'>{$user['email']}</span>
                        </div>
                        <div class='info-item'>
                            <span class='info-label'>Username:</span>
                            <span class='info-value'>{$user['username']}</span>
                        </div>
                        <div class='info-item'>
                            <span class='info-label'>Role:</span>
                            <span class='info-value'>{$roleDisplay}</span>
                        </div>
                    </div>

                    <div class='warning-box'>
                        <div class='warning-title'>Security Notice</div>
                        <div class='warning-text'>
                            Ensure your account remains secure by keeping your login credentials confidential. 
                            If you suspect unauthorized access, change your password immediately and contact support.
                        </div>
                    </div>

                    <a href='{$loginUrl}' class='login-button'>Login to System</a>

                    <div class='support-info'>
                        <div class='support-title'>Need Help?</div>
                        <div class='support-text'>
                            If you have any questions or need assistance, please contact your system administrator or IT support team.
                        </div>
                    </div>
                </div>

                <div class='footer'>
                    <p class='footer-text'><strong>Case Management System Team</strong></p>
                    <p class='footer-text'>This is an automated message. Please do not reply to this email.</p>
                    <p class='footer-text'>Email sent on: {$currentDate}</p>
                </div>
            </div>
        </body>
        </html>";
    }
}