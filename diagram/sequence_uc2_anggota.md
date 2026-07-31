# Sequence Uc2 Anggota

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant View
    participant Controller
    participant PhpSpreadsheet
    participant Database

    Admin->>View: Buka halaman Anggota, klik Import
    Admin->>View: Upload file excel & Submit
    View->>Controller: POST /members/import
    Controller->>PhpSpreadsheet: Load file excel
    PhpSpreadsheet-->>Controller: Return array data (baris per baris)
    
    loop Setiap Baris Excel
        Controller->>Database: Cek duplikasi Email
        alt Tidak Duplikat
            Controller->>Database: INSERT INTO users
        end
    end
    
    Controller-->>View: Redirect with Success
    View-->>Admin: Tampilkan "Berhasil import anggota"
```
