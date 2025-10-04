<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\PerencanaanProgram;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = PerencanaanProgram::select([
                'id',
                'nama_program',
                'anggaran',
                'keterangan',
            ])->latest()->get();

            return datatables()->of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" class="btn btn-sm btn-icon btn-primary me-1 btn-edit" data-id="' . $row->id . '" title="Edit">';
                    $btn .= '<i class="ti ti-pencil"></i></a>';

                    $btn .= '<button type="button" data-id="' . $row->id . '" class="btn btn-sm btn-icon btn-danger btn-delete" title="Hapus">';
                    $btn .= '<i class="ti ti-trash"></i></button>';

                    // Add status change buttons for pending items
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
                    // Add status badge column
                    $badgeClass = [
                        'pending' => 'bg-label-warning',
                        'aprove' => 'bg-label-success',
                        'reject' => 'bg-label-danger'
                    ][$row->status] ?? 'bg-label-secondary';

                    $statusText = [
                        'pending' => 'Menunggu',
                        'aprove' => 'Disetujui',
                        'reject' => 'Ditolak'
                    ][$row->status] ?? $row->status;

                    return '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
                })
                ->rawColumns(['action', 'status_badge'])
                ->make(true);
        }

        return view('monitoring.index');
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
