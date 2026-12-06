<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f7fb">
    <title>Buat Akun | LabInvent Podcast</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <main class="login-shell">
        <section class="welcome-panel" aria-label="Informasi LabInvent Podcast">
            <a class="brand" href="{{ route('login') }}" aria-label="LabInvent Podcast">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none"><path d="M7 16a18 18 0 0 1 26 0M12 21a11 11 0 0 1 16 0M17 26a4 4 0 0 1 6 0" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><circle cx="20" cy="32" r="2" fill="currentColor"/></svg>
                </span>
                <span>LabInvent <b>Podcast</b></span>
            </a>

            <div class="welcome-copy">
                <span class="eyebrow"><span></span> LABORATORIUM INFORMATIKA</span>
                <h1>Mulai buat<br>ide yang <em>terdengar.</em></h1>
                <p>Buat akun untuk memesan studio podcast dan mengelola reservasi kamu.</p>
            </div>

            <div class="studio-card" aria-hidden="true">
                <div class="studio-top"><span class="live-dot"></span><span>STUDIO SESSION</span><span class="studio-time">00:24:18</span></div>
                <div class="waveform"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                <div class="studio-bottom"><span>Podcast Studio A</span><span>Siap digunakan</span></div>
            </div>
            <div class="panel-footer"><span>© {{ date('Y') }} LabInvent</span><span>Universitas · Laboratorium Informatika</span></div>
        </section>

        <section class="form-panel" aria-labelledby="register-title">
            <div class="form-inner">
                <a class="mobile-brand brand" href="{{ route('login') }}">
                    <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40" fill="none"><path d="M7 16a18 18 0 0 1 26 0M12 21a11 11 0 0 1 16 0M17 26a4 4 0 0 1 6 0" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><circle cx="20" cy="32" r="2" fill="currentColor"/></svg></span>
                    <span>LabInvent <b>Podcast</b></span>
                </a>

                <div class="form-heading">
                    <span class="heading-kicker">PENDAFTARAN AKUN</span>
                    <h2 id="register-title">Buat akun mahasiswa</h2>
                    <p>Gunakan email dan kata sandi pilihanmu. Kamu bisa langsung masuk setelah mendaftar.</p>
                </div>

                @if ($errors->any())
                    <div class="alert" role="alert"><span aria-hidden="true">!</span>{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="login-form">
                    @csrf
                    <div class="field-group">
                        <label for="name">Nama</label>
                        <div class="input-wrap"><input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama kamu" autocomplete="name" required autofocus></div>
                    </div>
                    <div class="field-group">
                        <label for="email">Email</label>
                        <div class="input-wrap"><input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required></div>
                    </div>
                    <div class="field-group">
                        <label for="password">Kata sandi</label>
                        <div class="input-wrap"><input type="password" id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required></div>
                    </div>
                    <div class="field-group">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <div class="input-wrap"><input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password" minlength="8" required></div>
                    </div>
                    <button class="submit-button" type="submit">Buat akun <span aria-hidden="true">→</span></button>
                </form>

                <p class="help-text">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
                <div class="security-note"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.3c0 3.8-2.5 6.7-6 8.2-3.5-1.5-6-4.4-6-8.2V5l6-2.5Z" stroke="currentColor" stroke-width="1.4"/><path d="m7.5 10 1.7 1.7 3.5-3.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>Akun baru mendapat akses mahasiswa</div>
            </div>
        </section>
    </main>
</body>
</html>
