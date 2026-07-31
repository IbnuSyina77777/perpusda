# Activity Uc8 Riwayat

```mermaid
stateDiagram-v2
    [*] --> Buka_Riwayat_Peminjaman
    Buka_Riwayat_Peminjaman --> Tarik_Data_Berdasarkan_UserID
    Tarik_Data_Berdasarkan_UserID --> Tampilkan_Tabel_Data
    Tampilkan_Tabel_Data --> [*]
```
