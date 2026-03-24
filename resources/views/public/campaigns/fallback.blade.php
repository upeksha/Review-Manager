<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $campaign->name }}</title>
    </head>
    <body style="margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; background:#f5f5f4; font-family:Arial, sans-serif; color:#1c1917;">
        <div style="width:100%; max-width:560px; border-radius:28px; background:#ffffff; border:1px solid #e7e5e4; overflow:hidden;">
            <div style="padding:40px;">
                <p style="margin:0 0 8px; font-size:12px; letter-spacing:0.2em; text-transform:uppercase; color:#78716c;">{{ $campaign->typeLabel() }}</p>
                <h1 style="margin:0; font-size:32px; line-height:1.2;">{{ config('campaigns.win_back.fallback_heading') }}</h1>
                <p style="margin:12px 0 0; font-size:16px; color:#44403c;">{{ $business->name }}</p>
                @if ($business->logo_url)
                    <p style="margin:20px 0 0;">
                        <img src="{{ $business->logo_url }}" alt="{{ $business->name }}" style="max-height:64px;">
                    </p>
                @endif
                <div style="margin-top:28px; padding:20px; border-radius:20px; background:#fafaf9;">
                    <p style="margin:0; font-size:16px; line-height:1.7;">{{ $campaign->offerText() ?: 'We would love to welcome you back soon.' }}</p>
                </div>
                <p style="margin:24px 0 0; font-size:14px; line-height:1.7; color:#57534e;">Thanks for checking in, {{ $message->customer?->fullName() ?? 'there' }}. Reach out to {{ $business->name }} directly to book your next visit.</p>
            </div>
        </div>
    </body>
</html>
