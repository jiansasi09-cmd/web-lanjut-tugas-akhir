# ERD dan Struktur Database: Inventori & Gudang Multi Cabang

![ERD Inventori & Gudang](img/erd.png)

Sumber diagram: `docs/diagram-source/erd.dot` (Graphviz). Versi Mermaid:

```mermaid
erDiagram
  inv_cabang ||--o{ inv_stok : memiliki
  inv_barang ||--o{ inv_stok : tercatat_di
  inv_kategori ||--o{ inv_barang : mengelompokkan
  inv_cabang ||--o{ inv_transaksi : terjadi_di
  inv_barang ||--o{ inv_transaksi : melibatkan
  inv_supplier |o--o{ inv_transaksi : memasok
  inv_users ||--o{ inv_transaksi : mencatat
  inv_cabang |o--o{ inv_users : menugaskan
```

## Penjelasan tabel
| Tabel | Fungsi | Kunci |
|---|---|---|
| inv_cabang | Data cabang/gudang | PK id |
| inv_kategori | Kategori barang | PK id |
| inv_supplier | Pemasok barang | PK id |
| inv_users | Pengguna (admin / staff cabang) | PK id; FK cabang_id |
| inv_barang | Master barang, stok minimum | PK id; FK kategori_id; kode unik |
| inv_stok | Jumlah stok per barang per cabang | PK gabungan (cabang_id, barang_id) |
| inv_transaksi | Riwayat barang masuk/keluar | PK id; FK cabang, barang, supplier, user |

## Alasan desain
- Stok dipisah dari master barang (`inv_stok`) sehingga satu barang punya stok berbeda di tiap cabang; laporan konsolidasi = SUM stok semua cabang.
- `inv_transaksi` menyimpan jejak audit; stok diperbarui dalam satu transaksi database (BEGIN/COMMIT) dengan `FOR UPDATE` agar tidak terjadi stok negatif atau balapan data.
- Peringatan stok minimum: barang dengan `qty <= stok_min`, dihitung di server dan ditampilkan lewat JavaScript yang memuat ulang data tiap 8 detik.
- Keamanan: PDO prepared statement, password_hash/verify, token CSRF, escape output.
