@php
  $tz = config('otp.timezone', 'Asia/Jakarta');
  $tzLabel = $tz === 'Asia/Jakarta' ? 'WIB' : $tz;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Security Alert: Account Temporarily Locked</title>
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
                Security Alert: Account Temporarily Locked
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px;font-size:14px;line-height:1.6;">
                Hello <strong>{{ $user->name ?? $user->email }}</strong>,
              </p>
              <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#374151;">
                We temporarily locked your account for the <strong>{{ config('app.name') }}</strong> admin panel due to: <strong>{{ $reason }}</strong>.
              </p>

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
                  <td style="padding:6px 0;color:#6b7280;">Event Time</td>
                  <td style="padding:6px 0;">{{ $eventTime->copy()->setTimezone($tz)->format('d F Y H:i') }} {{ $tzLabel }}</td>
                </tr>
                <tr>
                  <td style="padding:6px 0;color:#6b7280;">Locked Until</td>
                  <td style="padding:6px 0;font-weight:600;color:#dc2626;">{{ $lockedUntil->copy()->setTimezone($tz)->format('d F Y H:i') }} {{ $tzLabel }}</td>
                </tr>
              </table>

              <div style="background-color:#fef2f2;border-left:4px solid #dc2626;padding:12px 16px;font-size:12px;line-height:1.5;color:#7f1d1d;margin-bottom:16px;">
                <strong>Do you recognize this activity?</strong> If you do not recognize it, select "Forgot Password?" on the sign-in page to reset your password and contact your CMS administrator.
              </div>

              <p style="margin:0;font-size:12px;line-height:1.6;color:#6b7280;">
                You can try again after the lock expires or reset your password via Forgot Password to unlock your account sooner.
              </p>
            </td>
          </tr>
          <tr>
            <td style="background-color:#f9fafb;padding:16px 28px;border-top:1px solid #e5e7eb;font-size:11px;color:#9ca3af;">
              This is an automated message from {{ config('app.name') }}. Please do not reply to this email.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
