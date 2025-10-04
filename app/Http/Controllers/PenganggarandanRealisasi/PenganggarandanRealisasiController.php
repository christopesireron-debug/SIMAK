<?php

namespace App\Http\Controllers\PenganggarandanRealisasi;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\NamaProgram;
use App\Models\PenganggarandanRealisasi;
use App\Models\PerencanaanProgram;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PenganggarandanRealisasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = PenganggarandanRealisasi::with(['namaProgram', 'bidang'])->get();

            // Debug log (diperbaiki variabelnya)
            if ($data->count() > 0) {
                $first = $data->first();
                \Log::debug('First program data:', [
                    'id' => $first->id,
                    'nama_program_id' => $first->nama_program_id,
                    'bidang_id' => $first->bidang_id,
                    'namaProgram' => $first->namaProgram ? $first->namaProgram->nama_program : null,
                    'bidang' => $first->bidang ? $first->bidang->nama_bidang : null
                ]);
            }

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('nama_program', function ($row) {
                    return $row->namaProgram ? $row->namaProgram->nama : '-';
                })
                ->addColumn('bidang', function ($program) {
                    if (!$program->bidang) {
                        \Log::debug('Missing bidang for program ID: ' . $program->id);
                    }
                    return $program->bidang->nama ?? 'N/A';
                })
                ->addColumn('dana_kegiatan', function ($row) {
                    return 'Rp ' . number_format($row->dana_kegiatan, 0, ',', '.');
                })
                ->addColumn('dana_realisasi', function ($row) {
                    return 'Rp ' . number_format($row->dana_realisasi, 0, ',', '.');
                })
                ->addColumn('dana_sisa', function ($row) {
                    $dana_sisa = $row->dana_kegiatan - $row->dana_realisasi;
                    return 'Rp ' . number_format($dana_sisa, 0, ',', '.');
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-sm btn-icon btn-primary me-1 btn-edit" data-id="' . $row->id . '" title="Edit">';
                    $btn .= '<i class="ti ti-pencil"></i></a>';

                    $btn .= '<button type="button" data-id="' . $row->id . '" class="btn btn-sm btn-icon btn-danger btn-delete" title="Hapus">';
                    $btn .= '<i class="ti ti-trash"></i></button>';

                    if ($row->status === 'pending') {
                        $btn .= '<div class="btn-group ms-1" role="group">';
                        $btn .= '<button type="button" class="btn btn-sm btn-icon btn-success btn-approve" data-id="' . $row->id . '" title="Setujui">';
                        $btn .= '<i class="ti ti-check"></i></button>';

                        $btn .= '<button type="button" class="btn btn-sm btn-icon btn-danger btn-reject" data-id="' . $row->id . '" title="Tolak">';
                        $btn .= '<i class="ti ti-x"></i></button>';
                        $btn .= '</div>';
                    }

                    return $btn;
                })
                ->addColumn('status_badge', function ($row) {
                    $badgeClass = [
                        'Pending' => 'bg-label-warning',
                        'Approve' => 'bg-label-success'
                    ][$row->status] ?? 'bg-label-secondary';

                    $statusText = [
                        'Pending' => 'Menunggu',
                        'Approve' => 'Disetujui',
                    ][$row->status] ?? $row->status;

                    return '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
                })
                ->rawColumns(['action', 'status_badge'])
                ->make(true);
        }

        $namaPrograms = NamaProgram::all();
        $bidangs = Bidang::all();

        return view('penganggarandanRealisasi.index', compact('namaPrograms', 'bidangs'));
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
    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'nama_program_id' => 'required|exists:nama_programs,id',
            'bidang_id' => 'required|exists:bidangs,id',
            'nama_kegiatan' => 'required|string|max:255',
            'dana_kegiatan' => 'required|numeric|min:0',
            'dana_realisasi' => 'nullable|numeric|min:0',
            'dana_sisa' => 'nullable|numeric',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'rincian' => 'nullable|array',
            'status' => 'required|in:Approve,Pending',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048'
        ]);

        $data = $request->only([
            'nama_program_id',
            'bidang_id',
            'nama_kegiatan',
            'dana_kegiatan',
            'tanggal',
            'keterangan',
            'deskripsi',
            'status',
        ]);

        // Process rincian data - PERBAIKAN DI SINI
        $rincianData = [];
        if ($request->has('rincian') && is_array($request->rincian)) {
            foreach ($request->rincian as $index => $item) {
                // Debug: log the incoming data
                \Log::info('Rincian item ' . $index . ':', $item);

                if (!empty($item['keterangan']) && isset($item['jumlah']) && $item['jumlah'] != '') {
                    $rincianData[] = [
                        'keterangan' => $item['keterangan'],
                        'jumlah' => (float) $item['jumlah']
                    ];
                }
            }

            // Debug: log the processed data
            \Log::info('Processed rincian data:', $rincianData);

            if (!empty($rincianData)) {
                $data['rincian_pengeluaran'] = json_encode($rincianData);

                // Hitung total realisasi dari rincian
                $totalRealisasi = collect($rincianData)->sum('jumlah');
                $data['dana_realisasi'] = $totalRealisasi;
                $data['dana_sisa'] = $request->dana_kegiatan - $totalRealisasi;
            }
        }

        // Jika tidak ada rincian, set nilai default
        if (empty($rincianData)) {
            $data['dana_realisasi'] = $request->dana_realisasi ?? 0;
            $data['dana_sisa'] = $request->dana_sisa ?? $request->dana_kegiatan;
            $data['rincian_pengeluaran'] = json_encode([]);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = Carbon::now()->timestamp . '_' . $file->getClientOriginalName();
            $file->storeAs('file', $fileName, 'public');
            $data['file'] = $fileName;
        }

        // Debug: log final data before saving
        \Log::info('Final data to save:', $data);

        $kegiatan = PenganggarandanRealisasi::create($data);

        session()->flash('success', 'Data Berhasil Di Tambah');
        return response()->json([
            'success' => true,
            'data' => $kegiatan,
            'message' => 'Data berhasil disimpan'
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $data = PenganggarandanRealisasi::with(['namaProgram', 'bidang'])->findOrFail($id);

            // Debug: log data dari database
            \Log::info('Data from database:', [
                'rincian_pengeluaran' => $data->rincian_pengeluaran,
                'rincian_type' => gettype($data->rincian_pengeluaran),
                'rincian_json' => json_encode($data->rincian_pengeluaran)
            ]);

            // Format rincian pengeluaran
            $rincianPengeluaran = [];

            // Handle berbagai format rincian_pengeluaran
            if (!empty($data->rincian_pengeluaran)) {
                if (is_string($data->rincian_pengeluaran)) {
                    // Jika berupa string JSON, decode dulu
                    $decoded = json_decode($data->rincian_pengeluaran, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $rincianPengeluaran = $decoded;
                    }
                } elseif (is_array($data->rincian_pengeluaran)) {
                    $rincianPengeluaran = $data->rincian_pengeluaran;
                }
            }

            // Debug: log processed rincian
            \Log::info('Processed rincian:', $rincianPengeluaran);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $data->id,
                    'nama_program' => $data->namaProgram ? $data->namaProgram->nama : '-',
                    'bidang' => $data->bidang ? $data->bidang->nama : '-',
                    'nama_kegiatan' => $data->nama_kegiatan,
                    'dana_kegiatan' => $data->dana_kegiatan,
                    'dana_realisasi' => $data->dana_realisasi,
                    'dana_sisa' => $data->dana_sisa,
                    'tanggal' => $data->tanggal,
                    'keterangan' => $data->keterangan,
                    'deskripsi' => $data->deskripsi,
                    'status' => $data->status,
                    'file' => $data->file,
                    'rincian_pengeluaran' => $rincianPengeluaran,
                    'created_at' => $data->created_at,
                    'updated_at' => $data->updated_at
                ],
                'debug' => [ // Tambahkan debug info
                    'raw_rincian' => $data->rincian_pengeluaran,
                    'rincian_count' => count($rincianPengeluaran)
                ],
                'status_text' => [
                    'pending' => 'Pending',
                    'approve' => 'Approve'
                ][strtolower($data->status)] ?? $data->status
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in show method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit($id)
    // {
    //     $data = PenganggarandanRealisasi::find($id);

    //     if (!$data) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Data tidak ditemukan'
    //         ], 404);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'data' => $data
    //     ]);
    // }


    // public function update(Request $request, string $id)
    // {
    //     $request->validate([
    //         'nama_program' => 'required|string|max:255',
    //         'nama_kegiatan' => 'required|string|max:255',
    //         'dana_kegiatan' => 'required|numeric|min:0',
    //         'dana_realisasi' => 'required|numeric|min:0',
    //         'dana_sisa' => 'required|numeric|min:0',
    //         'tanggal' => 'required|date',
    //         'keterangan' => 'nullable|string',
    //         'deskripsi' => 'nullable|string',
    //         'status' => 'required|in:Approve,Pending',
    //         'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048'
    //     ]);

    //     try {
    //         DB::beginTransaction();

    //         $data = PenganggarandanRealisasi::findOrFail($id);

    //         $updateData = $request->only([
    //             'nama_program',
    //             'nama_kegiatan',
    //             'dana_kegiatan',
    //             'dana_realisasi',
    //             'dana_sisa',
    //             'tanggal',
    //             'keterangan',
    //             'deskripsi',
    //             'status'
    //         ]);

    //         // Handle file upload
    //         if ($request->hasFile('file')) {
    //             if ($data->file) {
    //                 Storage::delete('public/file/' . $data->file);
    //             }
    //             $file = $request->file('file');
    //             $fileName = Carbon::now()->timestamp . '_' . $file->getClientOriginalName();
    //             $file->storeAs('file', $fileName, 'public');
    //             $updateData['file'] = $fileName;
    //         }

    //         $data->update($updateData);

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Data penganggaran berhasil diperbarui',
    //             'data' => $data
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Gagal memperbarui data: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }



    public function edit(string $id)
    {
        try {
            \Log::info('Mencari program dengan ID: ' . $id);

            $program = PenganggarandanRealisasi::with(['namaProgram', 'bidang'])->find($id);

            if (!$program) {
                \Log::warning('Program tidak ditemukan dengan ID: ' . $id);
                return response()->json([
                    'success' => false,
                    'message' => 'Program tidak ditemukan'
                ], 404);
            }

            \Log::info('Program ditemukan:', ['id' => $program->id, 'nama' => $program->namaProgram->nama ?? 'N/A']);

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

    public function update(Request $request, $id)
    {
        try {
            $realisasi = PenganggarandanRealisasi::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nama_program_id' => 'required|exists:nama_programs,id',
                'bidang_id' => 'required|exists:bidangs,id',
                'nama_kegiatan' => 'required|string|max:255',
                'dana_kegiatan' => 'required|numeric|min:0',
                'tanggal' => 'required|date',
                'keterangan' => 'nullable|string',
                'deskripsi' => 'nullable|string',
                'rincian' => 'nullable|array',
                'status' => 'required|in:Approved,Pending',
                'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048',
                'remove_file' => 'nullable|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validasi gagal'
                ], 422);
            }

            $validated = $validator->validated();

            // Process rincian data
            $rincianData = [];
            $totalRealisasi = 0;

            if ($request->has('rincian') && is_array($request->rincian)) {
                foreach ($request->rincian as $item) {
                    if (!empty($item['keterangan']) && isset($item['jumlah']) && $item['jumlah'] != '') {
                        $rincianData[] = [
                            'keterangan' => $item['keterangan'],
                            'jumlah' => (float) $item['jumlah']
                        ];
                        $totalRealisasi += (float) $item['jumlah'];
                    }
                }

                if (!empty($rincianData)) {
                    $validated['rincian_pengeluaran'] = json_encode($rincianData);
                    $validated['dana_realisasi'] = $totalRealisasi;
                    $validated['dana_sisa'] = $validated['dana_kegiatan'] - $totalRealisasi;
                }
            }

            // Jika tidak ada rincian, set nilai default
            if (empty($rincianData)) {
                $validated['dana_realisasi'] = $request->dana_realisasi ?? 0;
                $validated['dana_sisa'] = $request->dana_sisa ?? $validated['dana_kegiatan'];
                $validated['rincian_pengeluaran'] = json_encode([]);
            }

            // Handle file removal
            if ($request->has('remove_file') && $request->remove_file) {
                if ($realisasi->file) {
                    Storage::delete('public/file/' . $realisasi->file);
                    $validated['file'] = null;
                }
            }

            // Handle new file upload
            if ($request->hasFile('file')) {
                // Hapus file lama jika ada
                if ($realisasi->file) {
                    Storage::delete('public/file/' . $realisasi->file);
                }

                $file = $request->file('file');
                $fileName = Carbon::now()->timestamp . '_' . $file->getClientOriginalName();
                $file->storeAs('file', $fileName, 'public');
                $validated['file'] = $fileName;
            }

            $realisasi->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
                'data' => $realisasi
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

            $data = PenganggarandanRealisasi::findOrFail($id);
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
}
