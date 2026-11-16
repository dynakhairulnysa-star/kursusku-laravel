# 📘 AI Usage Log - Pertemuan 12

> Dokumen ini mencatat riwayat penggunaan AI selama pengerjaan Praktikum Pemrograman Web III Pertemuan 12 (Relasi Database).

| No | ❓ Prompt / Masalah | 💡 Saran AI | ✅ Dipakai? | 📝 Alasan & Tindakan |
| :---: | :--- | :--- | :---: | :--- |
| 1 | Muncul error **`php : The term 'php' is not recognized`** saat menjalankan artisan di terminal VS Code. | AI menyarankan untuk menggunakan aplikasi **Cmder** bawaan Laragon, atau menambahkan PATH PHP ke Environment Variables Windows. | **Ya** | Cmder sudah terintegrasi dengan Laragon, sehingga perintah `php artisan` bisa langsung dijalankan tanpa setting ulang. |
| 2 | Muncul error **`Data truncated for column 'status'`** saat membuat Course dummy di Tinker. | AI menyarankan untuk mengecek migration `create_courses_table`. Ternyata kolom status menggunakan tipe **ENUM** (`draft`, `open`, `closed`), sehingga nilai `active` ditolak database. | **Ya** | Mengubah input status menjadi `open` sesuai aturan ENUM di database. Form pendaftaran berhasil menampilkan data. |
| 3 | Muncul error **`Class "Course" not found`** di Tinker. | AI menyarankan untuk menambahkan `use App\Models\Course;` di awal sesi Tinker sebelum menjalankan perintah. | **Ya** | Setiap kali masuk ke Tinker, Laravel perlu di-import ulang model yang akan digunakan. |
| 4 | Bagaimana cara menguji efek **Cascade Delete** pada database? | AI memberikan contoh perintah Tinker untuk membuat data dummy, menghapus Course/Participant, lalu memeriksa apakah data Enrollment ikut terhapus. | **Ya** | Berhasil membuktikan efek Cascade sesuai dengan panduan halaman 18-19 (data Enrollment terhapus, data master lain aman). |

---

### 🎯 Kesimpulan Pembelajaran

Berdasarkan praktikum Week 12 ini, saya menyimpulkan bahwa:
1. **Relasi Database sangat krusial**: Penggunaan *Foreign Key* dengan aturan `cascadeOnDelete()` memastikan tidak ada data yatim (*orphan data*) saat entitas induk dihapus.
2. **Validasi Berlapis**: Sistem keamanan data tidak hanya mengandalkan validasi Laravel (`Rule::unique`), tetapi juga *Composite Unique Index* di level database untuk mencegah pendaftaran ganda (*duplicate*).
3. **Pentingnya Eager Loading**: Penggunaan `with(['participant', 'course'])` pada Controller membuat proses pengambilan data laporan menjadi jauh lebih efisien dibandingkan query berulang.
4. **Problem Solving**: AI sangat membantu sebagai *tutor* untuk *debugging* error spesifik (seperti ENUM dan PATH), namun pemahaman alur logika (Input -> Proses -> Output) tetap harus diuji secara mandiri.

---

> [!NOTE]  
> **Catatan Penting**
> - Seluruh kode yang disarankan oleh AI telah **diuji secara manual** di terminal (Cmder) dan browser.
> - Saya dapat **menjelaskan alur logika** dari setiap kode yang diterapkan (misalnya cara kerja Foreign Key, relasi `hasMany` / `belongsTo`, dan aturan `cascadeOnDelete`).
> - AI digunakan sebagai **tutor** untuk membantu *debugging* dan memberikan referensi sintaks, bukan untuk membuat seluruh aplikasi secara otomatis.