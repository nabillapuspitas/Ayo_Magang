<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 0;">
    <tr>
        <td align="center">
            <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
                <tr>
                    <td style="background:#2563eb;padding:20px 28px;color:#ffffff;">
                        <div style="font-size:13px;opacity:.85;">Portal Magang</div>
                        <div style="font-size:18px;font-weight:bold;">Diskominfo Kabupaten Grobogan</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px;">
                        <p style="margin:0 0 12px;font-size:15px;">Halo, <strong>{{ $user->name }}</strong>.</p>
                        <h1 style="margin:0 0 16px;font-size:20px;color:#1e3a8a;">{{ $judul }}</h1>
                        <div style="font-size:14px;line-height:1.7;white-space:pre-line;">{{ $pesan }}</div>

                        @if(!empty($lampiran['path']))
                            <p style="margin:20px 0 0;font-size:14px;">
                                Dokumen terlampir pada email ini. Dokumen juga dapat diunduh dari website.
                            </p>
                        @endif

                        <p style="margin:24px 0 0;">
                            <a href="{{ route('mahasiswa.status') }}"
                               style="display:inline-block;background:#2563eb;color:#ffffff;text-decoration:none;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:bold;">
                                Lihat Status Pendaftaran
                            </a>
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px;background:#f8fafc;font-size:12px;color:#64748b;">
                        Email ini dikirim otomatis oleh Portal Magang Diskominfo Kabupaten Grobogan.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
