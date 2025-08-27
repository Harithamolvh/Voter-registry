<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .welcome-message {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        .verify-button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .highlight {
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Welcome to {{ config('app.name') }}!</h1>
    </div>
    
    <div class="content">
        <div class="welcome-message">
            <h2>Hello <span class="highlight">{{ $user->name }}</span>!</h2>
            <p>We're thrilled to have you join our community! Your account has been successfully created, and you're just one step away from accessing all our amazing features.</p>
            
            <p>Here's what you can expect:</p>
            <ul>
                <li>✨ Access to premium features</li>
                <li>🔔 Personalized notifications</li>
                <li>🚀 Latest updates and news</li>
                <li>💬 Community support</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <p><strong>To get started, please verify your email address:</strong></p>
            <a href="{{ $verificationUrl }}" class="verify-button">
                Verify Email Address
            </a>
        </div>

        <div style="background: white; padding: 15px; border-radius: 8px; margin-top: 20px;">
            <p><small><strong>Security Note:</strong> This verification link will expire in 60 minutes for your security.</small></p>
            <p><small>If the button doesn't work, copy and paste this link into your browser:</small></p>
            <p><small style="word-break: break-all; color: #666;">{{ $verificationUrl }}</small></p>
        </div>

        <div class="footer">
            <p>If you didn't create this account, please ignore this email.</p>
            <p>Need help? Contact our support team at <a href="mailto:support@{{ request()->getHost() }}">support@{{ request()->getHost() }}</a></p>
        </div>
    </div>
</body>
</html>