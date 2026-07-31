<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'book']);

        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where('status', 'dipinjam')
                    ->where('tanggal_harus_kembali', '<', Carbon::now());
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('book', function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%");
            });
        }

        $borrowings = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = User::where('role', '!=', 'admin')->orderBy('name')->get();
        $books = Book::where('jumlah_tersedia', '>', 0)->orderBy('judul')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $book = Book::findOrFail($validated['book_id']);

        // Cek batas peminjaman (max 3)
        $activeBorrowings = $user->activeBorrowings()->count();
        if ($activeBorrowings >= 3) {
            return back()->with('error', 'Anggota sudah mencapai batas maksimal peminjaman (3 buku)!')->withInput();
        }

        // Cek ketersediaan buku
        if (!$book->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia!')->withInput();
        }

        // Cek apakah sudah meminjam buku yang sama
        $alreadyBorrowed = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Anggota sudah meminjam buku ini!')->withInput();
        }

        // Set durasi peminjaman
        $tanggalPinjam = Carbon::parse($validated['tanggal_pinjam']);
        $durasi = $user->role === 'guru' ? 14 : 7;
        $tanggalHarusKembali = $tanggalPinjam->copy()->addDays($durasi);

        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_harus_kembali' => $tanggalHarusKembali,
            'status' => 'dipinjam',
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        // Kurangi stok
        $book->decrement('jumlah_tersedia');

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function returnBook($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya!');
        }

        $now = Carbon::now();
        $denda = 0;
        $status = 'dikembalikan';

        if ($now->greaterThan($borrowing->tanggal_harus_kembali)) {
            $daysLate = $borrowing->tanggal_harus_kembali->diffInDays($now);
            $denda = $daysLate * 1000;
            $status = 'dikembalikan';
        }

        $borrowing->update([
            'tanggal_kembali' => $now,
            'status' => $status,
            'denda' => $denda,
        ]);

        // Tambah stok kembali
        $borrowing->book->increment('jumlah_tersedia');

        $message = 'Buku berhasil dikembalikan!';
        if ($denda > 0) {
            $message .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
        }

        return redirect()->route('borrowings.index')->with('success', $message);
    }

    public function myBorrowings()
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('borrowings.my-borrowings', compact('borrowings'));
    }
}
