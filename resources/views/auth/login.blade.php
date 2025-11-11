<!-- Halaman Login JB STORE -->
<!-- Fitur: Form login dengan validasi dan tampilan modern -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JB STORE</title>
    <link href="{{ asset('assets/libs/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        /* Background gradien hijau untuk kesan fresh */
        body {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            font-family: 'Arial', sans-serif;
            min-height: 100vh;
            margin: 0;
        }
        /* Container untuk centering form login */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        /* Card utama form login dengan efek glassmorphism */
        .login-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
        }
        /* Header dengan background gradien hijau */
        .login-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }
        /* Efek grain pada header untuk detail visual */
        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        /* Judul dan subjudul header */
        .login-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
            position: relative;
            z-index: 1;
        }
        .login-header p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        /* Body form dengan padding */
        .login-body {
            padding: 2.5rem;
        }
        /* Grup form untuk email dan password */
        .form-group {
            margin-bottom: 1.5rem;
        }
        /* Styling input form */
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        /* Fokus input dengan warna hijau */
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        /* Label form */
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        /* Tombol login dengan gradien hijau */
        .btn-login {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        /* Hover effect tombol dengan lift dan shadow */
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        /* Efek shimmer pada tombol saat hover */
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .btn-login:hover::before {
            left: 100%;
        }
        /* Alert error dengan gradien hijau */
        .alert-danger {
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        /* Footer form login */
        .login-footer {
            text-align: center;
            padding: 1.5rem 2.5rem 2.5rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        .login-footer small {
            color: #6c757d;
            font-weight: 500;
        }
        /* Elemen dekoratif floating shapes */
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        /* Bentuk lingkaran yang mengapung */
        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }
        /* Posisi dan ukuran shapes */
        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        .shape:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 20%;
            right: 10%;
            animation-delay: 2s;
        }
        .shape:nth-child(3) {
            width: 40px;
            height: 40px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }
        /* Animasi mengapung untuk shapes */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        /* Responsive untuk mobile */
        @media (max-width: 576px) {
            .login-card {
                margin: 10px;
                max-width: none;
            }
            .login-header, .login-body, .login-footer {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Elemen dekoratif background -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <!-- Container utama -->
    <div class="login-container">
        <div class="login-card">
            <!-- Header dengan logo dan welcome text -->
            <div class="login-header">
                <h2>🌿 JB STORE</h2>
                <p>Selamat Datang Kembali!</p>
            </div>

            <!-- Body form login -->
            <div class="login-body">
                <!-- Menampilkan error jika ada -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form login dengan CSRF protection -->
                <form method="POST" action="{{ route('login') }}">
                    {{ csrf_field() }}
                    <!-- Input email -->
                    <div class="form-group">
                        <label for="email" class="form-label">📧 Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda" required>
                    </div>
                    <!-- Input password -->
                    <div class="form-group">
                        <label for="password" class="form-label">🔒 Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password Anda" required>
                    </div>
                    <!-- Tombol submit -->
                    <button type="submit" class="btn btn-login">🚀 Masuk Sekarang</button>
                </form>
            </div>

            <!-- Footer dengan info registrasi -->
            <div class="login-footer">
                <small>Belum punya akun? Hubungi admin untuk registrasi.</small>
            </div>
        </div>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
