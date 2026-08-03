<?php

namespace App\Http\Controllers;

use App\Models\APBDesa;
use App\Models\RealisasiAPB;
use App\Models\RPJMDES;
use App\Models\RKPD;
use App\Models\Transparansi;
use App\Models\ProgramMasukDesa;
use App\Models\Pembagunan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class PublikasiController extends Controller
{
    /**
     * Helper untuk membuat folder jika belum ada
     */
    private function ensureDirectoryExists($path)
    {
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true, true);
        }
    }

    /**
     * Helper untuk menghapus file lama
     */
    private function deleteOldFile($fileUrl)
    {
        if ($fileUrl) {
            $oldPath = public_path($fileUrl);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
        }
    }

    /**
     * Dashboard Publikasi - dengan cache
     */
    public function index()
    {
        $stats = Cache::remember('publikasi_stats', 1, function () {
            return [
                'apb_desa' => APBDesa::count(),
                'realisasi_apb' => RealisasiAPB::count(),
                'rpjmdes' => RPJMDES::count(),
                'rkpd' => RKPD::count(),
                'transparansi' => Transparansi::count(),
                'program_masuk_desa' => ProgramMasukDesa::count(),
                'pembagunan' => Pembagunan::count(),
            ];
        });
        
        return view('admin.publikasi.index', compact('stats'));
    }

    // ===================== APB DESA =====================
    public function apbDesaIndex()
    {
        $data = APBDesa::orderBy('tahun', 'desc')->paginate(10);
        return view('admin.publikasi.apb-desa.index', compact('data'));
    }

    public function apbDesaCreate()
    {
        return view('admin.publikasi.apb-desa.create');
    }

    public function apbDesaStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'apb_desa_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/apb-desa');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/apb-desa/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        APBDesa::create($data);
        
        Cache::forget('publikasi_stats');
        
        return redirect()->route('admin.publikasi.apb-desa')->with('success', 'APB Desa berhasil ditambahkan!');
    }

    public function apbDesaEdit($id)
    {
        $item = APBDesa::findOrFail($id);
        return view('admin.publikasi.apb-desa.edit', compact('item'));
    }

    public function apbDesaUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = APBDesa::findOrFail($id);
        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'apb_desa_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/apb-desa');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/apb-desa/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.apb-desa')->with('success', 'APB Desa berhasil diupdate!');
    }

    public function apbDesaDelete($id)
    {
        $item = APBDesa::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        return redirect()->route('admin.publikasi.apb-desa')->with('success', 'APB Desa berhasil dihapus!');
    }

    // ===================== REALISASI APB =====================
    public function realisasiApbIndex()
    {
        $data = RealisasiAPB::orderBy('tahun', 'desc')->paginate(10);
        return view('admin.publikasi.realisasi-apb.index', compact('data'));
    }

    public function realisasiApbCreate()
    {
        return view('admin.publikasi.realisasi-apb.create');
    }

    public function realisasiApbStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'realisasi_apb_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/realisasi-apb');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/realisasi-apb/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        RealisasiAPB::create($data);
        
        return redirect()->route('admin.publikasi.realisasi-apb')->with('success', 'Realisasi APB berhasil ditambahkan!');
    }

    public function realisasiApbEdit($id)
    {
        $item = RealisasiAPB::findOrFail($id);
        return view('admin.publikasi.realisasi-apb.edit', compact('item'));
    }

    public function realisasiApbUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = RealisasiAPB::findOrFail($id);
        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'realisasi_apb_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/realisasi-apb');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/realisasi-apb/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.realisasi-apb')->with('success', 'Realisasi APB berhasil diupdate!');
    }

    public function realisasiApbDelete($id)
    {
        $item = RealisasiAPB::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        return redirect()->route('admin.publikasi.realisasi-apb')->with('success', 'Realisasi APB berhasil dihapus!');
    }

    // ===================== RPJMDES =====================
    public function rpjmdesIndex()
    {
        $data = RPJMDES::orderBy('tahun', 'desc')->paginate(10);
        return view('admin.publikasi.rpjmdes.index', compact('data'));
    }

    public function rpjmdesCreate()
    {
        return view('admin.publikasi.rpjmdes.create');
    }

    public function rpjmdesStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'rpjmdes_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/rpjmdes');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/rpjmdes/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        RPJMDES::create($data);
        
        return redirect()->route('admin.publikasi.rpjmdes')->with('success', 'RPJMDES berhasil ditambahkan!');
    }

    public function rpjmdesEdit($id)
    {
        $item = RPJMDES::findOrFail($id);
        return view('admin.publikasi.rpjmdes.edit', compact('item'));
    }

    public function rpjmdesUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = RPJMDES::findOrFail($id);
        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'rpjmdes_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/rpjmdes');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/rpjmdes/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.rpjmdes')->with('success', 'RPJMDES berhasil diupdate!');
    }

    public function rpjmdesDelete($id)
    {
        $item = RPJMDES::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        return redirect()->route('admin.publikasi.rpjmdes')->with('success', 'RPJMDES berhasil dihapus!');
    }

    // ===================== RKPD =====================
    public function rkpdIndex()
    {
        $data = RKPD::orderBy('tahun', 'desc')->paginate(10);
        return view('admin.publikasi.rkpd.index', compact('data'));
    }

    public function rkpdCreate()
    {
        return view('admin.publikasi.rkpd.create');
    }

    public function rkpdStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'rkpd_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/rkpd');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/rkpd/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        RKPD::create($data);
        
        return redirect()->route('admin.publikasi.rkpd')->with('success', 'RKPD berhasil ditambahkan!');
    }

    public function rkpdEdit($id)
    {
        $item = RKPD::findOrFail($id);
        return view('admin.publikasi.rkpd.edit', compact('item'));
    }

    public function rkpdUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = RKPD::findOrFail($id);
        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'rkpd_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/rkpd');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/rkpd/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.rkpd')->with('success', 'RKPD berhasil diupdate!');
    }

    public function rkpdDelete($id)
    {
        $item = RKPD::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        return redirect()->route('admin.publikasi.rkpd')->with('success', 'RKPD berhasil dihapus!');
    }

    // ===================== TRANSPARANSI =====================
    public function transparansiIndex()
    {
        $data = Transparansi::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.publikasi.transparansi.index', compact('data'));
    }

    public function transparansiCreate()
    {
        return view('admin.publikasi.transparansi.create');
    }

    public function transparansiStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'kategori', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'transparansi_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/transparansi');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/transparansi/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        Transparansi::create($data);
        
        return redirect()->route('admin.publikasi.transparansi')->with('success', 'Transparansi berhasil ditambahkan!');
    }

    public function transparansiEdit($id)
    {
        $item = Transparansi::findOrFail($id);
        return view('admin.publikasi.transparansi.edit', compact('item'));
    }

    public function transparansiUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = Transparansi::findOrFail($id);
        $data = $request->only(['judul', 'kategori', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'transparansi_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/transparansi');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/transparansi/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.transparansi')->with('success', 'Transparansi berhasil diupdate!');
    }

    public function transparansiDelete($id)
    {
        $item = Transparansi::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        return redirect()->route('admin.publikasi.transparansi')->with('success', 'Transparansi berhasil dihapus!');
    }

    // ===================== PROGRAM MASUK DESA =====================
    public function programMasukDesaIndex()
    {
        $data = ProgramMasukDesa::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.publikasi.program-masuk-desa.index', compact('data'));
    }

    public function programMasukDesaCreate()
    {
        return view('admin.publikasi.program-masuk-desa.create');
    }

    public function programMasukDesaStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'kategori', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'program_masuk_desa_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/program-masuk-desa');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/program-masuk-desa/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        ProgramMasukDesa::create($data);
        
        return redirect()->route('admin.publikasi.program-masuk-desa')->with('success', 'Program Masuk Desa berhasil ditambahkan!');
    }

    public function programMasukDesaEdit($id)
    {
        $item = ProgramMasukDesa::findOrFail($id);
        return view('admin.publikasi.program-masuk-desa.edit', compact('item'));
    }

    public function programMasukDesaUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = ProgramMasukDesa::findOrFail($id);
        $data = $request->only(['judul', 'kategori', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'program_masuk_desa_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/program-masuk-desa');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/program-masuk-desa/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.program-masuk-desa')->with('success', 'Program Masuk Desa berhasil diupdate!');
    }

    public function programMasukDesaDelete($id)
    {
        $item = ProgramMasukDesa::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        return redirect()->route('admin.publikasi.program-masuk-desa')->with('success', 'Program Masuk Desa berhasil dihapus!');
    }

    // ===================== PEMBANGUNAN =====================
    public function pembagunanIndex()
    {
        $data = Pembagunan::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.publikasi.pembagunan.index', compact('data'));
    }

    public function pembagunanCreate()
    {
        return view('admin.publikasi.pembagunan.create');
    }

    public function pembagunanStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $data = $request->only(['judul', 'kategori', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'pembagunan_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/pembagunan');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/pembagunan/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarName = 'pembagunan_img_' . time() . '_' . $gambar->getClientOriginalName();
            $destinationPath = public_path('storage/publikasi/pembagunan');
            $this->ensureDirectoryExists($destinationPath);
            $gambar->move($destinationPath, $gambarName);
            $data['gambar'] = 'publikasi/pembagunan/' . $gambarName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        Pembagunan::create($data);
        
        return redirect()->route('admin.publikasi.pembagunan')->with('success', 'Pembangunan berhasil ditambahkan!');
    }

    public function pembagunanEdit($id)
    {
        $item = Pembagunan::findOrFail($id);
        return view('admin.publikasi.pembagunan.edit', compact('item'));
    }

    public function pembagunanUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $item = Pembagunan::findOrFail($id);
        $data = $request->only(['judul', 'kategori', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'pembagunan_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/publikasi/pembagunan');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/publikasi/pembagunan/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        if ($request->hasFile('gambar')) {
            if ($item->gambar) {
                $oldGambar = public_path('storage/' . $item->gambar);
                if (File::exists($oldGambar)) {
                    File::delete($oldGambar);
                }
            }
            
            $gambar = $request->file('gambar');
            $gambarName = 'pembagunan_img_' . time() . '_' . $gambar->getClientOriginalName();
            $destinationPath = public_path('storage/publikasi/pembagunan');
            $this->ensureDirectoryExists($destinationPath);
            $gambar->move($destinationPath, $gambarName);
            $data['gambar'] = 'publikasi/pembagunan/' . $gambarName;
        }
        
        $item->update($data);
        
        return redirect()->route('admin.publikasi.pembagunan')->with('success', 'Pembangunan berhasil diupdate!');
    }

    public function pembagunanDelete($id)
    {
        $item = Pembagunan::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        
        if ($item->gambar) {
            $gambarPath = public_path('storage/' . $item->gambar);
            if (File::exists($gambarPath)) {
                File::delete($gambarPath);
            }
        }
        
        $item->delete();
        
        return redirect()->route('admin.publikasi.pembagunan')->with('success', 'Pembangunan berhasil dihapus!');
    }

    // ===================== DOWNLOAD PDF =====================
    /**
     * Download PDF dengan nama file asli
     */
    public function downloadPDF($type, $id)
    {
        $model = $this->getModelByType($type);
        if (!$model) {
            abort(404, 'Tipe publikasi tidak valid');
        }
        
        $item = $model::findOrFail($id);
        
        if (!$item->file_url) {
            abort(404, 'File tidak ditemukan');
        }
        
        $filePath = public_path($item->file_url);
        
        if (!file_exists($filePath)) {
            abort(404, 'File tidak ada di server');
        }
        
        // Gunakan nama file asli jika ada, jika tidak gunakan dari judul
        $downloadName = $item->nama_file_asli ?? ($item->judul . '.pdf');
        
        // Pastikan ekstensi .pdf ada
        if (!str_ends_with(strtolower($downloadName), '.pdf')) {
            $downloadName .= '.pdf';
        }
        
        return response()->download($filePath, $downloadName);
    }

    /**
     * Helper untuk mendapatkan model berdasarkan tipe
     */
    private function getModelByType($type)
    {
        $models = [
            'apb-desa' => APBDesa::class,
            'realisasi-apb' => RealisasiAPB::class,
            'rpjmdes' => RPJMDES::class,
            'rkpd' => RKPD::class,
            'transparansi' => Transparansi::class,
            'program-masuk-desa' => ProgramMasukDesa::class,
            'pembagunan' => Pembagunan::class,
        ];
        
        return $models[$type] ?? null;
    }
}
