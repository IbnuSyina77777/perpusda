# Sequence Uc4 Sirkulasi

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant View
    participant Controller
    participant Database

    Admin->>View: Temukan data peminjaman
    Admin->>View: Klik tombol "Kembalikan"
    View->>Controller: POST /borrowings/{id}/return
    Controller->>Database: SELECT * FROM borrowings WHERE id = {id}
    Database-->>Controller: Data peminjaman
    
    Controller->>Database: UPDATE borrowings SET status = 'dikembalikan'
    Controller->>Database: UPDATE books SET jumlah_tersedia = jumlah_tersedia + 1 WHERE id = book_id
    Database-->>Controller: Success
    
    Controller-->>View: Redirect back with Success
    View-->>Admin: Tampilkan "Buku berhasil dikembalikan"
```
