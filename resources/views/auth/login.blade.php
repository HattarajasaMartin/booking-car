<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Book Car</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0b0f15; color: white; margin: 0; }
        .login-card { background-color: #111827; border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 40px; width: 100%; max-width: 400px; }
        .input-field { background-color: #1a1f2e; border: 1.5px solid #2d3748; color: white; border-radius: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box; margin-top: 8px; outline: none; }
        .input-field:focus { border-color: #FBBF24; }
        .btn-primary { background-color: #FBBF24; color: #0b0f15; font-weight: 900; padding: 14px; border-radius: 12px; border: none; width: 100%; cursor: pointer; transition: 0.3s; margin-top: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .btn-primary:hover { background-color: #fcd34d; transform: translateY(-2px); }
        .label-text { font-size: 10px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 2px; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="login-card">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <span style="font-size: 1.25rem; font-weight: 900; letter-spacing: -1px;">
                <span style="color: #FBBF24;">•</span> BOOK<span style="color: #FBBF24;">CAR</span>
            </span>
        </div>

        <div class="mb-8">
            <h2 style="font-size: 1.8rem; font-weight: 900; margin: 0;">Selamat datang!</h2>
            <p style="color: #6b7280; font-size: 0.9rem; margin-top: 4px;">Masuk ke panel kontrol admin</p>
        </div>

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 12px; border-radius: 12px; font-size: 0.8rem; margin-bottom: 20px;">
                ⚠️ {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label class="label-text">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@bookcar.com" class="input-field" required>
            </div>

            <div style="margin-bottom: 10px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <label class="label-text">Password</label>
                    <a href="#" style="color: #FBBF24; font-size: 10px; text-decoration: none;">Lupa Password?</a>
                </div>
                <input type="password" name="password" placeholder="••••••••" class="input-field" required>
            </div>

            <button type="submit" class="btn-primary">
                Masuk ke Dashboard →
            </button>
        </form>

        <p style="text-align: center; margin-top: 30px; font-size: 10px; color: #374151; letter-spacing: 1px;">
            © 2026 BOOK CAR INDONESIA
        </p>
    </div>

</body>
</html>