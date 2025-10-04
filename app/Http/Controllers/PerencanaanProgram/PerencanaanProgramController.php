<?php

namespace App\Http\Controllers\PerencanaanProgram;

use App\Http\Controllers\Controller;
use App\Models\PerencanaanProgram;
use Illuminate\Http\Request;
use App\Models\NamaProgram;
use App\Models\Bidang;
use Yajra\DataTables\DataTables;

class PerencanaanProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $programs = PerencanaanProgram::with(['namaProgram', 'bidang'])->get();

            return DataTables::of($programs)
                ->addIndexColumn()
                ->addColumn('nama_program', function ($program) {
                    return $program->namaProgram->nama ?? 'N/A';
                })
                ->addColumn('bidang', function ($program) {
                    return $program->bidang->nama ?? 'N/A';
                })
                ->addColumn('status', function ($program) {
                    $badgeClass = 'secondary';
                    if ($program->status === 'approve')
                        $badgeClass = 'success';
                    if ($program->status === 'pending')
                        $badgeClass = 'warning';
                    if ($program->status === 'reject')
                        $badgeClass = 'danger';

                    return '<span class="badge bg-' . $badgeClass . '">' . $program->status . '</span>';
                })
                ->addColumn('action', function ($program) {
                    $statusButton = '';
                    if ($program->status === 'pending') {
                        $statusButton = '<button class="btn btn-sm btn-icon btn-status text-primary"
                            data-id="' . $program->id . '"
                            data-status="' . $program->status . '"
                            data-bs-toggle="tooltip"
                            title="Ganti Status">
                            <i class="ti ti-exchange"></i>
                        </button>';
                    }

                    return '
                    <div class="d-flex gap-1">
                        <a href="javascript:;" class="btn btn-sm btn-icon btn-primary edit-record" data-id="' . $program->id . '">
                            <i class="ti ti-edit"></i>
                        </a>
                        <a href="javascript:;" class="btn btn-sm btn-icon btn-primary show-record" data-id="' . $program->id . '">
                            <i class="ti ti-eye"></i>
                        </a>
                        <a href="javascript:;" class="btn btn-sm btn-icon btn-danger delete-record" data-id="' . $program->id . '">
                            <i class="ti ti-trash"></i>
                        </a>
                        ' . $statusButton . '
                    </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        $namaPrograms = NamaProgram::all();
        $bidangs = Bidang::all();

        return view('perencanaanProgram.index', compact('namaPrograms', 'bidangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'nama_program_id' => 'required|exists:nama_programs,id',
            'bidang_id' => 'required|exists:bidangs,id',
            'latar_belakang' => 'required|string',
            'tujuan' => 'required|string',
            'kegiatan' => 'required|string',
            'sasaran' => 'required|string|max:255',
            'waktu' => 'required|date',
            'anggaran' => 'required|numeric|min:0',
            'penanggung_jawab' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'nullable|in:pending,approve,reject'
        ]);

        // Simpan data ke database
        $program = PerencanaanProgram::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Program berhasil ditambahkan',
            'data' => $program
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            // Cari program berdasarkan ID dengan eager loading relasi
            $program = PerencanaanProgram::with(['namaProgram', 'bidang'])->findOrFail($id);

            // Format data untuk response
            $data = [
                'id' => $program->id,
                'nama_program' => $program->namaProgram->nama ?? 'N/A',
                'nama_bidang' => $program->bidang->nama ?? 'N/A',
                'latar_belakang' => $program->latar_belakang,
                'tujuan' => $program->tujuan,
                'kegiatan' => $program->kegiatan,
                'sasaran' => $program->sasaran,
                'waktu' => $program->waktu,
                'anggaran' => $program->anggaran,
                'penanggung_jawab' => $program->penanggung_jawab,
                'keterangan' => $program->keterangan,
                'status' => $program->status,
                'created_at' => $program->created_at,
                'updated_at' => $program->updated_at
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Program tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update status program
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approve,reject',
            'catatan' => 'nullable|string'
        ]);

        try {
            $program = PerencanaanProgram::findOrFail($id);
            $program->update([
                'status' => $request->status,
                'keterangan' => $request->catatan ?: $program->keterangan
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diperbarui',
                'status' => $program->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            \Log::info('Mencari program dengan ID: ' . $id);

            // // Validasi ID
            // if (!is_numeric($id) || $id <= 0) {
            //     \Log::error('ID tidak valid: ' . $id);
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'ID program tidak valid'
            //     ], 400);
            // }

            $program = PerencanaanProgram::with(['namaProgram', 'bidang'])->find($id);

            if (!$program) {
                \Log::error('Program tidak ditemukan dengan ID: ' . $id);
                return response()->json([
                    'success' => false,
                    'message' => 'Program tidak ditemukan'
                ], 404);
            }

            \Log::info('Program ditemukan:', [
                'id' => $program->id,
                'nama_program' => $program->namaProgram->nama ?? 'N/A'
            ]);

            return response()->json([
                'success' => true,
                'data' => $program
            ]);

        } catch (\Exception $e) {
            \Log::error('Error dalam method edit: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Update the specified resource in storage.
     */
   /**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    try {
        // Validasi data
        $validated = $request->validate([
            'nama_program_id' => 'required|exists:nama_programs,id',
            'bidang_id' => 'required|exists:bidangs,id',
            'latar_belakang' => 'required|string',
            'tujuan' => 'required|string',
            'kegiatan' => 'required|string',
            'sasaran' => 'required|string|max:255',
            'waktu' => 'required|date',
            'anggaran' => 'required|numeric|min:0',
            'penanggung_jawab' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:pending,approve,reject'
        ]);

        $program = PerencanaanProgram::findOrFail($id);
        $program->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Program berhasil diperbarui',
            'data' => $program
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Program tidak ditemukan'
        ], 404);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $e->errors()
        ], 422);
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
            $program = PerencanaanProgram::findOrFail($id);
            $program->delete();

            return response()->json([
                'success' => true,
                'message' => 'Program berhasil dihapus'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Program tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus program: ' . $e->getMessage()
            ], 500);
        }
    }
}
