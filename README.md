DANA RIYADI

Tools yang digunakan :
- WordPress 7.1.5
- PHP 8.3.28 
- Laragon 
- Git & GitHub
- Gemini AI & Copilot AI

Letak tema yg saya buat : wp-content/themes/test-wordpress
Nama tema : Test WordPress
Nama database : test-wordpress

Cara install pada komputer lokal :
- clone code dari github
- masukan folder pada folder laragon didalam folder www
- pasang dan jalankan laragon
- masuk ke https://localhost/wordpress
- ke menu Appearance > Themes, lalu pilih tema "Test WordPress" dan aktifkan
- ke menu Settings > Permalinks, dan pilih post name dan save changes
- masuk ke Pages > Add New; Isi judul dengan "Pendaftaran Pelatihan"
- di panel kanan (Page > Template), pilih Halaman Pendaftaran Multi-Step, lalu klik Publish
- masuk ke menu Program Pelatihan > Jenis Sertifikasi
- tambahkan "Sertifikasi" dan "Non Sertifikasi"
- kemudian upload logo website pada apperance > customize
- atur elemen lainnya jika diperlukan

Fitur tambahan :
- pada wp admin terdapat menu tambahan yaitu program pelatian untuk memasukkan data pelatihan, menu pendaftaran peserta untuk mengelola data pendaftar pelatihan, dan menu pendaftaran penyelenggara untuk mengelola data pendaftar penyelenggara pelatihan
- animasi loading pada fitur filter pelatihan
- notifikasi berhasil dan gagal pada formulir pendaftaran pelatihan ataupun penyelenggara
- tombol back to top
- halaman 404 untuk halaman yang belum tersedia
- dan efek kecil lainnya

Penggunaan AI :
- membuat alur pengerjaan yang paling sesuai
- membuat seluruh kode pada file (sebagian besar)

Tanpa AI :
- membuat struktur folder dan file
- mengatur pada dashboard admin wordpress
- mengecek keresponsifan website

- mencari bug atau error yang terjadi (dibawah ini merupakan bug yg ditemukan):
kekurangan pada pada desain 1.1 :
- logo masih bentuk tulisan bukan bentuk foto
- background masih warna polos, belum berupa foto
- background foto masih kurang lebar kebawah
- space atas menu bar kurang lebar
- perbaiki elemen garis biru kurang tebal dan lengkung serta ukuran fontnya
- menyamakan panjang icon filter sertifikat dan menambahkan tanda silang pada fitur searchnya
- perbaiki angka pada paginasi agar defaultnya 1
- tambahkan animasi loading fitur pencarian pelatihan
- ubah agar filter pada sertfikasi itu dinamis datanya terutama yg lokasi dan kategori
- bug pada filter blank putih
- preview kategori belum sesuai database

kekurangan pada pada desain 1.2 :
- informasi tanggal, tatap muka, dan lokasi harusnya rata kiri semua
- tulisan overview dlln kurang tebal
- fontnya berbeda
- jadwal yang tersedia antara block baris atas dan bawah harusnya dipisah, dan radius lengkungnya kurang
- form daftar pelatihan sekarang belum berfungsi

kekurangan pada desain 1.3 :
- icon tombol besarnya tidak sama

cara mengakses :
- desain 1.1 = halaman awal ketika membuka website
- desain 1.2 = halaman detail pelatihan, klik salah satu pelatihan pada desain 1.1
- desain 1.3 = klik tombol hubungi kami atau klik sub menu pendaftaran pelatihan pada menu pelatihan

- perbaikan bug menggunakan sedikit bantuan AI

