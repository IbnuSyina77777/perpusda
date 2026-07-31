# Sequence Diagram

Berikut adalah Sequence Diagram untuk proses **Peminjaman Buku**. Diagram ini menjelaskan alur interaksi antara Aktor (Admin), Antarmuka (View), Pengendali (Controller), dan Basis Data (Model).

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant View as View (Frontend)
    participant Controller as BorrowingController
    participant Model as Database (MySQL)

    Admin->>View: Pilih Siswa & Pilih Buku
    Admin->>View: Klik Tombol "Proses Peminjaman"
    View->>Controller: HTTP POST /borrowings
    
    activate Controller
    Controller->>Model: SELECT * FROM books WHERE id = {book_id}
    activate Model
    Model-->>Controller: Return Data Buku
    deactivate Model
    
    alt Jika Stok Buku <= 0
        Controller-->>View: Redirect back with Error (Stok Kosong)
        View-->>Admin: Tampilkan Notifikasi "Stok buku sedang kosong"
    else Jika Stok Buku > 0
        Controller->>Model: Cek apakah user sedang meminjam buku ini (status='dipinjam')
        activate Model
        Model-->>Controller: Return true/false
        deactivate Model
        
        alt Jika Sedang Dipinjam
            Controller-->>View: Redirect back with Error (Sedang Dipinjam)
            View-->>Admin: Tampilkan Notifikasi "Anggota masih meminjam buku ini"
        else Jika Belum Dipinjam
            Controller->>Model: UPDATE books SET jumlah_tersedia = jumlah_tersedia - 1
            Controller->>Model: INSERT INTO borrowings (user_id, book_id, tanggal_pinjam, status)
            
            activate Model
            Model-->>Controller: Success (Affected Rows: 1)
            deactivate Model
            
            Controller-->>View: Redirect to /borrowings with Success
            View-->>Admin: Tampilkan Notifikasi "Buku berhasil dipinjam!"
        end
    end
    deactivate Controller
```
