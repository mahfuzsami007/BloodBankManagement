<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to Bloodly!</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fafafa; padding: 40px; color: #333; }
        .container { max-width: 600px; margin: auto; background: #fff; border-radius: 8px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #b30000; }
        .btn {
            display: inline-block;
            background: #b30000;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, {{ $user->name }}!</h1>
        <p>Thank you for joining <strong>Bloodly</strong> — your trusted blood bank management platform.</p>
        <p>Please verify your email address to activate your account and start using our services.</p>
        <a href="{{ $verifyUrl }}" class="btn">Verify My Email</a>
        <p>If you did not create this account, please ignore this message.</p>
        <p style="margin-top: 40px; font-size: 12px; color: #888;">© {{ date('Y') }} Bloodly — All Rights Reserved.</p>
    </div>
</body>
</html>
