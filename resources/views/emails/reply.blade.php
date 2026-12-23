<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Konseling</title>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f0ff;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 48px rgba(75, 33, 120, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #6a2be2, #8b5cf6);
            padding: 36px 40px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 1.5rem;
            font-weight: 800;
        }
        .email-body {
            padding: 36px 40px;
            color: #1a1025;
        }
        .email-body h2 {
            color: #4c1d95;
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .info-card {
            background: #f5f0ff;
            border-radius: 16px;
            padding: 20px 24px;
            margin: 20px 0;
            border: 1px solid rgba(106, 43, 226, 0.08);
        }
        .info-card p {
            margin: 8px 0;
            font-size: 0.95rem;
        }
        .info-card strong {
            color: #4c1d95;
        }
        .reply-card {
            background: #dbeafe;
            border-radius: 16px;
            padding: 20px 24px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
        .reply-card p {
            margin: 8px 0;
            font-size: 0.95rem;
        }
        .reply-card strong {
            color: #1d4ed8;
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #6a2be2, #8b5cf6);
            color: #fff;
            text-decoration: none;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.95rem;
            margin: 20px 0;
            box-shadow: 0 4px 16px rgba(106, 43, 226, 0.25);
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(106, 43, 226, 0.35);
        }
        .email-footer {
            padding: 24px 40px;
            background: #f5f0ff;
            text-align: center;
            color: #8b7aa7;
            font-size: 0.85rem;
        }
        hr {
            border: none;
            border-top: 1px solid rgba(106, 43, 226, 0.1);
            margin: 24px 0;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-header">
            <h1>💬 Balasan Konseling</h1>
        </div>
        <div class="email-body">
            <h2>Halo {{ $requestData->student->name }}!</h2>
            <p style="color: #4a3a5e; margin-bottom: 0.5rem;">Kabar baik! Guru BK telah mengirimkan balasan untuk permintaan konseling Anda:</p>

            <div class="info-card">
                <p><strong>📌 Topik:</strong> {{ $requestData->topic }}</p>
            </div>

            <div class="reply-card">
                <p><strong>💬 Balasan dari Guru BK:</strong></p>
                <p>"{{ $requestData->counselor_reply }}"</p>
            </div>

            <p style="text-align: center;">
                <a href="{{ url('/login') }}" class="btn">Login untuk Melihat Detail</a>
            </p>

            <hr>

            <p style="color: #8b7aa7; font-size: 0.9rem;">Silakan login kembali jika Anda ingin membaca atau mengirim permintaan baru. Kami selalu siap membantu Anda.</p>
        </div>
        <div class="email-footer">
            <p style="margin: 0 0 4px;">BK Profesional &mdash; Aplikasi bimbingan konseling sekolah</p>
            <p style="margin: 0;">&copy; {{ date('Y') }} BK Profesional. Semua hak dilindungi.</p>
        </div>
    </div>
</body>
</html>