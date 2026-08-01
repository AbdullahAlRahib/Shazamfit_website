<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #0d0d0d; color: #f0f0f0; margin: 0; padding: 0; }
        .container { max-width: 500px; margin: 40px auto; background: #111; border: 1px solid #1a1a1a; border-radius: 8px; overflow: hidden; }
        .header { background: #000; padding: 24px 32px; border-bottom: 3px solid #E8000D; }
        .header h1 { font-size: 1.6rem; margin: 0; color: #E8000D; letter-spacing: 2px; font-weight: 900; }
        .header span { color: #fff; }
        .body { padding: 32px; }
        .otp-box { background: #000; border: 2px solid #E8000D; border-radius: 8px; padding: 20px; text-align: center; margin: 24px 0; }
        .otp-code { font-size: 2.5rem; font-weight: 900; letter-spacing: 12px; color: #E8000D; }
        .footer { background: #000; padding: 16px 32px; text-align: center; font-size: 0.78rem; color: #555; border-top: 1px solid #1a1a1a; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>SHAZAM <span>FIT</span></h1>
    </div>
    <div class="body">
        <p>Hi <strong>{{ $name }}</strong>,</p>
        <p>Thank you for creating an account. Please use the following OTP to verify your email address:</p>
        <div class="otp-box">
            <div class="otp-code">{{ $otp }}</div>
        </div>
        <p style="color:#888; font-size:.88rem;">This code is valid for <strong style="color:#fff">10 minutes</strong>. Do not share this code with anyone.</p>
        <p style="color:#888; font-size:.88rem;">If you didn't request this, you can safely ignore this email.</p>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} Shazam Fit. All rights reserved.
    </div>
</div>
</body>
</html>
