<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur ulang password Warkop Kali Majenang</title>
</head>
<body style="margin:0;padding:0;background-color:#f8f3e9;font-family:'Plus Jakarta Sans',Arial,Helvetica,sans-serif;color:#2b1d16;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8f3e9;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background-color:#fffdf8;border:1px solid #e7dccb;border-radius:16px;">
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 24px;font-family:Georgia,'Times New Roman',serif;font-size:24px;color:#2b1d16;">
                                Warkop Kali Majenang
                            </p>

                            <h1 style="margin:0 0 16px;font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1.2;color:#2b1d16;">
                                Atur ulang password
                            </h1>

                            <p style="margin:0 0 12px;font-size:15px;line-height:1.7;color:#4a382e;">
                                Halo {{ $name }},
                            </p>

                            <p style="margin:0 0 12px;font-size:15px;line-height:1.7;color:#4a382e;">
                                Kami menerima permintaan untuk mengatur ulang password akun admin {{ config('app.name') }}.
                                Tautan ini berlaku {{ $expiresIn }} menit dan hanya bisa dipakai sekali.
                            </p>

                            <p style="margin:28px 0;text-align:center;">
                                <a
                                    href="{{ $url }}"
                                    style="display:inline-block;padding:14px 22px;border-radius:999px;background-color:#b24e31;color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;"
                                >
                                    Atur ulang password
                                </a>
                            </p>

                            <p style="margin:0 0 8px;font-size:13px;line-height:1.6;color:#7c6a5d;">
                                Jika tombol tidak berfungsi, salin tautan berikut ke browser:
                            </p>

                            <p style="margin:0 0 24px;font-size:12px;line-height:1.6;color:#9c3f26;word-break:break-all;">
                                {{ $url }}
                            </p>

                            <p style="margin:0;padding-top:20px;border-top:1px solid #e7dccb;font-size:13px;line-height:1.6;color:#7c6a5d;">
                                Abaikan email ini jika Anda tidak meminta atur ulang password. Password tidak akan berubah.
                            </p>
                        </td>
                    </tr>
                </table>

                <p style="margin:20px 0 0;font-size:12px;color:#7c6a5d;">
                    {{ config('app.name') }} — Majenang, Cilacap.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
