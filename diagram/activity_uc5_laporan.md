# Activity Uc5 Laporan

```mermaid
stateDiagram-v2
    [*] --> Buka_Menu_Laporan
    Buka_Menu_Laporan --> Pilih_Filter_Tanggal
    Pilih_Filter_Tanggal --> Klik_Cetak_PDF
    Klik_Cetak_PDF --> Sistem_Ambil_Data_DB
    Sistem_Ambil_Data_DB --> Render_HTML_Ke_PDF
    Render_HTML_Ke_PDF --> Download_File_PDF
    Download_File_PDF --> [*]
```
