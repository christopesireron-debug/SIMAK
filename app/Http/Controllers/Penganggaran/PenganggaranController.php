<?php

namespace App\Http\Controllers\Penganggaran;

use App\Http\Controllers\Controller;
use App\Models\Penganggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\NamaProgram;
use App\Models\KasGereja;
use App\Models\Bidang;
use Yajra\DataTables\DataTables;

class PenganggaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $penganggaran = Penganggaran::with(['namaProgram', 'bidang', 'kasGereja'])->get();
            // Debug: lihat data pertama
            if ($penganggaran->count() > 0) {
                $first = $penganggaran->first();
                \Log::debug('First program data:', [
                    'id' => $first->id,
                    'nama_program_id' => $first->nama_program_id,
                    'bidang_id' => $first->bidang_id,
                    'kas_gereja_id' => $first->kas_gereja_id,
                    'namaProgram' => $first->namaProgram,
                    'bidang' => $first->bidang,
                    'kasGereja' => $first->kasGereja
                ]);
            }

            return datatables()->of($penganggaran)
                ->addIndexColumn()
                ->addColumn('nama_program', function ($program) {
                    // Debug setiap row
                    if (!$program->namaProgram) {
                        \Log::debug('Missing namaProgram for program ID: ' . $program->id);
                    }
                    return $program->namaProgram->nama ?? 'N/A';
                })
                ->addColumn('bidang', function ($program) {
                    if (!$program->bidang) {
                        \Log::debug('Missing bidang for program ID: ' . $program->id);
                    }
                    return $program->bidang->nama ?? 'N/A';
                })
                ->addColumn('kas_gereja', function ($program) { // Ditambahkan
                    return $program->kasGereja->nama ?? 'N/A';
                })
                ->make(true);
        }

        $namaPrograms = NamaProgram::all();
        $bidangs = Bidang::all();
        $kasGerejas = KasGereja::all(); // Ditambahkan
        return view('penganggaran.index', compact('namaPrograms', 'bidangs', 'kasGerejas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_program_id' => 'required|exists:nama_programs,id',
            'bidang_id' => 'required|exists:bidangs,id',
            'kas_gereja_id' => 'required|exists:kas_gerejas,id', // Pastikan validasi ada
            // 'alokasi_dana' => 'required|string',
            'anggaran' => 'required|numeric',
            'status' => 'string|max:100',
        ]);

        $data = $request->only([
            'nama_program_id',
            'bidang_id',
            'kas_gereja_id', // Pastikan termasuk di sini
            // 'alokasi_dana',
            'anggaran',
            'status',
        ]);

        $Penganggaran = Penganggaran::create($data);
        session()->flash('success', 'Data Berhasil Di Tambah');
        return response()->json(['data' => $Penganggaran, 'message' => 'Data berhasil disimpan'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            // Cari program berdasarkan ID dengan relasi
            $penganggaran = Penganggaran::with(['namaProgram', 'bidang', 'kasGereja'])->findOrFail($id);

            // Format data untuk response
            $data = [
                'id' => $penganggaran->id,
                'nama_program_id' => $penganggaran->nama_program_id,
                'bidang_id' => $penganggaran->bidang_id,
                'kas_gereja_id' => $penganggaran->kas_gereja_id, // Ditambahkan
                'nama_program' => $penganggaran->namaProgram->nama ?? 'N/A',
                'nama_bidang' => $penganggaran->bidang->nama ?? 'N/A',
                'nama_kas_gereja' => $penganggaran->kasGereja->nama ?? 'N/A', // Ditambahkan
                // 'alokasi_dana' => $penganggaran->alokasi_dana,
                'anggaran' => $penganggaran->anggaran,
                'status' => $penganggaran->status,
                'catatan' => $penganggaran->catatan
            ];

            // Kembalikan response JSON dengan data program
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Jika program tidak ditemukan
            return response()->json([
                'success' => false,
                'message' => 'Data penganggaran tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            // Jika terjadi error lainnya
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $penganggaran = Penganggaran::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $penganggaran
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Data tidak ditemukan',
                'message' => 'Penganggaran dengan ID tersebut tidak ditemukan dalam sistem'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $penganggaran = Penganggaran::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nama_program_id' => 'required|exists:nama_programs,id',
                'bidang_id' => 'required|exists:bidangs,id',
                'kas_gereja_id' => 'required|exists:kas_gerejas,id', // Ditambahkan
                // 'alokasi_dana' => 'required|string',
                'anggaran' => 'required|numeric',
                'status' => 'string|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validasi gagal'
                ], 422);
            }

            $penganggaran->update($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $penganggaran
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $data = Penganggaran::findOrFail($id);
            $data->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data penganggaran berhasil dihapus',
                'data' => ['id' => $id]
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $penganggaran = Penganggaran::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'status' => 'required|in:Dalam Proses,Selesai,Ditolak',
                'catatan' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validasi gagal'
                ], 422);
            }

            $penganggaran->update([
                'status' => $request->status,
                'catatan' => $request->catatan
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui',
                'data' => $penganggaran
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

}
