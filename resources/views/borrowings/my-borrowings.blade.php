@extends('layouts.app')

@section('title', 'Peminjaman Saya')
@section('page-title', 'Peminjaman Saya')
@section('page-subtitle', 'Riwayat peminjaman buku Anda')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Daftar Peminjaman</h3>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th>Denda (Jika ada)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>
                            <div class="table-user">
                                @if($b->book->cover)
                                    <img src="{{ asset('storage/' . $b->book->cover) }}" class="table-img" alt="{{ $b->book->judul }}">
                                @else
                                    <div class="table-img" style="background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;color:white;font-size:14px;font-weight:700;">📖</div>
                                @endif
                                <div class="table-user-info">
                                    <a href="{{ route('books.show', $b->book) }}" style="font-weight:600;color:var(--text-primary);display:block;margin-bottom:2px;">
                                        {{ $b->book->judul }}
                                    </a>
                                    <div class="sub">{{ $b->book->pengarang }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $b->tanggal_pinjam->format('d M Y') }}</td>
                        <td>
                            <div style="font-weight:500;{{ $b->status === 'dipinjam' && $b->isOverdue() ? 'color:var(--danger);' : '' }}">
                                {{ $b->tanggal_harus_kembali->format('d M Y') }}
                            </div>
                            @if($b->status === 'dipinjam' && $b->isOverdue())
                                <div style="font-size:11px;color:var(--danger);">Terlambat {{ $b->tanggal_harus_kembali->diffInDays(now()) }} hari</div>
                            @endif
                        </td>
                        <td><span class="badge badge-{{ $b->status_badge }}">{{ $b->status_label }}</span></td>
                        <td>
                            @if($b->denda > 0)
                                <span style="color:var(--danger);font-weight:600;">Rp {{ number_format($b->denda, 0, ',', '.') }}</span>
                            @else
                                <span style="color:var(--text-muted);">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                <h3>Belum ada riwayat peminjaman</h3>
                                <p>Anda belum pernah meminjam buku. Kunjungi perpustakaan atau lihat katalog.</p>
                                <a href="{{ route('catalog') }}" class="btn btn-primary" style="margin-top:12px;">Lihat Katalog</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($borrowings->hasPages())
    <div class="card-footer">
        {{ $borrowings->links() }}
    </div>
    @endif
</div>
@endsection
