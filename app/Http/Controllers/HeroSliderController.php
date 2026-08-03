<?php

namespace App\Http\Controllers;

use App\Models\HeroSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class HeroSliderController extends Controller
{
    public function index()
    {
        try {
            $sliders = HeroSlider::orderBy('order')->get();
        } catch (\Exception $e) {
            // Jika database error, gunakan collection kosong
            $sliders = collect([]);
        }
        return view('admin.hero-slider', compact('sliders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            // Buat folder hero-sliders di public jika belum ada
            $folderPath = public_path('hero-sliders');
            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0755, true);
            }
            
            // Generate unique filename
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Upload langsung ke public/hero-sliders
            $file->move($folderPath, $filename);
            $imagePath = 'hero-sliders/' . $filename;

            $maxOrder = HeroSlider::max('order') ?? 0;

            HeroSlider::create([
                'image_path' => $imagePath,
                'title' => $request->title,
                'description' => $request->description,
                'order' => $maxOrder + 1,
                'is_active' => true,
            ]);

            // Clear hero slider cache
            Cache::forget('hero_sliders_active');

            return redirect()->back()->with('success', 'Slider berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Jika upload gagal, hapus file yang sudah ter-upload
            if (isset($imagePath)) {
                $fullPath = public_path($imagePath);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
            return redirect()->back()->with('error', 'Gagal menambahkan slider: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $slider = HeroSlider::findOrFail($id);
            
            // Delete image file dari public folder
            $fullPath = public_path($slider->image_path);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }

            $slider->delete();

            // Clear hero slider cache
            Cache::forget('hero_sliders_active');

            return redirect()->back()->with('success', 'Slider berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus slider: ' . $e->getMessage());
        }
    }

    public function updateOrder(Request $request)
    {
        $orders = $request->input('orders', []);
        
        foreach ($orders as $order => $id) {
            HeroSlider::where('id', $id)->update(['order' => $order + 1]);
        }

        // Clear hero slider cache
        Cache::forget('hero_sliders_active');

        return response()->json(['success' => true]);
    }

    public function toggleActive($id)
    {
        $slider = HeroSlider::findOrFail($id);
        $slider->is_active = !$slider->is_active;
        $slider->save();

        // Clear hero slider cache
        Cache::forget('hero_sliders_active');

        return redirect()->back()->with('success', 'Status slider diperbarui!');
    }
}
