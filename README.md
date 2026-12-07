# Pertemuan 6: Abstraction dan Polymorphism

* **Nama:** Valentina Febyola Kurniawaty
* **NIM:** 24.24.033026
* **Program Studi:** Pendidikan Teknologi Informasi
* **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
* **Institusi:** Universitas Muhammadiyah Palangkaraya

---

## Kapan Memilih `abstract class` dan Kapan Memilih `interface`?

### 1. Kapan Memilih `abstract class`
* **Ada hubungan *is-a* dan kesamaan identitas/domain yang kuat:** Misalnya `Lingkaran`, `Persegi`, `PersegiPanjang`, dan `Segitiga` semuanya *adalah* (`is-a`) `BangunDatar`.
* **Ingin berbagi implementasi konkret, properti, atau helper method:** `BangunDatar` dapat menyediakan method umum seperti `info()` atau properti bawaan yang dipakai bersama oleh seluruh kelas turunan, sambil mewajibkan method tertentu (`luas()` dan `keliling()`) diimplementasikan secara spesifik.
* **Pewarisan tunggal:** Di PHP, sebuah class hanya bisa melakukan `extends` satu `abstract class`.

### 2. Kapan Memilih `interface`
* **Fokus pada kontrak perilaku (*can-do* / kemampuan):** Misalnya `Email`, `WhatsApp`, dan `SMS` memiliki karakteristik berbeda, tetapi semuanya *dapat* (`can-do`) mengirim pesan melalui method `kirim(string $pesan): string`.
* **Dibutuhkan polimorfisme lintas hierarki atau multi-implementasi:** Sebuah class di PHP dapat mengimplementasikan banyak `interface` sekaligus (`implements A, B`), sehingga sangat cocok untuk menyatukan berbagai kanal atau layanan yang berbeda struktur internalnya.
* **Tidak memerlukan state/properti bersama:** `interface` mendefinisikan tanda tangan method publik sebagai kontrak yang harus dipenuhi oleh implementatornya.
  
