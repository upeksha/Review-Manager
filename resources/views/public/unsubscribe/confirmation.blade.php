<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Unsubscribed</title>
    </head>
    <body style="margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; background:#f5f5f4; font-family:Arial, sans-serif; color:#1c1917;">
        <div style="width:100%; max-width:520px; border-radius:28px; background:#ffffff; border:1px solid #e7e5e4; padding:40px; text-align:center;">
            <p style="margin:0 0 8px; font-size:12px; letter-spacing:0.2em; text-transform:uppercase; color:#78716c;">Email preferences</p>
            <h1 style="margin:0; font-size:30px; line-height:1.2;">You’re unsubscribed.</h1>
            <p style="margin:16px 0 0; font-size:15px; line-height:1.7; color:#57534e;">{{ $customer->fullName() }}, you will not receive future campaign emails from {{ $business->name }}.</p>
        </div>
    </body>
</html>
