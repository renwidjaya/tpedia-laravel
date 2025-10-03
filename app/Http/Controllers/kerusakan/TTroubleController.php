<?php

namespace App\Http\Controllers\kerusakan;

use App\Models\MDokumenPeriksa;
use App\Models\MTrouble;
use App\Models\MLangkahPeriksa;
use App\Models\MPengertian;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class TTroubleController extends Controller
{
    public function index(Request $request)
    {
        $query = MTrouble::query();

        // Search berdasarkan kerusakan atau sistem_operasi
        if ($request->has('search') && $request->search != '') {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('kerusakan', 'like', "%{$search}%")
                  ->orWhere('sistem_operasi', 'like', "%{$search}%");
            });
        }

        // Pagination 10 data per halaman
        $troubles = $query->orderBy('created_at', 'desc')->paginate(6);

        // Jika request AJAX (load more), kembalikan partial view
        if ($request->ajax()) {
            return view('_partials.trouble-cards', compact('troubles'))->render();
        }

        return view('content.pages.home', compact('troubles'));
    }

    public function dataTablesKerusakan(Request $request)
    {
        $query = MTrouble::query();

        return DataTables::eloquent($query)
            ->editColumn('created_at', function ($row) {
                return Carbon::parse($row->created_at)->translatedFormat('d F Y'); 
            })
            ->toJson();
    }

    public function detail($id)
    {
        $trouble = MTrouble::with('langkah_periksa.dokumen_periksa')->findOrFail($id);

        // return response()->json($trouble);
        return view('content.pages.detail-kerusakan', compact('trouble'));
    }

    public function adminDasboard()
    {
        // Hitung total pengertian
        $totalPengertian = MPengertian::count();

        // Hitung total trouble
        $totalTrouble = MTrouble::count();

        return view('content.pages.pages-home', compact('totalPengertian', 'totalTrouble'));
    }

    public function adminTroubleList()
    {
        $troubles = DB::table('t_trouble')->orderBy('created_at', 'desc')->get();
        return view('content.pages.master-kerusakan.kerusakan', compact('troubles'));
    }    

    public function adminTroubleStore(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'kerusakan' => 'required|string|max:255',
            'tructive' => 'nullable|string|max:255',
            'sistem_operasi' => 'nullable|string|max:255',
        ]);

        // Simpan ke database
        MTrouble::create([
            'kerusakan' => $validated['kerusakan'],
            'tructive' => $validated['tructive'] ?? null,
            'sistem_operasi' => $validated['sistem_operasi'] ?? null,
        ]);

        // Redirect atau response
        return redirect()->route('master-trouble')->with('success', 'Data berhasil disimpan!');
    }

    public function adminTroubleUpdate(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'kerusakan' => 'required|string|max:255',
            'tructive' => 'nullable|string|max:255',
            'sistem_operasi' => 'nullable|string|max:255',
        ]);

        // Temukan data trouble berdasarkan ID
        $trouble = MTrouble::findOrFail($id);

        // Update data trouble dengan data yang divalidasi
        $trouble->update($validated);

        // Redirect ke halaman list trouble setelah berhasil
        return redirect()->route('master-trouble')->with('success', 'Data berhasil diperbarui');
    }

    public function adminTroubleDestroy($id)
    {
        $trouble = MTrouble::findOrFail($id);
        $trouble->delete();

        return redirect()->route('master-trouble')->with('success', 'Data berhasil dihapus!');
    }

    public function adminTroubleDetail($id)
    {
        $trouble = MTrouble::with('langkah_periksa.dokumen_periksa')->findOrFail($id);
        // return response()->json($trouble);
        return view('content.pages.master-kerusakan.kerusakan-detail', compact('trouble'));
    }

    public function adminLangkahPeriksaStore(Request $request, $id)
    {
        $requestData = $request->input('langkah');

        foreach($requestData as $data){
            MLangkahPeriksa::create([
                'id_trouble' => $id,
                'langkah_periksa' => $data['langkah_periksa'],
                'hasil' => $data['hasil'],
                'diagnosa' => $data['diagnosa'],
                'langkah_perbaikan' => $data['langkah_perbaikan'],
                'status' => $data['status'],
            ]);
        };
        
        // return response()->json($trouble);
        return redirect()->route('admin.trouble.detail', $id)->with('success', 'Data berhasil ditambah');
    }

    /**
     * Menambah langkah periksa dan batch upload dokumen
     */
    public function addLangkahPeriksa(Request $request, $id)
    {
        $validated = $request->validate([
            'langkah' => 'required|array',
            'langkah.*.langkah_periksa' => 'required|string|max:255',
            'langkah.*.hasil' => 'nullable|string',
            'langkah.*.diagnosa' => 'nullable|string',
            'langkah.*.langkah_perbaikan' => 'nullable|string',
            'langkah.*.status' => 'required|in:YA,TIDAK',
            'langkah.*.dokumen' => 'nullable|array',
            'langkah.*.dokumen.*' => 'file|mimes:jpg,jpeg,png,mp4|max:102400', 
        ]);

        // dd($validated['langkah']);

        foreach ($validated['langkah'] as $index => $data) {
            // Simpan data langkah periksa
            $langkahPeriksa = MLangkahPeriksa::create([
                'id_trouble' => $id,
                'langkah_periksa' => $data['langkah_periksa'],
                'hasil' => $data['hasil'] ?? null,
                'diagnosa' => $data['diagnosa'] ?? null,
                'langkah_perbaikan' => $data['langkah_perbaikan'] ?? null,
                'status' => $data['status'],
            ]);

            // Cek dan simpan file dokumen (jika ada)
            if (isset($data['dokumen']) && is_array($data['dokumen'])) {
                foreach ($data['dokumen'] as $file) {
                    $path = $file->store('dokumen-periksa', 'public');
                    MDokumenPeriksa::create([
                        'id_langkah_periksa' => $langkahPeriksa->id_langkah_periksa,
                        'file_dokumen' => $path,
                    ]);
                }
            }
        }

        return redirect()->route('admin.trouble.detail', $id)
            ->with('success', 'Semua langkah periksa dan dokumen berhasil disimpan!');
    }

    /**
     * Edit langkah periksa dan dokumen (batch upload)
     */
    public function editLangkahPeriksa(Request $request, $id)
    {
        /**
         * Validasi input
         */
        $validated = $request->validate([
            'langkah_periksa' => 'required|string|max:255',
            'hasil' => 'nullable|string',
            'diagnosa' => 'nullable|string',
            'langkah_perbaikan' => 'nullable|string',
            'status' => 'required|in:YA,TIDAK',
            'dokumen' => 'nullable|array', // Multiple files
            'dokumen.*' => 'file|mimes:jpg,jpeg,png,mp4|max:102400', 
        ]);

        /**
         * Cari langkah periksa berdasarkan ID
         */
        $langkahPeriksa = MLangkahPeriksa::findOrFail($id);

        /**
         * Update data langkah periksa
         */
        $langkahPeriksa->update([
            'langkah_periksa' => $validated['langkah_periksa'],
            'hasil' => $validated['hasil'] ?? null,
            'diagnosa' => $validated['diagnosa'] ?? null,
            'langkah_perbaikan' => $validated['langkah_perbaikan'] ?? null,
            'status' => $validated['status'],
        ]);

        /**
         * Jika ada dokumen baru yang diupload, hapus yang lama dan simpan yang baru
         */
        if ($request->hasFile('dokumen')) {
            // Ambil dokumen lama dari database
            $dokumenLama = MDokumenPeriksa::where('id_langkah_periksa', $langkahPeriksa->id_langkah_periksa)->get();

            // Hapus file lama dari storage
            foreach ($dokumenLama as $dokumen) {
                if (Storage::disk('public')->exists($dokumen->file_dokumen)) {
                    Storage::disk('public')->delete($dokumen->file_dokumen);
                }
            }

            // Hapus record lama dari database
            MDokumenPeriksa::where('id_langkah_periksa', $langkahPeriksa->id_langkah_periksa)->delete();

            // Simpan dokumen baru
            foreach ($request->file('dokumen') as $file) {
                $path = $file->store('dokumen-periksa', 'public');
                MDokumenPeriksa::create([
                    'id_langkah_periksa' => $langkahPeriksa->id_langkah_periksa,
                    'file_dokumen' => $path,
                ]);
            }
        }

        /**
         * Redirect atau response
         */
        return redirect()->route('admin.trouble.detail', $langkahPeriksa->id_trouble)
            ->with('success', 'Langkah periksa berhasil diperbarui!');
    }

    /**
     * Hapus langkah periksa dan dokumennya
     */
    public function destroyLangkahPeriksa($id)
    {
        /**
         * Cari langkah periksa berdasarkan ID
         */
        $langkahPeriksa = MLangkahPeriksa::with('dokumenPeriksa')->where('id_langkah_periksa', $id)->first();

        // Jika data tidak ditemukan, bisa redirect atau error handling
        if (!$langkahPeriksa) {
            return redirect()->back()->with('error', 'Langkah periksa tidak ditemukan.');
        }

        /**
         * Hapus semua dokumen terkait
         */
        foreach ($langkahPeriksa->dokumenPeriksa as $dokumen) {
            Storage::disk('public')->delete($dokumen->file_dokumen); // Hapus file dari storage
            $dokumen->delete(); // Hapus data dokumen dari database
        }

        /**
         * Hapus langkah periksa
         */
        $langkahPeriksa->delete();

        /**
         * Redirect atau response
         */
        return redirect()->route('admin.trouble.detail', $langkahPeriksa->id_trouble)->with('success', 'Langkah periksa dan dokumen berhasil dihapus!');
    }
}