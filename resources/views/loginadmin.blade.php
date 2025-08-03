<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Digital Guest Book BPK DIY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bpk-gold: #c5a56a;
      --bpk-dark-brown: #3e2723;
      --bpk-light-bg: #f8f7f5;
      --bpk-white: #ffffff;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bpk-light-bg);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    .login-card {
      background-color: var(--bpk-white);
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border-top: 8px solid var(--bpk-gold);
      text-align: center;
      padding: 40px;
      max-width: 450px;
      width: 100%;
      animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .logo-bpk {
      width: 90px;
      height: 90px;
      margin: 0 auto 20px;
    }
    .login-title {
      color: var(--bpk-dark-brown);
      font-weight: 700;
      font-size: 1.8rem;
      margin-bottom: 5px;
    }
    .login-subtitle {
      color: #666;
      font-size: 1rem;
      margin-bottom: 30px;
    }
    .form-label {
        font-weight: 600;
    }
    .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 12px 15px;
    }
    .form-control:focus {
      border-color: var(--bpk-gold);
      box-shadow: 0 0 0 0.2rem rgba(197, 165, 106, 0.25);
    }
    .btn-custom {
      border: none;
      padding: 12px 20px;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s ease;
      width: 100%;
    }
    .btn-login {
      background-color: var(--bpk-dark-brown);
      color: var(--bpk-white);
    }
    .btn-login:hover {
      background-color: #5d4037;
      transform: translateY(-2px);
    }
    .btn-back {
        background-color: #f1f1f1;
        color: var(--bpk-dark-brown);
        border: 1px solid #ccc;
        text-decoration: none;
    }
    .btn-back:hover {
        background-color: #e0e0e0;
    }
    .footer-text {
      margin-top: 30px;
      font-size: 0.8rem;
      color: #999;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <img src="{{ asset('images/lambang-bpk.png') }}" class="logo-bpk" alt="Logo BPK">
    
    <h1 class="login-title">Admin Login</h1>
    <p class="login-subtitle">Digital Guest Book</p>

    {{-- Menampilkan pesan error jika login gagal --}}
    @if ($errors->any())
        <div class="alert alert-danger text-start">
            Email atau Password yang Anda masukkan salah.
        </div>
    @endif

    <form method="POST" action=""> {{-- Action akan kita isi pada langkah berikutnya --}}
        @csrf
        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required value="{{ old('email') }}">
        </div>
        <div class="mb-3 text-start">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="d-flex gap-2 mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-custom btn-back">Kembali</a>
        <button type="submit" class="btn btn-custom btn-login">Login</button>
        </div>
    </form>

    <p class="footer-text">&copy; {{ date('Y') }} BPK RI Perwakilan Provinsi DIY. All rights reserved.</p>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
