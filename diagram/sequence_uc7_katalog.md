# Sequence Uc7 Katalog

```mermaid
sequenceDiagram
    autonumber
    actor SiswaGuru
    participant View
    participant Controller
    participant Database

    SiswaGuru->>View: Buka Katalog Buku
    View->>Controller: GET /catalog
    Controller->>Database: SELECT * FROM books ORDER BY judul
    Database-->>Controller: Collection Books
    Controller-->>View: Render View(Books)
    View-->>SiswaGuru: Tampilkan Daftar Buku
    
    SiswaGuru->>View: Ketik pencarian "Fisika" & Enter
    View->>Controller: GET /catalog?search=Fisika
    Controller->>Database: SELECT * FROM books WHERE judul LIKE '%Fisika%'
    Database-->>Controller: Collection Books (Filtered)
    Controller-->>View: Render View(Books)
    View-->>SiswaGuru: Tampilkan Hasil Pencarian
```
