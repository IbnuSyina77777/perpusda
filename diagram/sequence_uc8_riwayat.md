# Sequence Uc8 Riwayat

```mermaid
sequenceDiagram
    autonumber
    actor SiswaGuru
    participant View
    participant Controller
    participant Database

    SiswaGuru->>View: Buka menu "Peminjaman Saya"
    View->>Controller: GET /my-borrowings
    Controller->>Controller: Dapatkan Auth::id()
    Controller->>Database: SELECT * FROM borrowings WHERE user_id = {Auth::id}
    Database-->>Controller: Collection Peminjaman
    Controller-->>View: Render View (Borrowings)
    View-->>SiswaGuru: Tampilkan Tabel Riwayat Sendiri
```
