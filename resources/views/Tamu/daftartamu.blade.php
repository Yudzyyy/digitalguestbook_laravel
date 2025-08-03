<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Buku Tamu BPK DIY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pages/daftartamu.css') }}">
</head>
<body>

<header class="header">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="logo-section d-flex align-items-center">
            <img src="{{ asset('images/lambang-bpk.png') }}" alt="Lambang BPK" class="logo-bpk">
            <div class="header-text ms-3">
                <h1>BADAN PEMERIKSA KEUANGAN RI</h1>
                <div class="subtitle">Perwakilan Provinsi Daerah Istimewa Yogyakarta</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-logout">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </button>
        </form>
    </div>
</header>

<div class="container-custom">
    <div class="header-title d-flex justify-content-between align-items-center">
        <h1 class="h2">Dashboard Rekap Data Pengunjung</h1>
        <a href="{{ route('tamu.create_internal') }}" class="btn btn-dark">
            <i class="bi bi-plus-circle me-2"></i>Tambah Data Internal
        </a>
    </div>

   
    <div class="modern-stats">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="modern-stat-card card-day animate-fade-in">
                    <div class="stat-icon icon-day">
                        <i class="bi bi-calendar-day"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $tamuHariIni }}</div>
                        <p class="stat-label">Kunjungan Hari Ini</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="modern-stat-card card-month animate-fade-in">
                    <div class="stat-icon icon-month">
                        <i class="bi bi-calendar-month"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $tamuBulanIni }}</div>
                        <p class="stat-label">Kunjungan Bulan Ini</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="modern-stat-card card-total animate-fade-in">
                    <div class="stat-icon icon-total">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $totalTamu }}</div>
                        <p class="stat-label">Total Semua Kunjungan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

  
    <form method="GET" action="{{ route('tamu.index') }}" class="modern-search-form animate-fade-in">
        <div class="search-form-content">
            <h3 class="search-form-title">
                <i class="bi bi-search me-2"></i>
                Pencarian Cepat
            </h3>
            
            <div class="row g-4 align-items-end">
                <div class="col-md-3">
                    <label for="periode" class="form-label">
                        <i class="bi bi-calendar-range me-1"></i>
                        Periode
                    </label>
                    <div class="input-group-modern">
                        <select name="periode" id="periode" class="form-select">
                            <option value="">Semua Periode</option>
                            <option value="harian" {{ request('periode') == 'harian' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="mingguan" {{ request('periode') == 'mingguan' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="bulanan" {{ request('periode') == 'bulanan' ? 'selected' : '' }}>Bulan Ini</option>
                        </select>
                        <i class="bi bi-chevron-down input-icon"></i>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <label for="search_by" class="form-label">
                        <i class="bi bi-funnel me-1"></i>
                        Kategori
                    </label>
                    <div class="input-group-modern">
                        <select name="search_by" id="search_by" class="form-select">
                            <option value="">Cari Berdasarkan...</option>
                            <option value="nama_lengkap" {{ request('search_by') == 'nama_lengkap' ? 'selected' : '' }}>Nama Pengunjung</option>
                            <option value="asal_instansi" {{ request('search_by') == 'asal_instansi' ? 'selected' : '' }}>Asal Instansi</option>
                            <option value="jenis_identitas" {{ request('search_by') == 'jenis_identitas' ? 'selected' : '' }}>Jenis Identitas</option>
                            <option value="nomor_identitas" {{ request('search_by') == 'nomor_identitas' ? 'selected' : '' }}>Nomor Identitas</option>
                        </select>
                        <i class="bi bi-chevron-down input-icon"></i>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label for="search_query_1" class="form-label">
                        <i class="bi bi-search me-1"></i>
                        Kata Kunci
                    </label>
                    <div class="input-group-modern">
                        <input type="text" 
                               name="search_query" 
                               id="search_query_1" 
                               class="form-control" 
                               placeholder="Masukkan kata kunci..." 
                               value="{{ request('search_query') }}">
                        <i class="bi bi-search input-icon"></i>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-modern-search w-100">
                        <i class="bi bi-search me-2"></i>
                        Cari
                    </button>
                </div>
            </div>
        </div>
    </form>

  
    <form method="GET" action="{{ route('tamu.index') }}" class="modern-search-form animate-fade-in">
        <div class="search-form-content">
            <h3 class="search-form-title">
                <i class="bi bi-funnel me-2"></i>
                Filter Berdasarkan Tanggal
            </h3>
            
            <div class="row g-4 align-items-end">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">
                        <i class="bi bi-calendar-event me-1"></i>
                        Dari Tanggal
                    </label>
                    <div class="input-group-modern">
                        <input type="date" 
                               name="start_date" 
                               id="start_date" 
                               class="form-control" 
                               value="{{ request('start_date') }}">
                        <i class="bi bi-calendar3 input-icon"></i>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <label for="end_date" class="form-label">
                        <i class="bi bi-calendar-check me-1"></i>
                        Sampai Tanggal
                    </label>
                    <div class="input-group-modern">
                        <input type="date" 
                               name="end_date" 
                               id="end_date" 
                               class="form-control" 
                               value="{{ request('end_date') }}">
                        <i class="bi bi-calendar3 input-icon"></i>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label for="search_query_2" class="form-label">
                        <i class="bi bi-search me-1"></i>
                        Cari Kata Kunci
                    </label>
                    <div class="input-group-modern">
                        <input type="text" 
                               name="search_query" 
                               id="search_query_2" 
                               class="form-control" 
                               placeholder="Cari nama, instansi, dll..." 
                               value="{{ request('search_query') }}">
                        <i class="bi bi-search input-icon"></i>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-modern-search w-100">
                        <i class="bi bi-funnel-fill me-2"></i>
                        Filter
                    </button>
                </div>
            </div>
        </div>
    </form>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Pengunjung</th>
                    <th class="text-center">Asal Instansi</th>
                    <th class="text-center">Keperluan</th>
                    <th class="text-center">No. HP</th>
                    <th class="text-center">Identitas</th>
                    <th class="text-center">Waktu Masuk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($semua_tamu as $tamu)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/' . $tamu->foto_path) }}" 
                                     class="guest-photo me-3" 
                                     alt="Foto {{ $tamu->nama_lengkap }}"
                                     role="button"
                                     tabindex="0"
                                     onclick="openImageModal('{{ asset('storage/' . $tamu->foto_path) }}')"
                                     onkeydown="if(event.key === 'Enter') openImageModal('{{ asset('storage/' . $tamu->foto_path) }}')">
                                <div>
                                    <div class="fw-bold">{{ $tamu->nama_lengkap }}</div>
                                    <div class="text-muted-small">{{ $tamu->email ?? $tamu->kontak }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $tamu->asal_instansi }}</td>
                        <td>{{ $tamu->tujuan_kunjungan }}</td>
                        <td class="text-center">{{ $tamu->kontak }}</td>
                        <td class="text-center">
                            <div class="fw-bold">{{ $tamu->jenis_identitas ?? 'Publik' }}</div>
                            <div class="text-muted-small">{{ $tamu->nomor_identitas ?? '-' }}</div>
                        </td>
                        <td class="text-center">{{ $tamu->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-center action-buttons">
                            <a href="{{ route('tamu.edit', $tamu->id) }}" class="btn btn-edit btn-sm">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('tamu.destroy', $tamu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data pengunjung.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $semua_tamu->links() }}
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <img id="modalImage" src="" class="img-fluid rounded shadow-lg" alt="Foto pengunjung">
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openImageModal(imagePath) {
        const modalImage = document.getElementById('modalImage');
        modalImage.src = imagePath;
        modalImage.alt = "Foto pengunjung - " + imagePath.split('/').pop();
        
        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
        imageModal.show();
    }
</script>

</body>
</html>