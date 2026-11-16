# AI Usage Log - Pertemuan 12

Dokumen ini mencatat penggunaan AI selama pengerjaan Praktikum Pemrograman Web III Pertemuan 12 (Relasi Database).

| Prompt / pertanyaan | Saran AI | Dipaka? | Alasan |
| :--- | :--- | :--- | :--- |
| Kenapa muncul error `php : The term 'php' is not recognized` saat menjalankan artisan di terminal VS Code? | AI menyarankan untuk menggunakan aplikasi Cmder bawaan Laragon, atau menambahkan PATH PHP ke Environment Variables Windows. | Ya | Cmder sudah terintegrasi dengan Laragon, sehingga perintah `php artisan` bisa langsung dijalankan tanpa setting ulang. |
| Kenapa muncul error `Data truncated for column 'status'` saat membuat Course dummy di Tinker? | AI menyarankan untuk mengecek migration `create_courses_table`. Ternyata kolom status menggunakan tipe ENUM (`draft`, `open`, `closed`), sehingga nilai `active` ditolak database. | Ya | Mengubah input status menjadi `open` sesuai aturan ENUM di database. Form pendaftaran berhasil menampilkan data. |
| Kenapa muncul error `Class "Course" not found` di Tinker? | AI menyarankan untuk menambahkan `use App\Models\Course;` di awal sesi Tinker sebelum menjalankan perintah. | Ya | Setiap kali masuk ke Tinker, Laravel perlu di-import ulang model yang akan digunakan. |
| Bagaimana cara menguji efek *Cascade Delete* pada database? | AI memberikan contoh perintah Tinker untuk membuat data dummy, menghapus Course/Participant, lalu memeriksa apakah data Enrollment ikut terhapus. | Ya | Berhasil membuktikan efek Cascade sesuai dengan panduan halaman 18-19. |

## Catatan Penting

- Seluruh kode yang disarankan oleh AI telah **diuji secara manual** di terminal (Cmder) dan browser.
- Saya dapat **menjelaskan alur logika** dari setiap kode yang diterapkan (misalnya cara kerja Foreign Key, relasi `hasMany` / `belongsTo`, dan aturan `cascadeOnDelete`).
- AI digunakan sebagai **tutor** untuk membantu *debugging* dan memberikan referensi sintaks, bukan untuk membuat seluruh aplikasi secara otomatis.