<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Password Reset</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
            background: #fff;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 35px;
            text-decoration: none;
            border-radius: 50px;
            margin: 20px 0;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 14px;
        }
        .link-box {
            background: #f0f0f0;
            padding: 12px;
            word-break: break-all;
            font-size: 12px;
            border-radius: 5px;
            margin: 15px 0;
            font-family: monospace;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #eee;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Password Reset Request</h1>
            <p>Frozen Creamery Admin Panel</p>
        </div>
        
        <div class="content">
            <p style="font-size: 16px;">Hello <strong>Admin</strong>,</p>
            
            <p>We received a request to reset the password for your administrator account. Click the button below to create a new password:</p>
            
            <div style="text-align: center;">
                <a href="{{ url('/admin/reset-password/' . $token . '?email=' . $email) }}" class="button">
                    Reset My Password
                </a>
            </div>
            
            <div class="warning-box">
                <strong>⚠️ Important Note:</strong><br>
                This password reset link will expire in <strong>60 minutes</strong> for security reasons.<br>
                If you didn't request this password reset, please ignore this email. Your password will remain unchanged.
            </div>
            
            <p><strong>🔗 Alternative Method:</strong><br>
            If the button doesn't work, copy and paste this link into your browser:</p>
            
            <div class="link-box">
                {{ url('/admin/reset-password/' . $token . '?email=' . $email) }}
            </div>
            
            <p style="margin-top: 30px;">
                Best regards,<br>
                <strong>Frozen Creamery Admin Team</strong>
            </p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Frozen Creamery. All rights reserved.</p>
            <p>This is an automated message, please do not reply to this email.</p>
            <p><a href="{{ url('/') }}">Visit our website</a></p>
        </div>
    </div>
</body>
</html>