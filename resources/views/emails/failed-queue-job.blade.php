<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Job Failed</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f3f4f6;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f3f4f6;">
        <tr>
            <td style="padding: 40px 20px;">
                <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);">
                    <!-- Header -->
                    <tr>
                        <td style="padding: 30px 40px; border-bottom: 1px solid #e5e7eb;">
                            <h1 style="margin: 0; color: #dc2626; font-size: 24px; font-weight: 600;">Queue Job Failed</h1>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px 40px;">
                            <p style="margin: 0 0 20px; color: #374151; font-size: 15px; line-height: 1.6;">
                                Hello Admin,
                            </p>
                            <p style="margin: 0 0 20px; color: #374151; font-size: 15px; line-height: 1.6;">
                                A queue job has failed and will not be retried.
                            </p>

                            <!-- Job Details -->
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border-radius: 6px; border: 1px solid #e5e7eb; margin-bottom: 20px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 10px; color: #6b7280; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Job Details</p>
                                        <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                                    <span style="color: #6b7280; font-size: 14px;">Job Name:</span>
                                                    <span style="color: #111827; font-size: 14px; font-weight: 500; margin-left: 10px;">{{ $jobName }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                                    <span style="color: #6b7280; font-size: 14px;">Queue:</span>
                                                    <span style="color: #111827; font-size: 14px; font-weight: 500; margin-left: 10px;">{{ $queueName }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                                    <span style="color: #6b7280; font-size: 14px;">Connection:</span>
                                                    <span style="color: #111827; font-size: 14px; font-weight: 500; margin-left: 10px;">{{ $connectionName }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                                    <span style="color: #6b7280; font-size: 14px;">Exception:</span>
                                                    <span style="color: #dc2626; font-size: 14px; font-weight: 600; margin-left: 10px;">{{ $exceptionClass }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                                    <span style="color: #6b7280; font-size: 14px;">Message:</span>
                                                    <span style="color: #111827; font-size: 14px; font-weight: 500; margin-left: 10px; word-break: break-word;">{{ $exceptionMessage }}</span>
                                                </td>
                                            </tr>
                                            @foreach ($diagnostics as $label => $value)
                                                <tr>
                                                    <td style="padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                                        <span style="color: #6b7280; font-size: 14px;">{{ ucwords(str_replace('_', ' ', $label)) }}:</span>
                                                        <span style="color: #111827; font-size: 14px; font-weight: 500; margin-left: 10px;">{{ $value ?? 'n/a' }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 20px; color: #374151; font-size: 15px; line-height: 1.6;">
                                Check the logs for the full stack trace, fix the cause, and retry the job from the failed-jobs list if appropriate.
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style="padding: 20px 0;">
                                        <a href="{{ url('/admin/log-viewer') }}" style="display: inline-block; background-color: #2563eb; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-size: 14px; font-weight: 600;">View Logs</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding: 20px 40px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="margin: 0; color: #9ca3af; font-size: 12px;">
                                Thank you for using {{ config('app.name') }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>