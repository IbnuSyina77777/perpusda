@extends('layouts.app')

@section('title', 'Daftar Anggota')
@section('page-title', 'Manajemen Anggota')
@section('page-subtitle', 'Kelola data guru dan siswa')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div style="display: flex; gap: 12px;">
        <a href="{{ route('members.export') }}" class="btn btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export Excel
        </a>
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('importModal').style.display='flex'">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Import Excel
        </button>
    </div>
    <a href="{{ route('members.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Anggota
    </a>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="filter-bar" style="margin-bottom:0;width:100%;">
            <div class="search-box">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Cari nama, email, NIS/NIP..." value="{{ request('search') }}">
            </div>
            <select name="role" class="form-control" style="width:auto;min-width:160px;">
                <option value="">Semua Role</option>
                <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('members.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Role</th>
                        <th>Identitas (NIS/NIP)</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    <tr>
                        <td>
                            <div class="table-user">
                                @if($member->foto)
                                    <img src="{{ asset('storage/' . $member->foto) }}" class="table-user-avatar" alt="{{ $member->name }}">
                                @else
                                    <div class="table-user-avatar avatar-placeholder">{{ $member->initials }}</div>
                                @endif
                                <div class="table-user-info">
                                    <div class="name">{{ $member->name }}</div>
                                    <div class="sub">{{ $member->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($member->role === 'guru')
                                <span class="badge badge-primary">Guru</span>
                            @else
                                <span class="badge badge-info">Siswa</span>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:600;color:var(--text-primary);">{{ $member->nis_nip ?: '-' }}</div>
                            @if($member->role === 'siswa' && $member->kelas)
                                <div style="font-size:12px;color:var(--text-muted);">{{ strtoupper($member->tingkat) }} {{ $member->kelas }} {{ $member->jurusan ? '- ' . $member->jurusan : '' }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-size:13px;">{{ $member->no_telp ?: '-' }}</div>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('members.show', $member) }}" class="btn btn-ghost btn-sm" title="Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-ghost btn-sm" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('members.destroy', $member) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm btn-delete" title="Hapus" style="color:var(--danger);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <h3>Belum ada anggota</h3>
                                <p>Tambahkan anggota pertama ke perpustakaan</p>
                                <a href="{{ route('members.create') }}" class="btn btn-primary">Tambah Anggota</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($members->hasPages())
    <div class="card-footer">
        <div class="pagination-info">
            Menampilkan {{ $members->firstItem() }}-{{ $members->lastItem() }} dari {{ $members->total() }} anggota
        </div>
        {{ $members->links() }}
    </div>
    @endif
</div>

{{-- Modal Import --}}
<div id="importModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:999; align-items:center; justify-content:center; padding:20px; backdrop-filter:blur(4px);">
    <div class="card" style="width:100%; max-width:450px; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; padding:16px 24px;">
            <h3 style="margin:0; font-size:18px;">Import Data Anggota (Excel)</h3>
            <button type="button" onclick="document.getElementById('importModal').style.display='none'" style="background:none;border:none;cursor:pointer;color:var(--text-muted);display:flex;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('members.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="card-body" style="padding:24px;">
                <div class="form-group" style="margin:0;">
                    <label class="form-label">File Dokumen (.xlsx, .xls, .csv) <span class="required">*</span></label>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="padding:10px;">
                    <div style="background:var(--bg-secondary); padding:16px; border-radius:6px; margin-top:16px; font-size:13px; color:var(--text-secondary); line-height:1.5;">
                        <strong>Format Header Kolom yang dibutuhkan:</strong><br>
                        <code style="color:var(--primary);background:none;padding:0;display:block;line-height:1.6;margin:8px 0;">Role, NIS/NIP, Nama Lengkap, Email, Password, No. Telepon, Tingkat, Kelas, Rombel SMP, Jurusan SMK, Alamat Lengkap</code>
                        <ul style="margin:8px 0 0; padding-left:16px;">
                            <li>Pastikan baris pertama (row 1) adalah header tabel.</li>
                            <li><strong>Email</strong> wajib ada dan unik.</li>
                            <li>Jika <strong>Password</strong> kosong, akan di-set menjadi "password".</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-footer" style="display:flex; justify-content:flex-end; gap:12px; padding:16px 24px;">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('importModal').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Mulai Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
