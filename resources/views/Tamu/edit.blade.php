<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Data Pengunjung - BPK DIY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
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
    }
    .header {
      background: var(--bpk-white);
      border-bottom: 5px solid var(--bpk-gold);
      padding: 15px 0;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .logo-section { display: flex; align-items: center; justify-content: flex-start; gap: 20px; }
    .logo-bpk { width: 70px; height: 70px; }
    .header-text h1 {
      font-family: 'Merriweather', serif;
      color: var(--bpk-dark-brown); font-weight: 700; font-size: 1.6rem; margin-bottom: 0;
    }
    .header-text .subtitle { color: #666; font-size: 0.9rem; }
    .main-card {
      background: var(--bpk-white);
      border-radius: 15px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
      border: 1px solid #ddd;
      margin-top: 40px;
      margin-bottom: 40px;
    }
    .card-header-custom {
      background-color: var(--bpk-dark-brown);
      color: var(--bpk-white);
      padding: 20px 30px;
      border-bottom: 5px solid var(--bpk-gold);
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
    .card-header-custom h2 {
        font-family: 'Merriweather', serif;
        font-size: 1.8rem;
        margin: 0;
    }
    .card-body-custom { padding: 30px; }
    .form-label { font-weight: 600; color: #555; }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 12px 15px;
    }
    .form-control:focus, .form-select:focus {
      border-color: var(--bpk-gold);
      box-shadow: 0 0 0 0.2rem rgba(197, 165, 106, 0.25);
    }
    .btn-custom {
      border: none; padding: 12px 25px;
      border-radius: 8px; font-weight: 600; font-size: 1rem;
      display: inline-flex; align-items: center; justify-content: center;
      gap: 8px; transition: all 0.3s ease; text-decoration: none;
    }
    .btn-save { background-color: var(--bpk-dark-brown); color: var(--bpk-white); }
    .btn-back { background-color: #f1f1f1; color: var(--bpk-dark-brown); border: 1px solid #ccc; }
    .current-photo { width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 3px solid #eee; }
  </style>
</head>
<body>

  <header class="header">
  <div class="container-fluid px-4">
    <div class="logo-section">
      <img src="{{ asset('images/lambang-bpk.png') }}" alt="Lambang BPK" class="logo-bpk">
      <div class="header-text text-start">
        <h1>BADAN PEMERIKSA KEUANGAN RI</h1>
        <div class="subtitle">Perwakilan Provinsi Daerah Istimewa Yogyakarta</div>
      </div>
    </div>
  </div>
  </header>

  <div class="container">
    <div class="main-card">
        <div class="card-header-custom">
            <h2>Edit Data Pengunjung</h2>
        </div>
        <div class="card-body-custom">
            <form action="{{ route('tamu.update', $tamu->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                  <div class="col-lg-8">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required value="{{ old('nama_lengkap', $tamu->nama_lengkap) }}">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Asal Instansi</label>
                        <input type="text" name="asal_instansi" class="form-control" required value="{{ old('asal_instansi', $tamu->asal_instansi) }}">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $tamu->email) }}">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon/HP</label>
                        <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $tamu->kontak) }}">
                      </div>
                      
                      {{-- KODE BARU UNTUK IDENTITAS --}}
                      <div class="col-md-12 mb-3">
                        <label class="form-label">Tanda Pengenal & Nomor</label>
                        <div class="input-group">
                          <select name="jenis_identitas" class="form-select" style="max-width: 120px;">
                            <option value="KTP" {{ $tamu->jenis_identitas == 'KTP' ? 'selected' : '' }}>KTP</option>
                            <option value="SIM" {{ $tamu->jenis_identitas == 'SIM' ? 'selected' : '' }}>SIM</option>
                            <option value="Paspor" {{ $tamu->jenis_identitas == 'Paspor' ? 'selected' : '' }}>Paspor</option>
                            <option value="NUP BPK" {{ $tamu->jenis_identitas == 'NUP BPK' ? 'selected' : '' }}>NUP BPK</option>
                          </select>
                          <input type="text" name="nomor_identitas" class="form-control" placeholder="Nomor Identitas" value="{{ old('nomor_identitas', $tamu->nomor_identitas) }}">
                        </div>
                      </div>
                      {{-- AKHIR KODE BARU --}}

                      <div class="col-md-12 mb-3">
                        <label class="form-label">Keperluan</label>
                        <textarea name="tujuan_kunjungan" class="form-control" rows="3" required>{{ old('tujuan_kunjungan', $tamu->tujuan_kunjungan) }}</textarea>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 text-center">
                    <label class="form-label">Foto Saat Ini</label>
                    @if($tamu->foto_path)
                        <img src="{{ asset('storage/' . $tamu->foto_path) }}" alt="Foto {{ $tamu->nama_lengkap }}" class="current-photo">
                    @else
                        <p class="text-muted"><em>Tidak ada foto.</em></p>
                    @endif
                  </div>
                </div>
                <hr class="my-4">
                <div class="text-end">
                    <a href="{{ route('tamu.index') }}" class="btn btn-custom btn-back me-2">
                        <i class="bi bi-x-circle me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-custom btn-save">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
              </form>
        </div>
    </div>
  </div>

</body>
</html>
