<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nis_nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $members = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:guru,siswa',
            'nis_nip' => 'nullable|string|max:30',
            'tingkat' => 'nullable|in:smp,smk',
            'kelas' => 'nullable|string|max:20',
            'jurusan_smp' => 'nullable|string|max:10',
            'jurusan_smk' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('members', 'public');
        }

        if (isset($validated['tingkat'])) {
            if ($validated['tingkat'] === 'smp') {
                $validated['jurusan'] = $validated['jurusan_smp'] ?? null;
            } else if ($validated['tingkat'] === 'smk') {
                $validated['jurusan'] = $validated['jurusan_smk'] ?? null;
            }
        }
        unset($validated['jurusan_smp'], $validated['jurusan_smk']);

        User::create($validated);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function show(User $member)
    {
        $member->load(['borrowings.book']);
        $borrowings = $member->borrowings()->with('book')->latest()->paginate(10);
        return view('members.show', compact('member', 'borrowings'));
    }

    public function edit(User $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $member->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:guru,siswa',
            'nis_nip' => 'nullable|string|max:30',
            'tingkat' => 'nullable|in:smp,smk',
            'kelas' => 'nullable|string|max:20',
            'jurusan_smp' => 'nullable|string|max:10',
            'jurusan_smk' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('foto')) {
            if ($member->foto) {
                Storage::disk('public')->delete($member->foto);
            }
            $validated['foto'] = $request->file('foto')->store('members', 'public');
        }

        if (isset($validated['tingkat'])) {
            if ($validated['tingkat'] === 'smp') {
                $validated['jurusan'] = $validated['jurusan_smp'] ?? null;
            } else if ($validated['tingkat'] === 'smk') {
                $validated['jurusan'] = $validated['jurusan_smk'] ?? null;
            }
        }
        unset($validated['jurusan_smp'], $validated['jurusan_smk']);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil diperbarui!');
    }

    public function destroy(User $member)
    {
        if ($member->borrowings()->where('status', 'dipinjam')->exists()) {
            return redirect()->route('members.index')->with('error', 'Anggota tidak bisa dihapus karena masih memiliki peminjaman aktif!');
        }

        if ($member->foto) {
            Storage::disk('public')->delete($member->foto);
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus!');
    }

    public function export(Request $request)
    {
        $users = User::where('role', '!=', 'admin')->get();
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = [
            'Role', 'NIS/NIP', 'Nama Lengkap', 'Email', 'Password', 
            'No. Telepon', 'Tingkat', 'Kelas', 'Rombel SMP', 'Jurusan SMK', 'Alamat Lengkap'
        ];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }
        
        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $user->role);
            $sheet->setCellValueExplicit('B' . $row, $user->nis_nip, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $row, $user->name);
            $sheet->setCellValue('D' . $row, $user->email);
            $sheet->setCellValueExplicit('F' . $row, $user->no_telp, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G' . $row, strtoupper($user->tingkat));
            $sheet->setCellValue('H' . $row, $user->kelas);
            $sheet->setCellValue('I' . $row, $user->tingkat === 'smp' ? $user->jurusan : '');
            $sheet->setCellValue('J' . $row, $user->tingkat === 'smk' ? $user->jurusan : '');
            $sheet->setCellValue('K' . $row, $user->alamat);
            $row++;
        }
        
        $maxRow = max($row + 100, 500);
        
        $validationLists = [
            'A' => '"siswa,guru"',
            'G' => '"SMP,SMK"',
            'H' => '"VII,VIII,IX,X,XI,XII"',
            'I' => '"A,B,C,D,E,F,G,H,I,J"',
            'J' => '"TKJ 1,TKJ 2,TKJ 3,TKJ 4,TKJ 5,TBSM 1,TBSM 2,TBSM 3,TBSM 4,TBSM 5,Akuntansi 1,Akuntansi 2,Akuntansi 3,Akuntansi 4,Akuntansi 5"'
        ];
        
        foreach ($validationLists as $colID => $formula) {
            for ($i = 2; $i <= $maxRow; $i++) {
                $validation = $sheet->getCell($colID . $i)->getDataValidation();
                $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
                $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setFormula1($formula);
            }
        }
        
        for ($i = $row; $i <= $maxRow; $i++) {
            $sheet->setCellValue('D' . $i, '=IF(C'.$i.'="","",LOWER(SUBSTITUTE(C'.$i.'," ",""))&"@dharmaagung.sch.id")');
            $sheet->setCellValue('E' . $i, '=IF(C'.$i.'="","","password")');
        }
        
        foreach (range('A', 'K') as $colID) {
            $sheet->getColumnDimension($colID)->setAutoSize(true);
        }
        
        $fileName = 'anggota-perpustakaan.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'excel');
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($tempFile);
        
        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120'
        ]);

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->file('file')->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
            
            if (empty($rows) || count($rows) < 2) {
                return redirect()->back()->with('error', 'File Excel kosong atau format tidak valid.');
            }
            
            $headers = $rows[1];
            $headerMap = [];
            foreach ($headers as $col => $headerName) {
                if ($headerName) $headerMap[trim($headerName)] = $col;
            }
            
            $importedCount = 0;
            for ($i = 2; $i <= count($rows); $i++) {
                $row = $rows[$i];
                
                $getVal = function($colName) use ($row, $headerMap) {
                    if (isset($headerMap[$colName])) {
                        return $row[$headerMap[$colName]] ?? null;
                    }
                    return null;
                };
                
                $email = $getVal('Email');
                if (empty($email) || User::where('email', $email)->exists()) continue;
                
                $nama = $getVal('Nama Lengkap') ?? $getVal('Nama');
                if (empty($nama)) continue; 
                
                $password = $getVal('Password');
                
                $tingkat = strtolower(trim($getVal('Tingkat') ?? ''));
                $tingkat = $tingkat === '' ? null : $tingkat;
                
                User::create([
                    'name' => $nama,
                    'email' => $email,
                    'password' => Hash::make(!empty($password) ? $password : 'password'),
                    'role' => strtolower($getVal('Role') ?? 'siswa'),
                    'nis_nip' => $getVal('NIS/NIP') ?? null,
                    'no_telp' => $getVal('No. Telepon') ?? $getVal('No Telepon') ?? null,
                    'tingkat' => $tingkat,
                    'kelas' => $getVal('Kelas') ?? null,
                    'jurusan' => ($tingkat === 'smp') ? ($getVal('Rombel SMP') ?? null) : ($getVal('Jurusan SMK') ?? null),
                    'alamat' => $getVal('Alamat Lengkap') ?? $getVal('Alamat') ?? null,
                ]);
                $importedCount++;
            }

            return redirect()->back()->with('success', 'Berhasil mengimpor ' . $importedCount . ' anggota baru!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }
}
