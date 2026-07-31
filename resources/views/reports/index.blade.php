@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
@section('page-title', 'Laporan Peminjaman')
@section('page-subtitle', 'Rekapitulasi dan laporan transaksi perpustakaan')

@section('content')
<div class="stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalPeminjaman) }}</div>
        <div class="stat-card-label">Total Transaksi</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalTerlambat) }}</div>
        <div class="stat-card-label">Peminjaman Terlambat</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>
        <div class="stat-card-value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
        <div class="stat-card-label">Total Penerimaan Denda</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="filter-bar" style="margin-bottom:0;width:100%;">
            <div class="form-group" style="margin-bottom:0;">
                <input type="date" name="dari_tanggal" class="form-control" value="{{ request('dari_tanggal') }}" placeholder="Dari Tanggal">
            </div>
            <div style="color:var(--text-muted);font-size:12px;">s/d</div>
            <div class="form-group" style="margin-bottom:0;">
                <input type="date" name="sampai_tanggal" class="form-control" value="{{ request('sampai_tanggal') }}" placeholder="Sampai Tanggal">
            </div>
            <select name="status" class="form-control" style="width:auto;min-width:160px;">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            
            <div style="margin-left:auto;display:flex;gap:8px;">
                @if(request()->hasAny(['dari_tanggal', 'sampai_tanggal', 'status']))
                    <a href="{{ route('reports.index') }}" class="btn btn-ghost">Reset</a>
                @endif
                <a href="{{ route('reports.export-pdf', request()->all()) }}" target="_blank" class="btn btn-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    Cetak PDF
                </a>
            </div>
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tgl Pinjam</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>{{ $b->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $b->user->name }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ ucfirst($b->user->role) }} - {{ $b->user->nis_nip ?: '-' }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ Str::limit($b->book->judul, 40) }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $b->book->kode_buku }}</div>
                        </td>
                        <td><span class="badge badge-{{ $b->status_badge }}">{{ $b->status_label }}</span></td>
                        <td>Rp {{ number_format($b->denda, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px;">Tidak ada data laporan yang sesuai dengan filter.</td>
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
