@extends('layouts.app')

@section('title', 'Daftar Peminjaman')
@section('page-title', 'Sirkulasi Peminjaman')
@section('page-subtitle', 'Kelola transaksi peminjaman dan pengembalian buku')

@section('content')
<div class="page-header">
    <div></div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Peminjaman Baru
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="filter-bar" style="margin-bottom:0;width:100%;">
            <div class="search-box">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Cari peminjam atau judul buku..." value="{{ request('search') }}">
            </div>
            <select name="status" class="form-control" style="width:auto;min-width:160px;">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('borrowings.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>
                            <div class="table-user">
                                <div class="avatar-placeholder" style="width:36px;height:36px;font-size:12px;">{{ $b->user->initials }}</div>
                                <div class="table-user-info">
                                    <div class="name">{{ $b->user->name }}</div>
                                    <div class="sub">{{ $b->user->nis_nip ?: '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ Str::limit($b->book->judul, 30) }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $b->book->kode_buku }}</div>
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
                            @if($b->status === 'dipinjam')
                                <form method="POST" action="{{ route('borrowings.return', $b->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Proses pengembalian buku? {{ $b->isOverdue() ? 'Denda keterlambatan akan dihitung otomatis.' : '' }}')">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                <span style="font-size:12px;color:var(--text-muted);">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
                                <h3>Belum ada data peminjaman</h3>
                                <p>Transaksi peminjaman buku akan muncul di sini</p>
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
        <div class="pagination-info">
            Menampilkan {{ $borrowings->firstItem() }}-{{ $borrowings->lastItem() }} dari {{ $borrowings->total() }} transaksi
        </div>
        {{ $borrowings->links() }}
    </div>
    @endif
</div>
@endsection
