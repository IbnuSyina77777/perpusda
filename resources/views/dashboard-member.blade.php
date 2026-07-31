@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang kembali, ' . auth()->user()->name . '!')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalActiveBorrowings) }}</div>
        <div class="stat-card-label">Buku Sedang Dipinjam</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalHistory) }}</div>
        <div class="stat-card-label">Total Riwayat Pinjaman</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon" style="background: rgba(220, 53, 69, 0.1); color: var(--danger);">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($overdueBorrowings) }}</div>
        <div class="stat-card-label">Pinjaman Terlambat</div>
    </div>
</div>

<div class="grid-2" style="margin-top: 24px;">
    {{-- Peminjaman Aktif --}}
    <div class="card">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
            <h3>Peminjaman Aktif Anda</h3>
            <a href="{{ route('my-borrowings') }}" class="btn btn-ghost btn-sm">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeBorrowings as $b)
                        <tr>
                            <td>
                                <div style="font-weight:600;color:var(--text-primary);">{{ \Illuminate\Support\Str::limit($b->book->judul, 40) }}</div>
                            </td>
                            <td>{{ $b->tanggal_pinjam->format('d M Y') }}</td>
                            <td>
                                @if($b->tanggal_harus_kembali < \Carbon\Carbon::now())
                                    <span style="color:var(--danger);font-weight:600;">{{ $b->tanggal_harus_kembali->format('d M Y') }}</span>
                                @else
                                    {{ $b->tanggal_harus_kembali->format('d M Y') }}
                                @endif
                            </td>
                            <td><span class="badge badge-{{ $b->status_badge }}">{{ $b->status_label }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px;">Tidak ada buku yang sedang dipinjam saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Info Aplikasi --}}
    <div class="card">
        <div class="card-header">
            <h3>Informasi Perpustakaan</h3>
        </div>
        <div class="card-body">
            <div style="background:var(--bg-secondary); padding:16px; border-radius:8px; margin-bottom:16px;">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                    <div style="width:40px; height:40px; background:white; border-radius:8px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 4px rgba(0,0,0,0.05);">
                        📚
                    </div>
                    <div>
                        <h4 style="margin:0; font-size:16px;">Jelajahi Koleksi Kami</h4>
                        <p style="margin:0; font-size:13px; color:var(--text-muted);">Temukan ribuan buku menarik di katalog kami.</p>
                    </div>
                </div>
                <a href="{{ route('catalog') }}" class="btn btn-primary" style="width:100%;">Buka Katalog Buku</a>
            </div>

            <h4 style="font-size:14px; margin-bottom:8px;">Peraturan Peminjaman:</h4>
            <ul style="font-size:13px; color:var(--text-secondary); line-height:1.6; padding-left:20px; margin:0;">
                <li>Maksimal peminjaman 3 buku dalam satu waktu.</li>
                <li>Lama peminjaman maksimal 7 hari kalender.</li>
                <li>Keterlambatan pengembalian akan dikenakan sanksi dan denda.</li>
                <li>Jaga buku dengan baik, jangan dicoret atau dilipat.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
