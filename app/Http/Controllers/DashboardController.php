<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            $user = auth()->user();
            $totalActiveBorrowings = $user->activeBorrowings()->count();
            $totalHistory = $user->borrowings()->count();
            $overdueBorrowings = $user->borrowings()
                ->where('status', 'dipinjam')
                ->where('tanggal_harus_kembali', '<', Carbon::now())
                ->count();
            
            $activeBorrowings = $user->activeBorrowings()
                ->with('book')
                ->orderBy('tanggal_harus_kembali', 'asc')
                ->get();
            
            return view('dashboard-member', compact(
                'totalActiveBorrowings',
                'totalHistory',
                'overdueBorrowings',
                'activeBorrowings'
            ));
        }

        $totalBooks = Book::sum('jumlah_total');
        $totalMembers = User::where('role', '!=', 'admin')->count();
        $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();
        $overdueCount = Borrowing::where('status', 'dipinjam')
            ->where('tanggal_harus_kembali', '<', Carbon::now())
            ->count();
        $booksAvailable = Book::sum('jumlah_tersedia');

        // Peminjaman hari ini
        $todayBorrowings = Borrowing::whereDate('tanggal_pinjam', Carbon::today())->count();
        $todayReturns = Borrowing::whereDate('tanggal_kembali', Carbon::today())->count();

        // Buku populer (most borrowed)
        $popularBooks = Book::withCount('borrowings as borrow_count')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        // Peminjaman per bulan (6 bulan terakhir)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $count = Borrowing::whereYear('tanggal_pinjam', $date->year)
                ->whereMonth('tanggal_pinjam', $date->month)
                ->count();
            $monthlyData[] = [
                'month' => $date->translatedFormat('M Y'),
                'count' => $count,
            ];
        }

        // Peminjaman terbaru
        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Buku per kategori
        $categoryData = Category::withCount('books')->get();

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'activeBorrowings',
            'overdueCount',
            'booksAvailable',
            'todayBorrowings',
            'todayReturns',
            'popularBooks',
            'monthlyData',
            'recentBorrowings',
            'categoryData'
        ));
    }
}
