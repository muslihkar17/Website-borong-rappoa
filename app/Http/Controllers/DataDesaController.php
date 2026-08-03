<?php

namespace App\Http\Controllers;

use App\Models\Infografis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class DataDesaController extends Controller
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
     * Dashboard Data Desa - dengan cache
     */
    public function index()
    {
        $stats = Cache::remember('data_desa_stats', 1, function () {
            return [
                'infografis' => Infografis::count(),
            ];
        });
        
        return view('admin.data-desa.index', compact('stats'));
    }

    // ===================== INFOGRAFIS =====================
    public function infografisIndex()
    {
        $data = Infografis::orderBy('tahun', 'desc')->paginate(10);
        return view('admin.data-desa.infografis.index', compact('data'));
    }

    public function infografisCreate()
    {
        return view('admin.data-desa.infografis.create');
    }

    public function infografisStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'nullable|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'infografis_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/data-desa/infografis');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/data-desa/infografis/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $data['tanggal_publikasi'] = now();
        
        Infografis::create($data);
        
        Cache::forget('data_desa_stats');
        
        return redirect()->route('admin.data-desa.infografis')->with('success', 'Infografis berhasil ditambahkan!');
    }

    public function infografisEdit($id)
    {
        $item = Infografis::findOrFail($id);
        return view('admin.data-desa.infografis.edit', compact('item'));
    }

    public function infografisUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'nullable|string|max:4',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $item = Infografis::findOrFail($id);
        $data = $request->only(['judul', 'tahun', 'ringkasan']);
        
        if ($request->hasFile('file')) {
            $this->deleteOldFile($item->file_url);
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = 'infografis_' . time() . '_' . $originalName;
            $destinationPath = public_path('storage/data-desa/infografis');
            $this->ensureDirectoryExists($destinationPath);
            $file->move($destinationPath, $filename);
            $data['file_url'] = 'storage/data-desa/infografis/' . $filename;
            $data['nama_file_asli'] = $originalName;
        }
        
        $item->update($data);
        
        Cache::forget('data_desa_stats');
        
        return redirect()->route('admin.data-desa.infografis')->with('success', 'Infografis berhasil diperbarui!');
    }

    public function infografisDelete($id)
    {
        $item = Infografis::findOrFail($id);
        $this->deleteOldFile($item->file_url);
        $item->delete();
        
        Cache::forget('data_desa_stats');
        
        return redirect()->route('admin.data-desa.infografis')->with('success', 'Infografis berhasil dihapus!');
    }

    // ===================== DOWNLOAD PDF =====================
    public function downloadPDF($type, $id)
    {
        // Only infografis type is supported
        if ($type !== 'infografis') {
            abort(404, 'Tipe dokumen tidak ditemukan');
        }

        $item = Infografis::findOrFail($id);
        
        if (!$item->file_url) {
            abort(404, 'File tidak tersedia');
        }

        $filePath = public_path($item->file_url);
        
        if (!File::exists($filePath)) {
            abort(404, 'File tidak ditemukan');
        }

        $filename = $item->nama_file_asli ?? basename($item->file_url);
        
        return response()->download($filePath, $filename);
    }
}
