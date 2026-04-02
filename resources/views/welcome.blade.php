<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang - Pengaduan Prasarana Sekolah</title>

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<style>
    /* Palette Warna: Sakura Pink, Sun Red, Deep Ink, & Paper White */
:root {
    --color-bg: #fdfafb; /* Warna kertas washi */
    --color-primary: #bc002d; /* Merah bendera Jepang */
    --color-secondary: #ffb7c5; /* Sakura pink */
    --color-text: #2d3436; /* Hitam tinta kaligrafi */
    --color-accent: #636e72;
    --font-main: 'Inter', sans-serif;
    --font-serif: 'Playfair Display', serif;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: var(--color-bg);
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(255, 183, 197, 0.1) 0%, transparent 20%),
        radial-gradient(circle at 90% 80%, rgba(188, 0, 45, 0.05) 0%, transparent 20%);
    color: var(--color-text);
    font-family: var(--font-main);
    line-height: 1.6;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    overflow-x: hidden;
}

/* Dekorasi Lingkaran Matahari (Hinomaru) di Background */
body::before {
    content: "";
    position: absolute;
    top: -100px;
    right: -100px;
    width: 300px;
    height: 300px;
    background: var(--color-secondary);
    opacity: 0.2;
    border-radius: 50%;
    z-index: -1;
}

.hero {
    text-align: center;
    padding: 2rem;
    max-width: 800px;
    animation: fadeIn 1.2s ease-out;
}

/* Animasi Masuk */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

h1 {
    font-family: var(--font-serif);
    font-size: 3.5rem;
    color: var(--color-text);
    margin-bottom: 1rem;
    position: relative;
    display: inline-block;
}

/* Garis bawah dekoratif ala kuas */
h1::after {
    content: "学校の苦情"; /* Teks Jepang: School Complaint */
    position: absolute;
    bottom: -15px;
    right: 0;
    font-size: 0.9rem;
    font-weight: 400;
    color: var(--color-primary);
    letter-spacing: 5px;
    opacity: 0.6;
}

p {
    font-size: 1.1rem;
    color: var(--color-accent);
    margin-bottom: 2.5rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

/* Group Tombol */
.cta-group {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    align-items: center;
}

/* Base Button */
.btn-large {
    padding: 0.8rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    border-radius: 4px; /* Sudut agak tajam agar terlihat disiplin */
    transition: all 0.3s ease;
    display: inline-block;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* Primary Button (Merah Matahari) */
.btn-primary-classic {
    background-color: var(--color-primary);
    color: white;
    border: 2px solid var(--color-primary);
    box-shadow: 0 4px 0px #80001d; /* Shadow tegas ala flat design */
}

.btn-primary-classic:hover {
    transform: translateY(2px);
    box-shadow: 0 2px 0px #80001d;
    background-color: #a00026;
}

/* Outline Button (Minimalis) */
.btn-outline-classic {
    background-color: transparent;
    color: var(--color-text);
    border: 2px solid var(--color-text);
}

.btn-outline-classic:hover {
    background-color: var(--color-text);
    color: white;
}

/* Footer */
footer {
    font-size: 0.85rem;
    color: var(--color-accent);
    border-top: 1px solid rgba(0,0,0,0.05);
    padding-top: 2rem;
    letter-spacing: 1px;
}

/* Mobile Responsive */
@media (max-width: 600px) {
    h1 { font-size: 2.2rem; }
    .cta-group { flex-direction: column; width: 100%; }
    .btn-large { width: 100%; text-align: center; }
}
</style>
    
</head>

<body>
    <div class="hero">
        <h1>Selamat datang</h1>
        <p>di aplikasi saya

        <div class="cta-group">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-large btn-primary-classic">Masuk ke Dasbor</a>
            @else
                <a href="{{ route('login') }}" class="btn-large btn-primary-classic">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-large btn-outline-classic">Daftar Akun</a>
                @endif
            @endauth
        </div>

        <footer style="margin-top: 2rem;">
            &copy; {{ date('Y') }} Pengaduan Prasarana Sekolah Made by RIZIK  XII RPL2.
        </footer>
    </div>
</body>

</html>