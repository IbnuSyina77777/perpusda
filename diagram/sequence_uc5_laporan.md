# Sequence Uc5 Laporan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant View
    participant Controller
    participant Database
    participant DomPDF

    Admin->>View: Set tanggal awal & akhir
    Admin->>View: Klik "Cetak PDF"
    View->>Controller: GET /reports/export-pdf?start_date=..&end_date=..
    
    Controller->>Database: SELECT * FROM borrowings WHERE tanggal_pinjam BETWEEN start AND end
    Database-->>Controller: Return Collection Data
    
    Controller->>DomPDF: loadView('reports.pdf', data)
    DomPDF->>DomPDF: Proses konversi HTML -> PDF
    DomPDF-->>Controller: Return PDF Blob
    
    Controller-->>Admin: Download Stream file "laporan.pdf"
```
