<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Oréon Living Verification Code</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #FBF6F1; color: #1C1917; padding: 32px 16px;">
    <div style="max-width: 520px; margin: 0 auto; background: #FFFFFF; border: 1px solid #ECE4DC; border-radius: 6px; padding: 32px; text-align: center;">
        <h2 style="font-family: Georgia, serif; letter-spacing: 0.06em; margin: 0 0 8px; color: #1C1917;">ORÉON LIVING</h2>
        <p style="font-size: 12px; letter-spacing: 0.2em; color: #8D725B; margin: 0 0 24px; text-transform: uppercase;">Soil &middot; Craft &middot; Form</p>

        <p style="font-size: 15px; line-height: 1.6; color: #373737; margin: 0 0 20px;">
            Use the one-time verification code below to verify your email address and proceed with your checkout:
        </p>

        <div style="display: inline-block; background: #F7F2EC; border: 1px dashed #8D725B; border-radius: 6px; padding: 14px 28px; font-size: 28px; font-weight: 700; letter-spacing: 0.3em; color: #1C1917; margin-bottom: 20px;">
            {{ $otpCode }}
        </div>

        <p style="font-size: 13px; color: #78716C; line-height: 1.5; margin: 0;">
            This code expires in {{ $expiryMinutes }} minutes. If you did not request this verification, you can safely ignore this email.
        </p>
    </div>
</body>
</html>

