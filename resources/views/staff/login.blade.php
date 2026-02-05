
<style>
    body {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
    }

    .login-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
    }

    .login-form-section {
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-section h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }

    .login-form-section > p {
        color: #666;
        margin-bottom: 30px;
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f9f9f9;
    }

    .form-group input:focus {
        outline: none;
        border-color: #17a2b8;
        background: white;
        box-shadow: 0 0 0 4px rgba(23, 162, 184, 0.1);
    }

    .form-group input.is-invalid {
        border-color: #dc3545;
        background: #fff5f5;
    }

    .invalid-feedback {
        display: block;
        color: #dc3545;
        font-size: 0.85rem;
        margin-top: 5px;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-check {
        margin-bottom: 25px;
        display: flex;
        align-items: center;
    }

    .form-check input {
        width: auto;
        margin-right: 10px;
        cursor: pointer;
    }

    .form-check label {
        margin: 0;
        font-weight: 500;
        cursor: pointer;
        user-select: none;
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(23, 162, 184, 0.4);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .back-link {
        text-align: center;
        margin-top: 20px;
        color: #666;
    }

    .back-link a {
        color: #17a2b8;
        text-decoration: none;
        font-weight: 600;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    .login-image-section {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
    }

    .login-image-section h3 {
        font-size: 1.5rem;
        margin-bottom: 30px;
        text-align: center;
    }

    .features-list {
        list-style: none;
        padding: 0;
    }

    .features-list li {
        padding: 15px 0;
        padding-left: 35px;
        position: relative;
        line-height: 1.6;
        font-size: 0.95rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .features-list li:last-child {
        border-bottom: none;
    }

    .features-list li:before {
        content: '✓';
        position: absolute;
        left: 0;
        font-weight: bold;
        font-size: 1.3rem;
    }

    .alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        animation: slideDown 0.3s ease;
    }

    .alert-danger {
        background: #f8d7da;
        border-left: 4px solid #dc3545;
        color: #721c24;
    }

    .alert-success {
        background: #d4edda;
        border-left: 4px solid #28a745;
        color: #155724;
    }

    .back-button {
        display: inline-block;
        color: #333;
        text-decoration: none;
        margin-bottom: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .back-button:hover {
        transform: translateX(-5px);
        color: #17a2b8;
    }

    .back-button i {
        margin-right: 5px;
    }

    @media (max-width: 768px) {
        .login-content {
            grid-template-columns: 1fr;
        }

        .login-image-section {
            display: none;
        }

        .login-form-section {
            padding: 40px 25px;
        }

        .login-form-section h2 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-content">
            <!-- Form Section -->
            <div class="login-form-section">
                <a href="{{ route('home') }}" class="back-button">
                    <i class="ri-arrow-left-line"></i> Kembali ke Home
                </a>

                <h2>Logistik Login</h2>
                <p>Masukkan email dan password untuk mengakses dashboard logistik</p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>⚠️ Terjadi Kesalahan:</strong>
                        <ul style="margin: 5px 0 0 20px; padding-left: 0;">
                            @foreach ($errors->all() as $error)
                                <li style="margin-top: 5px;">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        <strong>❌ Error:</strong> {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <strong>✅ Sukses:</strong> {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.login') }}">
                    @csrf
                    <input type="hidden" name="portal" value="logistic">


                    <div class="form-group">
                        <label for="email">📧 Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="@error('email') is-invalid @enderror"
                            placeholder="Masukkan email Anda"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">🔐 Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="@error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn-login">🚀 Masuk Dashboard</button>
                </form>

                <div class="back-link">
                    Bukan staff/kurir? <a href="{{ route('home') }}">Kembali ke home</a>
                </div>
            </div>

            <!-- Image Section -->
            <div class="login-image-section">
                <h3>📦 Dashboard Logistik</h3>
                <ul class="features-list">
                    <li>Kelola pengiriman paket dengan mudah</li>
                    <li>Tracking real-time untuk setiap pengiriman</li>
                    <li>Update status pengiriman secara otomatis</li>
                    <li>Kelola rute pengiriman efisien</li>
                    <li>Lihat statistik pengiriman harian</li>
                    <li>Laporan performa kurir lengkap</li>
                    <li>Integrasi dengan sistem order</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">
