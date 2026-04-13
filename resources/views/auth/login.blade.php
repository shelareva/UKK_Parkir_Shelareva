<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Parkir</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #fbcfe8 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .login-wrapper { display: flex; width: 900px; min-height: 540px; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(236,72,153,.2); }

        .login-left {
            flex: 1; background: linear-gradient(135deg, #f472b6, #ec4899, #db2777);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 40px; color: white; position: relative; overflow: hidden;
        }
        .login-left::before {
            content: ''; position: absolute; width: 300px; height: 300px;
            background: rgba(255,255,255,.1); border-radius: 50%;
            top: -80px; right: -80px;
        }
        .login-left::after {
            content: ''; position: absolute; width: 200px; height: 200px;
            background: rgba(255,255,255,.08); border-radius: 50%;
            bottom: -60px; left: -60px;
        }
        .login-left .parking-icon {
            width: 100px; height: 100px; background: rgba(255,255,255,.2);
            border-radius: 24px; display: flex; align-items: center; justify-content: center;
            font-size: 48px; font-weight: 800; margin-bottom: 24px; position: relative; z-index: 1;
        }
        .login-left h1 { font-size: 26px; font-weight: 700; text-align: center; position: relative; z-index: 1; }
        .login-left p  { font-size: 13px; opacity: .85; text-align: center; margin-top: 8px; position: relative; z-index: 1; }
        .car-illustration { margin-top: 32px; position: relative; z-index: 1; font-size: 60px; }

        .login-right { flex: 1; background: white; padding: 48px 40px; display: flex; flex-direction: column; justify-content: center; }
        .login-right h2 { font-size: 24px; font-weight: 700; color: #1f2937; margin-bottom: 4px; }
        .login-right p  { font-size: 13px; color: #9ca3af; margin-bottom: 32px; }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 6px; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #f9a8d4; font-size: 14px; }
        .form-control {
            width: 100%; padding: 11px 12px 11px 38px;
            border: 1.5px solid #fbcfe8; border-radius: 10px;
            font-size: 13px; font-family: 'Poppins', sans-serif;
            color: #374151; outline: none; transition: all .2s;
        }
        .form-control:focus { border-color: #f472b6; box-shadow: 0 0 0 3px rgba(244,114,182,.15); }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: 12px; color: #ef4444; margin-top: 4px; }

        .toggle-pw { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #9ca3af; font-size: 14px; }

        .form-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .checkbox-label { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #6b7280; cursor: pointer; }
        .checkbox-label input { accent-color: #ec4899; }
        .forgot-link { font-size: 12px; color: #ec4899; text-decoration: none; }

        .btn-login {
            width: 100%; padding: 12px; background: linear-gradient(135deg, #f472b6, #db2777);
            color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600;
            font-family: 'Poppins', sans-serif; cursor: pointer; transition: all .2s;
        }
        .btn-login:hover { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(236,72,153,.35); }

        .select-wrapper { position: relative; }
        .select-wrapper i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #f9a8d4; font-size: 14px; pointer-events: none; }
        select.form-control { padding-left: 38px; cursor: pointer; }

        .login-footer { text-align: center; margin-top: 24px; font-size: 11px; color: #9ca3af; }

        @media (max-width: 768px) { .login-left { display: none; } .login-wrapper { width: 100%; min-height: 100vh; border-radius: 0; } }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <div class="parking-icon">P</div>
            <h1>APLIKASI PARKIR</h1>
            <p>Sistem Parkir Modern dan Terintegrasi</p>
            <div class="car-illustration">🚗</div>
        </div>

        <div class="login-right">
            <h2>Login</h2>
            <p>Masuk untuk mengakses sistem</p>

            @if($errors->any())
                <div style="background:#fee2e2;color:#dc2626;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;border:1px solid #fecaca;">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div style="background:#dcfce7;color:#16a34a;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;border:1px solid #bbf7d0;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                               placeholder="Masukkan username" value="{{ old('username') }}" autocomplete="username">
                    </div>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" autocomplete="current-password">
                        <span class="toggle-pw" onclick="togglePw()"><i class="fas fa-eye" id="eye-icon"></i></span>
                    </div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <label class="checkbox-label">
                        <input type="checkbox" name="ingat_saya"> Ingat saya
                    </label>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="login-footer">
                &copy; {{ date('Y') }} Aplikasi Parkir. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        function togglePw() {
            const pw  = document.getElementById('password');
            const ico = document.getElementById('eye-icon');
            if (pw.type === 'password') { pw.type = 'text'; ico.className = 'fas fa-eye-slash'; }
            else { pw.type = 'password'; ico.className = 'fas fa-eye'; }
        }
    </script>
</body>
</html>
