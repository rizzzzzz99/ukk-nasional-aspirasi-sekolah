<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SuaraSiswa</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">
       <style>
        :root {
    /* Palet Warna Pastel */
    --primary-pastel: #B9D9EB; /* Biru Pastel Lembut (Primary) */
    --primary-pastel-hover: #A0CBE0; /* Biru Pastel Sedikit Lebih Gelap untuk Hover */
    --secondary-pastel: #FFF9E1; /* Kuning Pastel Sangat Lembut (Aksen/Background) */
    --text-main: #4A5568; /* Abu-abu Tua Kebiruan (Teks Utama) */
    --text-muted: #718096; /* Abu-abu Sedang (Teks Penjelas) */
    --border-color: #E2E8F0; /* Abu-abu Sangat Terang (Border) */
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background-color: var(--secondary-pastel); /* Latar belakang Kuning Pastel */
    color: var(--text-main);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding: 20px;
}

.auth-card {
    background: var(--white);
    padding: 3rem; /* Padding lebih besar untuk kesan lega */
    border-radius: 4px; /* Sudut sedikit membulat untuk kesan klasik/klasik */
    width: 100%;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 
                0 2px 4px -1px rgba(0, 0, 0, 0.03); /* Bayangan sangat tipis */
    border: 1px solid var(--border-color); /* Menambahkan border tipis */
}

/* Typography */
h1 {
    letter-spacing: 0.05em; /* Spasi huruf untuk judul */
    color: var(--text-main); /* Menggunakan warna teks utama */
}

/* Mengubah warna teks deskripsi di bawah judul agar serasi */
.auth-card div[style*="text-align: center"] p {
    color: var(--text-muted) !important; /* Menimpa style inline */
    font-weight: 500 !important; /* Mengurangi berat font sedikit */
}

/* Form Styling */
.form-group {
    margin-bottom: 1.5rem; /* Jarak antar field lebih besar */
}

.form-label {
    display: block;
    font-size: 0.9rem; /* Ukuran font label sedikit lebih besar */
    font-weight: 600; /* Lebih tebal */
    margin-bottom: 0.6rem;
    color: var(--text-main);
}

.form-label i {
    margin-right: 8px;
    color: var(--primary-pastel); /* Menggunakan warna Biru Pastel */
}

.form-control {
    width: 100%;
    padding: 0.8rem 1rem;
    font-size: 1rem;
    border: 1px solid var(--border-color); /* Border standar */
    border-radius: 4px; /* Sudut sedikit membulat */
    transition: all 0.2s ease;
    outline: none;
    color: var(--text-main);
    background-color: #fcfcfc; /* Latar belakang input sedikit abu-abu */
}

.form-control:focus {
    border-color: var(--primary-pastel); /* Fokus menggunakan Biru Pastel */
    box-shadow: 0 0 0 3px rgba(185, 217, 235, 0.3); /* Bayangan fokus lembut */
    background-color: var(--white);
}

/* Button Styling */
.btn-primary {
    background-color: var(--primary-pastel); /* Latar belakang Biru Pastel */
    color: #3182CE; /* Warna teks Biru yang lebih gelap untuk kontras */
    padding: 1rem;
    border: 1px solid #A0CBE0; /* Border tipis berwarna biru sedikit lebih tua */
    border-radius: 4px; /* Sudut sedikit membulat */
    font-size: 1rem;
    font-weight: 700; /* Lebih tebal */
    text-transform: uppercase; /* Huruf kapital semua */
    letter-spacing: 0.05em; /* Spasi huruf */
    cursor: pointer;
    transition: background-color 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); /* Bayangan tombol tipis */
}

.btn-primary:hover {
    background-color: var(--primary-pastel-hover); /* Biru Pastel sedikit lebih tua saat hover */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Bayangan lebih dalam saat hover */
}

.btn-primary:active {
    background-color: var(--primary-pastel); /* Kembali ke warna awal saat ditekan */
    box-shadow: 0 2px 2px rgba(0, 0, 0, 0.05); /* Bayangan berkurang */
    transform: translateY(1px); /* Tombol sedikit turun */
}

/* Link Styling */
a {
    color: #3182CE; /* Warna Biru yang lebih gelap untuk link agar kontras */
    text-decoration: underline; /* Menambahkan garis bawah untuk kesan klasik */
    transition: color 0.2s;
    font-weight: 600; /* Lebih tebal */
}

a:hover {
    color: var(--primary-pastel-hover); /* Warna saat hover */
    text-decoration: none; /* Menghapus garis bawah saat hover */
}

/* Responsivitas */
@media (max-width: 520px) {
    .auth-card {
        padding: 2rem;
    }
}
       </style>
</head>

<body class="auth-wrapper">
    <div class="card auth-card shadow-lg" style="max-width: 500px;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.75rem; color: var(--primary); font-family: 'Playfair Display', serif;">DAFTAR AKUN
            </h1>
            <p
                style="color: var(--accent); font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem;">
                Pengaduan Prasarana Sekolah</p>
        </div>

        @if($errors->any())
            <div
                style="background:#FEE2E2; color:#991B1B; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.875rem;">
                <ul style="margin-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="nik"><i class="bi bi-card-heading"></i> NIK / NIS
                    (Masyarakat/Siswa)</label>
                <input type="text" id="nik" name="nik" class="form-control" value="{{ old('nik') }}" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="name"><i class="bi bi-person-badge"></i> Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="username"><i class="bi bi-person"></i> Username</label>
                <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone"><i class="bi bi-telephone"></i> Nomor Telepon</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password"><i class="bi bi-shield-lock"></i> Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                    required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Buat Akun</button>

            <p style="text-align: center; margin-top: 1.5rem; color: var(--text-muted); font-size: 0.875rem;">
                Sudah punya akun? <a href="{{ route('login') }}" style="font-weight: 600;">Masuk di sini</a>
            </p>
        </form>
    </div>
</body>

</html>