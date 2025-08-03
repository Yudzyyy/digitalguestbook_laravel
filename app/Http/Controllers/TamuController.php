<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Exports\TamuExport;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class TamuController extends Controller
{

    public function index(Request $request)
    {
        $query = Tamu::query();

        // Filter berdasarkan periode dropdown
        if ($request->filled('periode')) {
            $periode = $request->periode;
            if ($periode == 'harian') {
                $query->whereDate('created_at', now());
            } elseif ($periode == 'mingguan') {
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($periode == 'bulanan') {
                $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            }
        }

        // Filter berdasarkan rentang tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        if ($request->filled('search_query')) {
            $searchQuery = $request->search_query;
            if ($request->filled('search_by')) {
                $searchBy = $request->search_by;
                if (in_array($searchBy, ['nama_lengkap', 'asal_instansi', 'jenis_identitas', 'nomor_identitas'])) {
                    // Lakukan pencarian spesifik pada kolom yang dipilih
                    $query->where($searchBy, 'like', '%' . $searchQuery . '%');
                }
            }      
            else {
                $query->where(function($q) use ($searchQuery) {
                    $q->where('nama_lengkap', 'like', '%' . $searchQuery . '%')
                      ->orWhere('asal_instansi', 'like', '%' . $searchQuery . '%')
                      ->orWhere('jenis_identitas', 'like', '%' . $searchQuery . '%')
                      ->orWhere('nomor_identitas', 'like', '%' . $searchQuery . '%');
                });
            }
        }

        $semua_tamu = $query->latest()->paginate(20)->withQueryString();

        // Menghitung statistik
        $tamuHariIni = Tamu::whereDate('created_at', now())->count();
        $tamuBulanIni = Tamu::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $totalTamu = Tamu::count();

        // Mengirim semua data ke view
        return view('tamu.daftartamu', compact('semua_tamu', 'tamuHariIni', 'tamuBulanIni', 'totalTamu'));
    }

    /**
     * Menampilkan form untuk tamu publik.
     */
    public function create()
    {
        return view('tamu.create');
    }

    /**
     * Menampilkan form untuk tamu internal.
     */
    public function createInternal()
    {
        return view('tamu.create_internal');
    }

    /**
     * Menampilkan halaman internal guestbook.
     */
    public function internalGuestbook()
    {
        return view('internal_guestbook');
    }

    /**
     * Menyimpan data tamu baru.
     */
    public function store(Request $request)
    {
        // Aturan validasi dasar
        $rules = [
            'nama_lengkap' => 'required|string|max:100',
            'asal_instansi' => 'required|string|max:100',
            'tujuan_kunjungan' => 'required|string|min:10',
            'kontak' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'jenis_identitas' => 'required|string|max:50',
            'nomor_identitas' => 'required|string|max:50',
            'foto_path' => 'required|string',
        ];

        // Jika ini adalah form internal, tambahkan aturan validasi untuk email
        if ($request->jenis_identitas === 'NIP BPK') {
            $rules['email'] = 'required|email|ends_with:@bpk.go.id';
        }

        // Jalankan validasi dengan pesan error kustom
        $validated = $request->validate($rules, [
            'tujuan_kunjungan.min' => 'Keperluan harus diisi minimal 10 karakter.',
            'foto_path.required' => 'Anda harus mengambil foto sebelum menyimpan data.',
            'email.ends_with' => 'Email harus menggunakan domain @bpk.go.id',
        ]);
        
        $fotoPath = null;
        if (!empty($validated['foto_path'])) {
            $imageData = $validated['foto_path'];
            if (Str::startsWith($imageData, 'data:image')) {
                @list($type, $imageData) = explode(';', $imageData);
                @list(, $imageData) = explode(',', $imageData);
                
                if ($imageData) {
                    $imageData = base64_decode($imageData);
                    $fotoName = 'tamu_' . time() . '_' . Str::random(5) . '.png';
                    Storage::disk('public')->put('photos/' . $fotoName, $imageData);
                    $fotoPath = 'photos/' . $fotoName;
                }
            }
        }
        $validated['foto_path'] = $fotoPath;

        Tamu::create($validated);
        
        // PERUBAHAN: Redirect ke halaman internal guestbook untuk tamu internal
        if ($validated['jenis_identitas'] === 'NIP BPK') {
            return redirect()->route('guestbook.internal')->with('success', 'Data tamu internal berhasil ditambahkan!');
        }

        return redirect()->route('guestbook.public')->with('success', 'Terima kasih, data kunjungan Anda telah berhasil direkam!');
    }

    /**
     * Menampilkan form edit yang sesuai.
     */
    public function edit(Tamu $tamu)
    {
        if ($tamu->jenis_identitas === 'NIP BPK') {
            return view('tamu.edit_internal', compact('tamu'));
        }

        return view('tamu.edit', compact('tamu'));
    }

    /**
     * Memperbarui data tamu.
     */
    public function update(Request $request, Tamu $tamu)
    {
        $rules = [
            'nama_lengkap' => 'required|string|max:100',
            'asal_instansi' => 'required|string|max:100',
            'tujuan_kunjungan' => 'required|string|min:10',
            'kontak' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'jenis_identitas' => 'nullable|string|max:50',
            'nomor_identitas' => 'nullable|string|max:50',
        ];

        if ($tamu->jenis_identitas === 'NIP BPK') {
             $rules['email'] = 'required|email|ends_with:@bpk.go.id';
        }

        $validated = $request->validate($rules);

        $tamu->update($validated);

        return redirect()->route('tamu.index')->with('success', 'Data pengunjung berhasil diperbarui.');
    }

    /**
     * Menghapus data tamu.
     */
    public function destroy(Tamu $tamu)
    {
        if ($tamu->foto_path && Storage::disk('public')->exists($tamu->foto_path)) {
            Storage::disk('public')->delete($tamu->foto_path);
        }

        $tamu->delete();

        return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil dihapus.');
    }
}