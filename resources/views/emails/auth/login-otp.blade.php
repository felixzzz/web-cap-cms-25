@php
  $tz = config('otp.timezone', 'Asia/Jakarta');
  $tzLabel = $tz === 'Asia/Jakarta' ? 'WIB' : $tz;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Sign-In OTP</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background-color:#ffffff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;">
          <tr>
            <td style="background-color:#152c5b;padding:24px 28px;">
              <div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;color:#cbd5e1;margin-bottom:6px;">
                {{ config('app.name') }}
              </div>
              <div style="font-size:20px;font-weight:bold;color:#ffffff;">
                Admin Sign-In OTP Code
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:14px;line-height:1.6;">
                Hello <strong>{{ $user->name ?? $user->email }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#374151;">
                We received a request to sign in to the <strong>{{ config('app.name') }}</strong> Admin Panel using your account. Enter the following code on the verification page to continue:
              </p>

              <div style="margin:24px 0;padding:18px;text-align:center;background-color:#f8fafc;border:1px dashed #94a3b8;border-radius:6px;">
                <span style="font-size:32px;font-weight:bold;letter-spacing:8px;color:#152c5b;">{{ $code }}</span>
              </div>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:13px;color:#374151;border-collapse:collapse;margin-bottom:20px;">
                <tr>
                  <td style="padding:6px 0;color:#6b7280;width:140px;">System</td>
                  <td style="padding:6px 0;font-weight:600;">{{ config('app.name') }}</td>
                </tr>
                <tr>
                  <td style="padding:6px 0;color:#6b7280;">Account</td>
                  <td style="padding:6px 0;">{{ $user->email }}</td>
                </tr>
                <tr>
                  <td style="padding:6px 0;color:#6b7280;">Requested at</td>
                  <td style="padding:6px 0;">{{ $requestedAt->copy()->setTimezone($tz)->format('d F Y H:i') }} {{ $tzLabel }}</td>
                </tr>
                <tr>
                  <td style="padding:6px 0;color:#6b7280;">Valid until</td>
                  <td style="padding:6px 0;">{{ $expiresAt->copy()->setTimezone($tz)->format('d F Y H:i') }} {{ $tzLabel }} ({{ $ttlMinutes }} minutes)</td>
                </tr>
                <tr>
                  <td style="padding:6px 0;color:#6b7280;">Codes Sent</td>
                  <td style="padding:6px 0;">{{ $deliveryNumber }} of {{ $maxCodes }}</td>
                </tr>
              </table>

              <div style="background-color:#fff7ed;border-left:4px solid #f59e0b;padding:12px 16px;font-size:12px;line-height:1.5;color:#78350f;margin-bottom:20px;">
                <strong>Important:</strong> Keep this code private and do not share it with anyone. The code can only be used once. Your account will be temporarily locked for {{ $lockMinutes }} minutes if an incorrect code is entered {{ $maxAttempts }} times.
              </div>

              <p style="margin:0;font-size:12px;line-height:1.6;color:#6b7280;">
                If you did not try to sign in, do not use this code. Please reset your password immediately and contact your CMS administrator.
              </p>
            </td>
          </tr>
          <tr>
            <td style="background-color:#f9fafb;padding:16px 28px;border-top:1px solid #e5e7eb;font-size:11px;color:#9ca3af;">
              This email was sent automatically by {{ config('app.name') }}. Please do not reply to this email.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
