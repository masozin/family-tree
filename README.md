# Family Tree

Aplikasi silsilah keluarga berbasis Laravel 12 + Blade + D3.js. Satu aplikasi dapat menampung banyak keluarga: super admin mengelola keluarga dan akunnya, admin keluarga mengelola anggota dan relasinya, dan pohon keluarga tampil publik di `/tree/{slug}`.

## Menjalankan Aplikasi

Syarat: PHP 8.2+, Composer, Node.js, dan database (MySQL/SQLite).

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Seeder membuat dua peran (`super_admin`, `family_admin`) dan akun super admin awal:

- Email: `admin@familytree.com`
- Kata sandi: `password`

Ganti kata sandi akun tersebut segera setelah login pertama.

## Catatan Desain Struktur Pohon


         (ayah)---o---(ibu)
                  |
   +-----------------------------+
(anak1)-o-[mantu1]       (anak2)-o-[mantu2]
        |                        |
        +                        +
     (cucu1)                    (cucu2)


    
(ayah)---o---(ibu)      (anak1)    (anak2)--o--[mantu2]    (cucu2)

      [istri 1]--o--(Person)--o--[istri 2]
                 |            |
             +--------+       +
          (anak)    (anak)  (anak)

gambaran hasil yang diinginkan

                ( )-o-( )
                    |
      +---------+------------------+
     ( )-o-[ ] ( )--o--[1]-o-[2]  ( )
         |          |         |
      +---          +         +
     ( )-o-[ ]     ( )       { }
            |       |
         +-----+    +
        ( )   ( )  ( )


o   = node pernikahan
( ) = keluarga kandung
[ ] = pasangan / menantu
[1],[2] = pasangan (suami/istri) ke 1 / ke 2
{ } = anak bawaan dari pasangan (tiri)

- setiap pasangan terhubung oleh node pernikahan
- anak lahir dibawah node pernikahan
- anak tiri dibawah node pasangan
- setiap row adalah generasi (row 1 generasi pertama, row kedua generasi ke 2, dst)
- jarak antar node harus efisien tapi jangan ada yang tumpang tindih per row
- bedakan garis keturunan dan garis pernikahan
- garis dan node harus terhubung dengan benar

