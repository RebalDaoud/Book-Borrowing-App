<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Verification Code</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.7;">
    <p>Hello from the Lumen team,</p>
    <p>Your verification code for resetting your password is:</p>
    <h2 style="letter-spacing: 6px;">{{ $code }}</h2>
    <p>This code is valid for {{ $expiresInMinutes }} minutes and for one-time use only.</p>
    <p>If you did not request this code, you can ignore the message.</p>
</body>
</html>