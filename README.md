Cara menjalankan lokal:

    1. composer instal
    2. cp .env.example .env && php artisan key:generate
    3. Atur koneksi database (DB_DATABASE=db_sibang) di .env
    4. php artisan migrate:fresh --seed
    5. npm install && npm run build (atau npm run dev)
    6. php artisan serve

Akun untuk Demo
( nurjaman / password123 untuk Owner )
( karyawan1 / password123 untuk Karyawan )