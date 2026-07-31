@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')
@section('page-subtitle', 'Perbarui data anggota perpustakaan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Form Edit Anggota</h3>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('members.update', $member) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Role / Tipe Anggota <span class="required">*</span></label>
                    <select name="role" id="role-select" class="form-control @error('role') is-invalid @enderror" required>
                        <option value="siswa" {{ old('role', $member->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ old('role', $member->role) == 'guru' ? 'selected' : '' }}>Guru</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">NIS/NIP</label>
                    <input type="text" name="nis_nip" class="form-control @error('nis_nip') is-invalid @enderror" value="{{ old('nis_nip', $member->nis_nip) }}">
                    @error('nis_nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="6">
                    <div class="form-hint">Kosongkan jika tidak ingin mengubah password.</div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror" value="{{ old('no_telp', $member->no_telp) }}">
                    @error('no_telp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row-3" id="siswa-fields">
                <div class="form-group">
                    <label class="form-label">Tingkat</label>
                    <select name="tingkat" id="tingkat-select" class="form-control @error('tingkat') is-invalid @enderror">
                        <option value="">Pilih Tingkat</option>
                        <option value="smp" {{ old('tingkat', $member->tingkat) == 'smp' ? 'selected' : '' }}>SMP</option>
                        <option value="smk" {{ old('tingkat', $member->tingkat) == 'smk' ? 'selected' : '' }}>SMK</option>
                    </select>
                    @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-control @error('kelas') is-invalid @enderror">
                        <option value="">Pilih Kelas</option>
                        @foreach(['VII', 'VIII', 'IX', 'X', 'XI', 'XII'] as $k)
                            <option value="{{ $k }}" {{ old('kelas', $member->kelas) == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" id="smp-group" style="display: none;">
                    <label class="form-label">Rombel / Grup (Khusus SMP)</label>
                    <select name="jurusan_smp" class="form-control @error('jurusan_smp') is-invalid @enderror">
                        <option value="">Pilih Grup</option>
                        @foreach(range('A', 'J') as $letter)
                            <option value="{{ $letter }}" {{ old('jurusan_smp', $member->tingkat === 'smp' ? $member->jurusan : '') == $letter ? 'selected' : '' }}>{{ $letter }}</option>
                        @endforeach
                    </select>
                    @error('jurusan_smp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" id="smk-group" style="display: none;">
                    <label class="form-label">Jurusan & Rombel (Khusus SMK)</label>
                    <select name="jurusan_smk" class="form-control @error('jurusan_smk') is-invalid @enderror">
                        <option value="">Pilih Jurusan</option>
                        @foreach([
                            'TKJ 1', 'TKJ 2', 'TKJ 3', 'TKJ 4', 'TKJ 5',
                            'TBSM 1', 'TBSM 2', 'TBSM 3', 'TBSM 4', 'TBSM 5',
                            'Akuntansi 1', 'Akuntansi 2', 'Akuntansi 3', 'Akuntansi 4', 'Akuntansi 5'
                        ] as $j)
                            <option value="{{ $j }}" {{ old('jurusan_smk', $member->tingkat === 'smk' ? $member->jurusan : '') == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jurusan_smk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $member->alamat) }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Foto Profil</label>
                @if($member->foto)
                    <div style="margin-bottom:12px;">
                        <img src="{{ asset('storage/' . $member->foto) }}" alt="Foto saat ini" style="width:100px;height:100px;object-fit:cover;border-radius:50%;">
                    </div>
                @endif
                <div class="file-upload" style="max-width:300px;padding:24px;">
                    <input type="file" name="foto" accept="image/*" style="display:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p style="font-size:12px;">Upload foto baru<br><span class="browse">Pilih File</span></p>
                </div>
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="btn-group" style="margin-top:16px;">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role-select');
    const siswaFields = document.getElementById('siswa-fields');
    const tingkatSelect = document.getElementById('tingkat-select');
    const smpGroup = document.getElementById('smp-group');
    const smkGroup = document.getElementById('smk-group');

    function toggleFields() {
        if (roleSelect.value === 'guru') {
            siswaFields.style.display = 'none';
        } else {
            siswaFields.style.display = 'grid';
            toggleJurusan();
        }
    }

    function toggleJurusan() {
        if (tingkatSelect.value === 'smk') {
            smkGroup.style.display = 'block';
            smpGroup.style.display = 'none';
        } else if (tingkatSelect.value === 'smp') {
            smpGroup.style.display = 'block';
            smkGroup.style.display = 'none';
        } else {
            smkGroup.style.display = 'none';
            smpGroup.style.display = 'none';
        }
    }

    roleSelect.addEventListener('change', toggleFields);
    tingkatSelect.addEventListener('change', toggleJurusan);
    
    toggleFields(); // Initial check
});
</script>
@endpush
