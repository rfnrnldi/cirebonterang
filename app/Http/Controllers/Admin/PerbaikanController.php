<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perbaikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PerbaikanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Perbaikan::query();

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        // Filter berdasarkan teknisi
        if ($request->filled('teknisi')) {
            $query->where('nama_teknisi', 'like', '%' . $request->teknisi . '%');
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lokasi', 'like', '%' . $search . '%')
                    ->orWhere('nama_teknisi', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $perbaikan = $query->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Data untuk filter
        $teknisiList = Perbaikan::select('nama_teknisi')
            ->distinct()
            ->orderBy('nama_teknisi')
            ->pluck('nama_teknisi');

        $stats = $this->getStats();

        return view('admin.perbaikan.index', compact('perbaikan', 'teknisiList', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.perbaikan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'nama_teknisi' => 'required|string|max:255',
            'km_awal' => 'nullable|numeric|min:0',
            'km_akhir' => 'nullable|numeric|min:0|gte:km_awal',
            'lokasi' => 'required|string|max:500',
            'deskripsi' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Perbaikan::create($request->only([
                'tanggal',
                'nama_teknisi',
                'km_awal',
                'km_akhir',
                'lokasi',
                'deskripsi'
            ]));

            return redirect()->route('admin.perbaikan.index')
                ->with('success', 'Data perbaikan berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Perbaikan $perbaikan)
    {
        return view('admin.perbaikan.show', compact('perbaikan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perbaikan $perbaikan)
    {
        return view('admin.perbaikan.edit', compact('perbaikan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Perbaikan $perbaikan)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date',
            'nama_teknisi' => 'required|string|max:255',
            'km_awal' => 'nullable|numeric|min:0',
            'km_akhir' => 'nullable|numeric|min:0|gte:km_awal',
            'lokasi' => 'required|string|max:500',
            'deskripsi' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $perbaikan->update($request->only([
                'tanggal',
                'nama_teknisi',
                'km_awal',
                'km_akhir',
                'lokasi',
                'deskripsi'
            ]));

            return redirect()->route('admin.perbaikan.index')
                ->with('success', 'Data perbaikan berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perbaikan $perbaikan)
    {
        try {
            $perbaikan->delete();

            return redirect()->route('admin.perbaikan.index')
                ->with('success', 'Data perbaikan berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get statistics for dashboard
     */
    public function getStats()
    {
        return [
            'total' => Perbaikan::count(),
            'bulan_ini' => Perbaikan::whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
            'minggu_ini' => Perbaikan::whereBetween('tanggal', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
            'hari_ini' => Perbaikan::whereDate('tanggal', now())->count(),
        ];
    }

    /**
     * Export data
     */
    public function export(Request $request, $format)
    {
        // Implementation untuk export data
        // Bisa dikembangkan sesuai kebutuhan
        return redirect()->back()->with('info', 'Fitur export akan segera tersedia');
    }

    /**
     * Bulk action
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:perbaikan,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid'
            ]);
        }

        try {
            if ($request->action === 'delete') {
                $count = Perbaikan::whereIn('id', $request->ids)->delete();
                $message = "$count data perbaikan berhasil dihapus";

                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Aksi tidak valid'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}
