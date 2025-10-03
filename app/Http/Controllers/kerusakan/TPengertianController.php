<?php

namespace App\Http\Controllers\kerusakan;

use App\Models\MDokumenPengertian;
use App\Models\MPengertian;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class TPengertianController extends Controller
{
    /**
     * Menampilkan daftar pengertian
     */
    public function index()
    {
        $pengertian = MPengertian::with('dokumen')->get();

        return view('content.pages.master-pengertian.pengertian', compact('pengertian'));
    }

    public function dataTablePengertian(Request $request)
    {
        $query = MPengertian::with('dokumen');
        // dd($query);

        return DataTables::of($query)
            ->addColumn('media', function ($row) {
                if ($row->dokumen->isEmpty()) {
                    return '-';
                }

                $html = '';
                foreach ($row->dokumen as $dokumen) {
                    $filePath = Storage::url($dokumen->file_dokumen);
                    if (Str::endsWith($dokumen->file_dokumen, ['.jpg', '.jpeg', '.png'])) {
                        $html .= "<img src='{$filePath}' alt='Gambar' style='max-width: 150px; margin: 5px;'>";
                    } elseif (Str::endsWith($dokumen->file_dokumen, ['.mp4'])) {
                        $html .= "<video controls style='max-width: 200px; margin: 5px;'>
                                    <source src='{$filePath}' type='video/mp4'>
                                    Browser tidak support video
                                </video>";
                    }
                }

                return $html;
            })
            ->rawColumns(['media']) 
            ->make(true);
    }

    /**
     * Menampilkan daftar pengertian
     */
    public function indexUser()
    {
        $pengertian = MPengertian::select('id_pengertian', 'kata')->get();

        $grouped = collect(range('A', 'Z'))->mapWithKeys(function ($letter) use ($pengertian) {
            $filtered = $pengertian->filter(function ($item) use ($letter) {
                return strtoupper(Str::substr($item->kata, 0, 1)) === $letter;
            })->map(function ($item) {
                return [
                    'id_pengertian' => $item->id_pengertian,
                    'kata' => $item->kata
                ];
            })->values();

            return [$letter => $filtered];
        });

        return view('content.pages.pengertian', compact('grouped'));
    }

    /**
     * Menampilkan detail pengertian
     */
    public function detailUser($id)
    {
         // Ambil data pengertian berdasarkan ID
        $pengertian = MPengertian::with('dokumen')->where('id_pengertian', $id)->first();

        // return response()->json($pengertian);
        // Return view dengan data pengertian
        return view('content.pages.detail-pengertian', compact('pengertian'));
    }

    /**
     * Menyimpan pengertian baru
     */
    public function store(Request $request)
    {
        // Validasi request
        $validated = $request->validate([
            'kata' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'dokumen' => 'nullable|array',
            'dokumen.*' => 'file|mimes:jpg,jpeg,png,mp4|max:102400',
        ]);

        // dd($validated['deskripsi']);

        // Simpan data pengertian
        $pengertian = MPengertian::create([
            'kata' => $validated['kata'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        // Cek dan simpan file dokumen jika ada
        if ($request->hasFile('dokumen')) {
            foreach ($request->file('dokumen') as $file) {
                $path = $file->store('dokumen-pengertian', 'public');

                MDokumenPengertian::create([
                    'id_pengertian' => $pengertian->id_pengertian,
                    'file_dokumen' => $path,
                ]);
            }
        }


        return redirect()->route('pengertian.index')->with('success', 'Pengertian berhasil disimpan!');
    }

    /**
     * Memperbarui data pengertian
     */
    public function update(Request $request, $id)
    {
        // Validasi
        $validated = $request->validate([
            'kata' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'dokumen' => 'nullable|array',
            'dokumen.*' => 'file|mimes:jpg,jpeg,png,mp4,pdf|max:102400',
        ]);

        // Temukan dan update pengertian
        $pengertian = MPengertian::findOrFail($id);
        $pengertian->update([
            'kata' => $validated['kata'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        // Jika upload file baru, hapus yang lama dan simpan yang baru
        if ($request->hasFile('dokumen')) {
            // Hapus semua dokumen lama
            foreach ($pengertian->dokumen as $dok) {
                Storage::disk('public')->delete($dok->file_dokumen);
                $dok->delete();
            }

            // Upload baru
            foreach ($validated['dokumen'] as $file) {
                $path = $file->store('dokumen-pengertian', 'public');
                MDokumenPengertian::create([
                    'id_pengertian' => $pengertian->id_pengertian,
                    'file_dokumen' => $path,
                ]);
            }
        }

        return redirect()->route('pengertian.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Menghapus pengertian
     */
    public function destroy($id)
    {
        // Cari data pengertian berdasarkan ID
        $pengertian = MPengertian::findOrFail($id);

        // Hapus semua dokumen dari storage dan database
        foreach ($pengertian->dokumen as $dokumen) {
            Storage::disk('public')->delete($dokumen->file_dokumen);
            $dokumen->delete();
        }

        // Hapus data pengertian
        $pengertian->delete();

        return redirect()->route('pengertian.index')->with('success', 'Pengertian dan dokumen terkait berhasil dihapus!');
    }
}