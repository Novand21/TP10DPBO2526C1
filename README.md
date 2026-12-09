## Janji
Saya Muhamad Raditya Novandrian dengan NIM 2508283 mengerjakan TP-10 dalam mata kuliah DPBO untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan.

### Desain Class & Arsitektur MVVM
- **Arsitektur MVVM (Model-View-ViewModel):** Memisahkan pengelolaan database (`Models/`), logika aplikasi & data binding (`ViewModels/`), serta tampilan antarmuka HTML murni (`Views/`).

- **Struktur Database (`db_pokemon`):** Terdiri dari 4 tabel dengan 3 relasi Foreign Key yang masing-masing memiliki alur CRUD lengkap:
  - `regions`: Menyimpan data wilayah (`id`, `name`, `professor`).
  - `types`: Menyimpan data elemen Pokémon (`id`, `name`, `color_code`).
  - `trainers`: Menyimpan data trainer (`id`, `name`, `badges`, `region_id` -> FK ke `regions.id`).
  - `pokemons`: Menyimpan data Pokémon (`id`, `name`, `level`, `type_id` -> FK ke `types.id`, `trainer_id` -> FK ke `trainers.id`).

## Penjelasan Atribut dan Methods

### Class `Database` (`config/Database.php`)
- **Atribut:** `$host`, `$dbName`, `$username`, `$password`, dan `$conn` (`private`).
- **Method Utama:**
  - `getConnection()`: Membuat (jika belum ada) dan mengembalikan instance koneksi PDO ke database MySQL.

### Models (`Region`, `Type`, `Trainer`, `Pokemon`)
- **Deskripsi:** Menangani seluruh query database untuk masing-masing tabel menggunakan PDO.
- **Atribut:** `$db` (`private PDO`) untuk menyimpan koneksi database.
- **Methods Utama CRUD:**
  - `getAll()`: Mengambil seluruh data dari tabel (disertai `JOIN` pada `Trainer` dan `Pokemon` untuk menampilkan nama relasi).
  - `getById($id)`: Mengambil satu baris data spesifik berdasarkan `id` untuk kebutuhan form edit.
  - `create(...)`: Menambahkan data baru ke dalam tabel.
  - `update(...)`: Memperbarui data yang sudah ada berdasarkan `id`.
  - `delete($id)`: Menghapus data dari tabel berdasarkan `id`.

### ViewModels (`RegionViewModel`, `TypeViewModel`, `TrainerViewModel`, `PokemonViewModel`)
- **Deskripsi:** Menjembatani Model dan View, memproses request CRUD, melakukan sanitasi data, serta me-render template HTML.
- **Atribut:** Instance Model yang dibutuhkan masing-masing modul (misalnya `$pokemonModel`, `$typeModel`, dan `$trainerModel` pada `PokemonViewModel`).
- **Methods Utama:**
  - `handleRequest($action)`: Menentukan operasi CRUD yang dijalankan (`index`, `create`, `store`, `edit`, `update`, `delete`).
  - `index()`: Mengambil data dari Model, menyusun baris tabel HTML, dan mengisinya ke placeholder `{{rows}}` pada template `*_list.html`.
  - `showForm($id)`: Mengisi placeholder form (`{{form_title}}`, `{{form_action}}`, nilai input, dan dropdown relasi) pada template `*_form.html`.
  - `renderLayout($title, $content)`: Menggabungkan judul halaman, status tab aktif, dan konten utama ke dalam `Views/layout.html`.

### Views (`Views/*.html`)
- **Deskripsi:** Menggunakan file `.html` murni tanpa tag `<?php ... ?>` (`layout.html`, `*_list.html`, `*_form.html`).
- **Data Binding:** Menggunakan placeholder `{{...}}` (seperti `{{content}}`, `{{rows}}`, `{{name}}`) yang dibaca oleh ViewModel melalui `file_get_contents()` dan diganti menggunakan `str_replace()`.

## Penjelasan Alur Program
Aplikasi dimulai dari `index.php` yang membaca parameter `page` (`pokemon`, `trainer`, `type`, `region`) untuk memilih ViewModel aktif, serta parameter `action` (`index`, `create`, `store`, `edit`, `update`, `delete`) untuk menjalankan proses CRUD. Seluruh query SQL menggunakan PDO Prepared Statements, input numerik dikonversi ke `(int)`. Antarmuka menampilkan navigasi tab di bagian atas untuk berpindah antar tabel (`Pokémons`, `Trainers`, `Types`, `Regions`), lengkap dengan fitur crud di setiap halaman.

## Dokumentasi (Video)


https://github.com/user-attachments/assets/3f02dc7d-92a3-45c4-9ffa-9016b792de43


