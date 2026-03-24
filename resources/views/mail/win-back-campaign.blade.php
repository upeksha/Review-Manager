<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $renderedSubject }}</title>
    </head>
    <body style="margin:0; padding:24px; background:#f5f5f4; font-family:Arial, sans-serif; color:#1c1917;">
        <div style="max-width:640px; margin:0 auto; background:#ffffff; border:1px solid #e7e5e4; border-radius:24px; overflow:hidden;">
            <div style="padding:32px;">
                <p style="margin:0 0 8px; font-size:12px; letter-spacing:0.2em; text-transform:uppercase; color:#78716c;">Win-back campaign</p>
                <h1 style="margin:0 0 16px; font-size:28px; line-height:1.2;">{{ $campaign->business->name }}</h1>
                @foreach (preg_split("/(\r\n|\n|\r)/", $renderedBody) as $line)
                    @if (trim($line) !== '')
                        <p style="margin:0 0 14px; font-size:15px; line-height:1.7;">{{ $line }}</p>
                    @endif
                @endforeach
                <p style="margin-top:28px;">
                    <a href="{{ route('public.campaign.click', $message->token) }}" style="display:inline-block; background:#111827; color:#ffffff; text-decoration:none; padding:14px 22px; border-radius:999px; font-weight:600;">
                        {{ config('campaigns.win_back.cta_label') }}
                    </a>
                </p>
                <div style="margin-top:28px; border-top:1px solid #e7e5e4; padding-top:18px; font-size:12px; line-height:1.7; color:#78716c;">
                    <p style="margin:0;">You are receiving this because you are a customer of {{ $campaign->business->name }}.</p>
                    <p style="margin:10px 0 0;">
                        <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('public.unsubscribe', ['customer' => $message->customer_id, 'campaignMessage' => $message->id]) }}" style="color:#57534e;">Unsubscribe from future emails</a>
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
