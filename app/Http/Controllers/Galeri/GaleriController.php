<?php

namespace App\Http\Controllers\Galeri;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Galeri::select([
                'id',
                'judul',
                'deskripsi',
                'file',
            ])->latest()->get();

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-sm btn-icon btn-primary me-1 btn-edit" data-id="' . $row->id . '" title="Edit">';
                    $btn .= '<i class="ti ti-pencil"></i></a>';
                    $btn .= '<button type="button" data-id="' . $row->id . '" class="btn btn-sm btn-icon btn-danger btn-delete" title="Hapus">';
                    $btn .= '<i class="ti ti-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        // Menggunakan view yang baru
        return view('galeri.galeri');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tidak perlu diisi karena form create sudah ada di view utama
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('galeri', $fileName, 'public');

            Galeri::create([
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'file' => $fileName
            ]);

            return response()->json(['success' => true, 'message' => 'Galeri berhasil ditambahkan']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Tidak perlu diisi karena tidak ada halaman detail terpisah
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $galeri = Galeri::findOrFail($id);
        return response()->json($galeri);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $galeri = Galeri::findOrFail($id);
            $data = [
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                // Delete old file
                if ($galeri->file && Storage::disk('public')->exists('galeri/' . $galeri->file)) {
                    Storage::disk('public')->delete('galeri/' . $galeri->file);
                }

                $file = $request->file('file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('galeri', $fileName, 'public');
                $data['file'] = $fileName;
            }

            // Handle file removal
            if ($request->has('remove_file') && $request->remove_file) {
                if ($galeri->file && Storage::disk('public')->exists('galeri/' . $galeri->file)) {
                    Storage::disk('public')->delete('galeri/' . $galeri->file);
                }
                $data['file'] = null;
            }

            $galeri->update($data);

            return response()->json(['success' => true, 'message' => 'Galeri berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $galeri = Galeri::findOrFail($id);

            // Delete file if exists
            if ($galeri->file && Storage::disk('public')->exists('galeri/' . $galeri->file)) {
                Storage::disk('public')->delete('galeri/' . $galeri->file);
            }

            $galeri->delete();

            return response()->json(['success' => true, 'message' => 'Galeri berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
