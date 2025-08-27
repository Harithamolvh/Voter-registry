<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email Verification - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            max-width: 500px;
            text-align: center;
        }
        .icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .resend-btn {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">📧</div>
        <h2>Check Your Email</h2>
        <p>We've sent a verification link to <strong>{{ auth()->user()->email }}</strong></p>
        <p>Please click the link in the email to verify your account and complete your registration.</p>
        
        @if (session('message'))
            <div style="color: green; margin: 15px 0;">
                {{ session('message') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="resend-btn">
                Resend Verification Email
            </button>
        </form>

        <p style="margin-top: 30px; font-size: 14px; color: #666;">
            Didn't receive the email? Check your spam folder or 
            <a href="{{ route('verification.send') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                request a new one
            </a>
        </p>
    </div>
</body>
</html>
