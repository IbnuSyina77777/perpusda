# Sequence Uc3 Buku

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant View
    participant Controller
    participant Storage
    participant Database

    Admin->>View: Isi form tambah buku
    Admin->>View: Upload sampul & Klik Simpan
    View->>Controller: POST /books (Multipart)
    Controller->>Controller: Validasi data request
    
    opt Jika ada file cover
        Controller->>Storage: Simpan gambar ke folder /public/covers
        Storage-->>Controller: Return path gambar
    end
    
    Controller->>Database: INSERT INTO books (judul, pengarang, ..., cover_path)
    Database-->>Controller: Success
    Controller-->>View: Redirect /books with Success
    View-->>Admin: Tampilkan "Buku berhasil ditambahkan"
```
