<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulir Buku Tamu - BPK DIY</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pages/create.css') }}">
</head>
<body>

  <header class="header">
    <div class="container">
      <div class="logo-section">
        <img src="{{ asset('images/lambang-bpk.png') }}" alt="Lambang BPK" class="logo-bpk">
        <div class="header-text">
          <h1>BADAN PEMERIKSA KEUANGAN</h1>
          <div class="subtitle">Perwakilan Provinsi Daerah Istimewa Yogyakarta</div>
        </div>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="main-card">
        <div class="card-header-custom">
            <h2><i class="bi bi-person-lines-fill"></i>Formulir Kunjungan Tamu</h2>
        </div>
        <div class="card-body-custom">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form id="guestForm" action="{{ route('tamu.store') }}" method="POST">
                @csrf
                <div class="row g-4">
                  <div class="col-lg-8">
                    <div class="form-section">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label"><i class="bi bi-person-fill"></i>Nama Lengkap</label>
                          <input type="text" name="nama_lengkap" class="form-control" required placeholder="Masukkan nama lengkap Anda">
                        </div>
                        <div class="col-md-6">
                          <label class="form-label"><i class="bi bi-building"></i>Asal Instansi</label>
                          <input type="text" name="asal_instansi" class="form-control" required placeholder="Nama instansi/perusahaan">
                        </div>
                        <div class="col-md-6">
                          <label class="form-label"><i class="bi bi-envelope-fill"></i>Email (Opsional)</label>
                          <input type="email" name="email" class="form-control" placeholder="nama@email.com">
                        </div>
                        <div class="col-md-6">
                          <label class="form-label"><i class="bi bi-telephone-fill"></i>Telepon/HP (Opsional)</label>
                          <input type="text" name="kontak" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                          <label class="form-label"><i class="bi bi-card-text"></i>Tanda Pengenal & Nomor</label>
                          <div class="input-group">
                            <select name="jenis_identitas" class="form-select" style="max-width: 140px;" required>
                              <option value="" disabled selected>Pilih Jenis...</option>
                              <option value="KTP">KTP</option>
                              <option value="SIM">SIM</option>
                              <option value="Paspor">Paspor</option>
                            </select>
                            <input type="text" name="nomor_identitas" class="form-control" placeholder="Nomor Identitas" required>
                          </div>
                        </div>
                        <div class="col-12">
                          <label class="form-label"><i class="bi bi-chat-dots-fill"></i>Keperluan Kunjungan</label>
                          <textarea name="tujuan_kunjungan" class="form-control" rows="3" required placeholder="Jelaskan secara detail keperluan kunjungan Anda ke BPK DIY..."></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-lg-4">
                    <div class="camera-section">
                      <h6><i class="bi bi-camera-fill me-2"></i>Ambil Foto Diri</h6>
                      <video id="video" autoplay></video>
                      <canvas id="canvas" style="display:none;"></canvas>
                      <input type="hidden" name="foto_path" id="image_data">
                      
                      <div id="photo-success-alert" class="alert alert-success d-none">
                        <i class="bi bi-check-circle-fill me-2"></i>Foto berhasil diambil!
                      </div>
              
                      <div id="photo-error-alert" class="alert alert-danger d-none">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Anda harus mengambil foto terlebih dahulu.
                      </div>

                      <button type="button" class="btn btn-custom btn-photo" onclick="ambilFoto()">
                        <i class="bi bi-camera"></i>Ambil Foto
                      </button>
                    </div>
                  </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('guestbook.public') }}" class="btn btn-custom btn-back">
                        <i class="bi bi-arrow-left"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-custom btn-save">
                        <i class="bi bi-save"></i>Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            document.getElementById('guestForm').reset();
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            if (video && canvas) {
                video.style.display = 'block';
                canvas.style.display = 'none';
            }
        }
    });

 
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const image_data = document.getElementById('image_data');
    if (video && canvas && image_data) {
        const context = canvas.getContext('2d');
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: true })
            .then((stream) => { video.srcObject = stream; })
            .catch((err) => { console.error("Tidak bisa akses kamera: ", err); });
        }
        function ambilFoto() {
          canvas.style.display = 'block';
          video.style.display = 'none';
          canvas.width = video.videoWidth;
          canvas.height = video.videoHeight;
          context.translate(canvas.width, 0);
          context.scale(-1, 1);
          context.drawImage(video, 0, 0, canvas.width, canvas.height);
          const dataURL = canvas.toDataURL('image/png');
          image_data.value = dataURL;
          
         const photoAlert = document.getElementById('photo-success-alert');
          if (photoAlert) {
              photoAlert.classList.remove('d-none');
              // Sembunyikan notifikasi setelah 3 detik
              setTimeout(() => {
                  photoAlert.classList.add('d-none');
              }, 3000);
          }
        }
    }
  </script>
  </body>
</html>