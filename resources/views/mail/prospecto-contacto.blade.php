<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; color: #222; margin: 0; padding: 20px; background: #f5f5f5; }
    .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
    .header { background: #003c78; color: #fff; padding: 20px 30px; }
    .header table { border-collapse: collapse; }
    .header h1 { margin: 0; font-size: 18px; }
    .body { padding: 24px 30px; font-size: 15px; line-height: 1.6; }
    .footer { background: #f9f9f9; padding: 16px 30px; border-top: 1px solid #eee; font-size: 12px; color: #999; }
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <table role="presentation" cellpadding="0" cellspacing="0">
            <tr>
                <td style="padding-right: 10px;"><img src="{{ $message->embed(public_path('images/logo-mail.png')) }}" width="26" height="26" alt="" style="display: block;"></td>
                <td><h1>SaludAR</h1></td>
            </tr>
        </table>
    </div>
    <div class="body">
        {!! nl2br(e($mensaje)) !!}
    </div>
    <div class="footer">
        Este mail fue enviado por {{ config('mail.from.name') }} — {{ config('mail.from.address') }}
    </div>
</div>
</body>
</html>
