@extends('layouts.app')

@section('title', 'Peminjaman Baru')
@section('page-title', 'Peminjaman Baru')
@section('page-subtitle', 'Catat transaksi peminjaman buku')

@section('content')
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Form Peminjaman</h3>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('borrowings.store') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Anggota Peminjam <span class="required">*</span></label>
                    <select name="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}" {{ old('user_id') == $m->id ? 'selected' : '' }}>
                                {{ $m->name }} ({{ ucfirst($m->role) }} - {{ $m->nis_nip ?: 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Buku yang Dipinjam <span class="required">*</span></label>
                    <select name="book_id" class="form-control @error('book_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $b)
                            <option value="{{ $b->id }}" {{ old('book_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->kode_buku }} - {{ $b->judul }} (Stok: {{ $b->jumlah_tersedia }})
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Pinjam <span class="required">*</span></label>
                    <input type="date" name="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    <div class="form-hint">Otomatis dihitung batas kembali: Siswa (7 hari), Guru (14 hari)</div>
                    @error('tanggal_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="2" placeholder="Catatan kondisi buku, dll...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="btn-group" style="margin-top:16px;">
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header">
                <h3>Aturan Peminjaman</h3>
            </div>
            <div class="card-body">
                <ul style="padding-left:20px;color:var(--text-secondary);line-height:1.8;">
                    <li>Maksimal buku yang dapat dipinjam oleh satu anggota pada waktu bersamaan adalah <strong>3 buku</strong>.</li>
                    <li>Sistem akan menolak jika anggota mencoba meminjam <strong>buku yang sama</strong> yang belum dikembalikan.</li>
                    <li>Durasi peminjaman untuk <strong>Siswa adalah 7 hari</strong>.</li>
                    <li>Durasi peminjaman untuk <strong>Guru adalah 14 hari</strong>.</li>
                    <li>Denda keterlambatan adalah <strong>Rp 1.000 per hari</strong>, dihitung otomatis oleh sistem saat buku dikembalikan.</li>
                </ul>
            </div>
        </div>

        <div class="alert alert-info">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <div style="font-size:13px;">Pastikan memeriksa kondisi fisik buku sebelum diserahkan kepada peminjam. Catat kerusakan pada kolom keterangan jika diperlukan.</div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
/* Custom styling for Select2 to match design system */
.select2-container .select2-selection--single {
    height: 42px;
    border: 1.5px solid var(--border-color);
    border-radius: var(--radius-md);
    background: var(--bg-input);
    display: flex;
    align-items: center;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--text-primary);
    padding-left: 16px;
    font-size: 13px;
    line-height: normal;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
    right: 8px;
}
.select2-dropdown {
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-lg);
    background: var(--bg-secondary);
}
.select2-search--dropdown .select2-search__field {
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    background: var(--bg-input);
    color: var(--text-primary);
    padding: 6px 12px;
}
.select2-container--default .select2-results__option {
    padding: 8px 16px;
    font-size: 13px;
    color: var(--text-primary);
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: var(--primary);
    color: white;
}
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('select[name="user_id"]').select2({
        placeholder: '-- Pilih Anggota --',
        width: '100%'
    });
    $('select[name="book_id"]').select2({
        placeholder: '-- Pilih Buku --',
        width: '100%'
    });
});
</script>
@endpush
