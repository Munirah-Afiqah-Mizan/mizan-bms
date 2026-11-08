<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
        .container { max-width:600px; margin:40px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        .header { background:#1B2B4B; padding:30px; text-align:center; }
        .header h1 { color:#fff; margin:0; font-size:24px; }
        .header p { color:#C4922A; margin:5px 0 0; font-size:14px; }
        .body { padding:35px; }
        .body h2 { color:#1B2B4B; margin-top:0; }
        .credentials { background:#f8f9fa; border-left:4px solid #C4922A; padding:20px; border-radius:4px; margin:20px 0; }
        .credentials p { margin:8px 0; font-size:15px; }
        .credentials strong { color:#1B2B4B; display:inline-block; width:80px; }
        .btn { display:inline-block; background:#1B2B4B; color:#fff; padding:12px 30px; border-radius:5px; text-decoration:none; margin-top:20px; font-size:14px; }
        .warning { background:#fff8e1; border:1px solid #ffe082; padding:15px; border-radius:4px; margin-top:20px; font-size:13px; color:#795548; }
        .footer { background:#f8f9fa; padding:20px; text-align:center; font-size:12px; color:#999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Mizan BMS</h1>
            <p>Business Management System</p>
        </div>
        <div class="body">
            <h2>Welcome, {{ $clientName }}! 👋</h2>
            <p>Your account has been created by our admin team. Here are your login credentials:</p>

            <div class="credentials">
                <p><strong>Email:</strong> {{ $clientEmail }}</p>
                <p><strong>Password:</strong> {{ $temporaryPassword }}</p>
            </div>

            <p>Please login and complete your profile setup on first login.</p>

            <a href="{{ url('/client/login') }}" class="btn">Login to Mizan BMS</a>

            <div class="warning">
                ⚠️ <strong>Important:</strong> This is a temporary password. You will be asked to set a new password when you first log in. Please keep your credentials safe and do not share them with anyone.
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Mizan BMS. All rights reserved.<br>
            If you did not expect this email, please ignore it.
        </div>
    </div>
</body>
</html>