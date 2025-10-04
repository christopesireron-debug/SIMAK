<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\PenganggarandanRealisasi;
use App\Models\PerencanaanProgram;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
// use Barryvdh\DomPDF\PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        return view('Laporan.index', compact('startDate', 'endDate'));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'jenis_laporan' => 'required|in:semua,perencanaan,penganggaran'
        ]);

        $start = $request->start_date ? Carbon::parse($request->start_date) : null;
        $end = $request->end_date ? Carbon::parse($request->end_date) : null;

        $data = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'jenis_laporan' => $request->jenis_laporan,
            'perencanaan' => $this->getPerencanaan($start, $end),
            'penganggaran' => $this->getPenganggaran($start, $end),
            // 'total_masuk' => 0,
            // 'total_keluar' => 0
        ];


        $pdf = FacadePdf::loadView('laporan.export_pdf', $data)
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-' . now()->format('Y-m-d-His') . '.pdf');
    }

    private function getPerencanaan($start, $end)
    {
        $query = PerencanaanProgram::query();
        if ($start) $query->where('created_at', '>=', $start);
        if ($end) $query->where('created_at', '<=', $end);
        return $query->orderBy('created_at', 'desc')->get();
    }

    private function getPenganggaran($start, $end)
    {
        $query = PenganggarandanRealisasi::query();
        if ($start) $query->where('tanggal', '>=', $start);
        if ($end) $query->where('tanggal', '<=', $end);
        return $query->orderBy('tanggal', 'desc')->get();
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
