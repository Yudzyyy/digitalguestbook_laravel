<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Digital Guest Book - BPK Perwakilan Provinsi DIY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pages/publicguestbook.css') }}">
</head>
<body>

  <header class="header">
    <div class="container">
      <div class="logo-section">
        <img src="{{ asset('images/lambang-bpk.png') }}" alt="Lambang BPK" class="logo-bpk">
        <div class="header-text">
          <h1>BADAN PEMERIKSA KEUANGAN RI</h1>
          <div class="subtitle">Perwakilan Provinsi Daerah Istimewa Yogyakarta</div>
        </div>
      </div>
    </div>
  </header>

  <main class="main-section">
    <div class="container">
      <div class="main-card mx-auto">
        <div class="image-section d-none d-lg-block">
          <img src="{{ asset('images/Gedung-Bpk.jpeg') }}" alt="Gedung BPK DIY">
        </div>
        <div class="content-section">

          @if(session('success'))
            <div class="alert alert-bpk-success alert-dismissible fade show d-flex align-items-center" role="alert">
              <i class="bi bi-check-circle-fill icon me-3"></i>
              <div>
                <strong>Berhasil!</strong> {{ session('success') }}
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <h1 class="main-title">Digital <span class="highlight">Guest Book</span></h1>
          <p class="description">
            Sistem buku tamu digital untuk meningkatkan pelayanan dan efisiensi dalam pencatatan kunjungan di lingkungan BPK Perwakilan Provinsi DIY.
          </p>

          <!-- Instructions Section -->
          <div class="instructions-section">
            <div class="instructions-title">
              <i class="bi bi-info-circle-fill"></i>
              Langkah-langkah Pengisian:
            </div>
            <div class="d-flex flex-column gap-2">
              <div class="instruction-item">
                <i class="bi bi-input-cursor-text"></i>
                <span>Isi data diri Anda pada formulir yang tersedia.</span>
              </div>
              <div class="instruction-item">
                <i class="bi bi-camera-video"></i>
                <span>Ambil foto Anda melalui kamera yang disediakan.</span>
              </div>
              <div class="instruction-item">
                <i class="bi bi-check2-circle"></i>
                <span>Klik tombol "Simpan Data" untuk menyelesaikan.</span>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="btn-group-custom">
            <a href="{{ route('tamu.create') }}" class="btn-custom btn-primary-custom">
              <i class="bi bi-pencil-square"></i>
              Lanjutkan Mengisi Buku Tamu
            </a>
            <a href="{{ url('/') }}" class="btn-custom btn-secondary-custom">
              <i class="bi bi-arrow-left"></i>
              Kembali
            </a>
          </div>

        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>