<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Verifikasi OTP - GadgetMart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('sofbox/html/css/bootstrap.min.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .otp-card {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        .otp-input {
            text-align: center;
            font-size: 24px;
            letter-spacing: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="otp-card">
        <div class="text-center mb-4">
            <h4>Verifikasi Email</h4>
            <p class="text-muted">
                Masukkan <strong>6 digit OTP</strong> yang dikirim ke:
                <br>
                <strong class="text-primary">{{ $email }}</strong>
            </p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('otp.verify') }}" method="POST">
            @csrf

            {{-- 🔥 INI YANG TADI HILANG --}}
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="form-group">
                <input type="text" name="otp" class="form-control otp-input" maxlength="6" placeholder="••••••" required
                    autofocus>
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-3">
                Verifikasi OTP
            </button>
        </form>

        <form action="{{ route('otp.resend') }}" method="POST" class="mt-3 text-center">
            @csrf
            <button type="submit" class="btn btn-link">
                Kirim ulang OTP
            </button>
        </form>

        <hr>

        <div class="text-center">
            <a href="{{ route('login') }}" class="text-muted">
                Kembali ke Login
            </a>
        </div>
    </div>

</body>

</html>
