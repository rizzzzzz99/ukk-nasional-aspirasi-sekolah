<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Pengaduan Prasarana Sekolah</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <style>
        :root {
    /* Palet Warna Pastel */
    --primary-pastel: #B9D9EB; /* Biru Pastel Lembut */
    --primary-pastel-hover: #A0CBE0; /* Biru Pastel Hover */
    --secondary-pastel: #FFF9E1; /* Kuning Pastel (Background) */
    --text-main: #4A5568; /* Abu-abu Tua */
    --text-muted: #718096;
    --border-color: #E2E8F0;
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--secondary-pastel);
    color: var(--text-main);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding: 20px;
}

.auth-card {
    background: var(--white);
    padding: 3rem;
    border-radius: 4px; /* Sudut klasik */
    width: 100%;
    max-width: 450px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    border: 1px solid var(--border-color);
}

/* Typography */
h1 {
    letter-spacing: 0.02em;
    line-height: 1.2;
    margin-bottom: 0.5rem;
}

/* Form Styling */
.form-group {
    margin-bottom: 1.5rem;
    text-align: left;
}

.form-label {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.6rem;
    color: var(--text-main);
}

.form-label i {
    margin-right: 8px;
    color: var(--primary-pastel);
}

.form-control {
    width: 100%;
    padding: 0.8rem 1rem;
    font-size: 1rem;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    transition: all 0.2s ease;
    outline: none;
    background-color: #fcfcfc;
}

.form-control:focus {
    border-color: var(--primary-pastel);
    box-shadow: 0 0 0 3px rgba(185, 217, 235, 0.3);
    background-color: var(--white);
}

/* Button Styling */
.btn-primary {
    background-color: var(--primary-pastel);
    color: #3182CE; /* Biru kontras untuk teks */
    padding: 1rem;
    border: 1px solid #A0CBE0;
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background-color: var(--primary-pastel-hover);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}

.btn-primary:active {
    transform: translateY(1px);
}

/* Link Styling */
a {
    color: #3182CE;
    text-decoration: underline;
    transition: color 0.2s;
}

a:hover {
    color: var(--primary-pastel-hover);
    text-decoration: none;
}

/* Alert Styling */
.alert {
    font-size: 0.875rem;
    font-weight: 500;
    border: 1px solid transparent;
}

/* Responsive */
@media (max-width: 480px) {
    .auth-card {
        padding: 2rem 1.5rem;
    }
}
    </style>

<body class="auth-wrapper">
    <div class="card auth-card shadow-lg">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1 style="font-size: 1.75rem; color: var(--primary); font-family: 'Playfair Display', serif;">PENGADUAN
                PRASARANA SEKOLAH</h1>

        </div>

        @if(session('success'))
            <div style="background:#D1FAE5; color:#065F46; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#FEE2E2; color:#991B1B; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                Username atau password salah.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="username"><i class="bi bi-person"></i> Username</label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}"
                    required autofocus placeholder="Masukkan username Anda">
            </div>

            <div class="form-group">
                <label class="form-label" for="password"><i class="bi bi-shield-lock"></i> Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control" required
                    placeholder="Masukkan kata sandi">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Masuk Sekarang</button>

            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted); font-size: 0.875rem;">
                Belum punya akun? <a href="{{ route('register') }}" style="font-weight: 600;">Daftar di sini</a>
            </p>
        </form><p class="text-center" style="margin-top: 2rem; color: var(--text-muted); font-size: 0.875rem;">
        &copy; Pengaduan Prasarana Sekolah Made by RIZIK  XII RPL2. .
    </div>
    <br>
    
</body>

</html>