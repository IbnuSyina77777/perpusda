<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai_tanggal);
        }

        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where('status', 'dipinjam')
                    ->where('tanggal_harus_kembali', '<', Carbon::now());
            } else {
                $query->where('status', $request->status);
            }
        }

        $borrowings = $query->orderByDesc('tanggal_pinjam')->paginate(20)->withQueryString();

        // Summary
        $totalPeminjaman = Borrowing::count();
        $totalDenda = Borrowing::sum('denda');
        $totalTerlambat = Borrowing::where('status', 'dipinjam')
            ->where('tanggal_harus_kembali', '<', Carbon::now())
            ->count();

        return view('reports.index', compact('borrowings', 'totalPeminjaman', 'totalDenda', 'totalTerlambat'));
    }

    public function exportPdf(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai_tanggal);
        }

        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where('status', 'dipinjam')
                    ->where('tanggal_harus_kembali', '<', Carbon::now());
            } else {
                $query->where('status', $request->status);
            }
        }

        $borrowings = $query->orderByDesc('tanggal_pinjam')->get();

        // Simple HTML-based PDF (without DomPDF dependency for now)
        return view('reports.pdf', compact('borrowings'));
    }
}
