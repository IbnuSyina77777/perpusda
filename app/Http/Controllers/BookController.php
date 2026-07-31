<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%")
                  ->orWhere('kode_buku', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $kode = Book::generateKode();
        return view('books.create', compact('categories', 'kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|unique:books',
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'isbn' => 'nullable|string|max:20',
            'category_id' => 'required|exists:categories,id',
            'jumlah_total' => 'required|integer|min:1',
            'lokasi_rak' => 'nullable|string|max:50',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['jumlah_tersedia'] = $validated['jumlah_total'];

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'borrowings.user']);
        $recentBorrowings = $book->borrowings()->with('user')->latest()->limit(10)->get();
        return view('books.show', compact('book', 'recentBorrowings'));
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
            'isbn' => 'nullable|string|max:20',
            'category_id' => 'required|exists:categories,id',
            'jumlah_total' => 'required|integer|min:1',
            'lokasi_rak' => 'nullable|string|max:50',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        // Adjust jumlah_tersedia
        $diff = $validated['jumlah_total'] - $book->jumlah_total;
        $validated['jumlah_tersedia'] = max(0, $book->jumlah_tersedia + $diff);

        if ($request->hasFile('cover')) {
            // Delete old cover
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowings()->where('status', 'dipinjam')->exists()) {
            return redirect()->route('books.index')->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam!');
        }

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }

    public function catalog(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books = $query->orderBy('judul')->paginate(20)->withQueryString();
        $categories = Category::all();

        return view('books.catalog', compact('books', 'categories'));
    }

    public function export(Request $request)
    {
        $books = Book::with('category')->get();
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = [
            'Kode Buku', 'Judul', 'Pengarang', 'Penerbit', 'Tahun Terbit', 
            'ISBN', 'Kategori', 'Jumlah Total', 'Lokasi Rak', 'Deskripsi'
        ];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }
        
        $row = 2;
        foreach ($books as $book) {
            $sheet->setCellValue('A' . $row, $book->kode_buku);
            $sheet->setCellValue('B' . $row, $book->judul);
            $sheet->setCellValue('C' . $row, $book->pengarang);
            $sheet->setCellValue('D' . $row, $book->penerbit);
            $sheet->setCellValue('E' . $row, $book->tahun_terbit);
            $sheet->setCellValueExplicit('F' . $row, $book->isbn, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G' . $row, $book->category ? $book->category->name : '');
            $sheet->setCellValue('H' . $row, $book->jumlah_total);
            $sheet->setCellValue('I' . $row, $book->lokasi_rak);
            $sheet->setCellValue('J' . $row, $book->deskripsi);
            $row++;
        }
        
        $maxRow = max($row + 100, 500);
        $categories = Category::pluck('nama')->toArray();
        if (!empty($categories)) {
            $categoryFormula = '"' . implode(',', $categories) . '"';
            for ($i = 2; $i <= $maxRow; $i++) {
                $validation = $sheet->getCell('G' . $i)->getDataValidation();
                $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
                $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setFormula1($categoryFormula);
            }
        }
        
        foreach (range('A', 'J') as $colID) {
            $sheet->getColumnDimension($colID)->setAutoSize(true);
        }
        
        $fileName = 'katalog-buku-perpustakaan.xlsx';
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
                
                $judul = $getVal('Judul');
                if (empty($judul)) continue; 
                
                $kodeBuku = $getVal('Kode Buku');
                if (empty($kodeBuku)) {
                    $kodeBuku = Book::generateKode();
                } else if (Book::where('kode_buku', $kodeBuku)->exists()) {
                    continue; // Skip existing book based on exact Kode Buku
                }
                
                $kategoriNama = $getVal('Kategori');
                $kategoriId = null;
                if ($kategoriNama) {
                    $kategori = Category::firstOrCreate(['nama' => $kategoriNama]);
                    $kategoriId = $kategori->id;
                }
                
                if (!$kategoriId) {
                    $kategori = Category::firstOrCreate(['nama' => 'Umum']);
                    $kategoriId = $kategori->id;
                }
                
                Book::create([
                    'kode_buku' => $kodeBuku,
                    'judul' => $judul,
                    'pengarang' => $getVal('Pengarang') ?? 'Tanpa Pengarang',
                    'penerbit' => $getVal('Penerbit') ?? 'Tanpa Penerbit',
                    'tahun_terbit' => $getVal('Tahun Terbit') ?? date('Y'),
                    'isbn' => $getVal('ISBN') ?? null,
                    'category_id' => $kategoriId,
                    'jumlah_total' => (int) ($getVal('Jumlah Total') ?? 1),
                    'jumlah_tersedia' => (int) ($getVal('Jumlah Total') ?? 1),
                    'lokasi_rak' => $getVal('Lokasi Rak') ?? null,
                    'deskripsi' => $getVal('Deskripsi') ?? null,
                ]);
                $importedCount++;
            }

            return redirect()->back()->with('success', 'Berhasil mengimpor ' . $importedCount . ' buku baru!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }
}
