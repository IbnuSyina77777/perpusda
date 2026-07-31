<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Sistem Informasi Perpustakaan SMK Dharma Agung">
    <title>Login — Perpustakaan SMK Dharma Agung</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            @if(isset($appSettings['primary_color']) && $appSettings['primary_color'])
            --primary: {{ $appSettings['primary_color'] }};
            @endif
        }
        @if(isset($appSettings['login_bg']) && $appSettings['login_bg'])
        .auth-wrapper {
            background-image: url('{{ asset("storage/" . $appSettings["login_bg"]) }}') !important;
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
        }
        .auth-bg {
            display: none !important;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        @endif
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-bg">
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>
        </div>

        <div class="auth-card">
            <div class="auth-logo">
                @if(isset($appSettings['app_logo']) && $appSettings['app_logo'])
                    <img src="{{ asset('storage/' . $appSettings['app_logo']) }}" alt="Logo" style="width:72px;height:72px;object-fit:contain;margin:0 auto 16px;display:block;">
                @else
                    <div class="logo-icon">📚</div>
                @endif
                <h1 style="font-size: 22px; line-height: 1.4; white-space: normal;">{{ $appSettings['app_name'] ?? 'Perpustakaan Digital SMK Dharma Agung' }}</h1>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form class="auth-form" method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="admin@smkdharmaagung.sch.id" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>

                <div class="auth-remember">
                    <label>
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Masuk
                </button>
            </form>

            <div style="text-align:center;margin-top:24px;font-size:12px;color:var(--text-muted);">
                &copy; {{ date('Y') }} SMK Dharma Agung. All rights reserved.
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
