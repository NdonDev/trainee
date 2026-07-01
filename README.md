# Laravel + AJAX Starter Project

Starter project สำหรับเริ่มต้นพัฒนาเว็บแอปด้วย **Laravel** และ **jQuery AJAX** พร้อมตัวอย่างระบบ CRUD จัดการข้อมูล Trainee (เพิ่ม / แก้ไข / ลบ / ดูรายละเอียด) โดยไม่ต้อง reload หน้าเว็บ

## คุณสมบัติ

- CRUD ข้อมูล Trainee ผ่าน AJAX (jQuery)
- โหลดตารางข้อมูลแบบ dynamic ด้วย AJAX + DataTables
- แจ้งเตือนด้วย SweetAlert2
- UI ด้วย Bootstrap 5
- Validation ฝั่ง Server พร้อมข้อความภาษาไทย
- ใช้ฐานข้อมูล MySQL / MariaDB

## เทคโนโลยีที่ใช้

| ส่วน | เทคโนโลยี |
|------|-----------|
| Backend | Laravel 11, PHP 8.2+ |
| Frontend | jQuery, Bootstrap 5, DataTables, SweetAlert2 |
| Database | MySQL / MariaDB |

## ความต้องการของระบบ

- PHP >= 8.2 (พร้อม extensions: `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)
- Composer
- Node.js >= 18 และ npm
- MySQL / MariaDB (เช่น XAMPP, Laragon, Docker)

## วิธีติดตั้ง

### 1. Clone โปรเจกต์

```bash
git clone https://github.com/NdonDev/trainee.git
cd trainee
```

### 2. ติดตั้ง Dependencies

```bash
composer install
npm install
```

> ใช้ `composer install` เท่านั้น อย่าใช้ `composer update` ตอนติดตั้งครั้งแรก

### แก้ปัญหา `composer install` ไม่ผ่าน

| อาการ | วิธีแก้ |
|-------|--------|
| PHP version ไม่ตรง | ตรวจด้วย `php -v` ต้องเป็น **8.2 ขึ้นไป** |
| missing ext-xxx | เปิด extension ใน `php.ini` (เช่น `mbstring`, `pdo_mysql`) แล้ว restart Apache |
| lock file ไม่ตรง | รัน `git pull` ให้ได้ `composer.lock` ล่าสุด แล้วรัน `composer install` อีกครั้ง |

### 3. ตั้งค่า Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. ตั้งค่าฐานข้อมูล MySQL

สร้าง database ชื่อ `trainee` ใน phpMyAdmin หรือ MySQL:

```sql
CREATE DATABASE trainee CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

ตรวจสอบค่าในไฟล์ `.env` (ค่าเริ่มต้นใน `.env.example`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trainee
DB_USERNAME=root
DB_PASSWORD=
```

> ปรับ `DB_USERNAME` และ `DB_PASSWORD` ให้ตรงกับเครื่องของคุณ

รัน migration:

```bash
php artisan migrate
```

### 5. Build Frontend Assets

```bash
npm run build
```

### 6. รันโปรเจกต์

```bash
php artisan serve
```

เปิดเบราว์เซอร์ที่ [http://127.0.0.1:8000](http://127.0.0.1:8000) ระบบจะ redirect ไปหน้า `/trainee` อัตโนมัติ

### ติดตั้งแบบรวดเดียว (ใช้ Composer Script)

```bash
composer run setup
```

คำสั่งนี้จะทำ `composer install`, สร้าง `.env`, generate key, migrate, `npm install` และ `npm run build` ให้

> **หมายเหตุ:** ต้องสร้าง database `trainee` ใน MySQL ก่อนรันคำสั่งนี้

### โหมดพัฒนา (Dev)

```bash
composer run dev
```

รัน Laravel server, queue, logs และ Vite dev server พร้อมกัน

## โครงสร้างที่สำคัญ

```
app/
├── Http/Controllers/TraineeController.php   # Controller หลัก + JSON response
└── Models/Trainee.php                       # Eloquent Model

database/migrations/
└── *_create_trainees_table.php              # ตาราง trainees

resources/views/
├── layouts/app.blade.php                    # Layout หลัก (jQuery, Bootstrap, CDN)
└── trainee/                                 # หน้า CRUD + partials/table
```

## Routes

| Method | URL | คำอธิบาย |
|--------|-----|----------|
| GET | `/trainee` | หน้ารายการ |
| GET | `/trainee/table` | โหลดตาราง (AJAX HTML) |
| GET | `/trainee/create` | ฟอร์มเพิ่มข้อมูล |
| POST | `/trainee/store` | บันทึกข้อมูล (JSON) |
| GET | `/trainee/{id}/edit` | ฟอร์มแก้ไข |
| POST | `/trainee/update` | อัปเดตข้อมูล (JSON) |
| GET | `/trainee/{id}/show` | ดูรายละเอียด |
| POST | `/trainee/delete` | ลบข้อมูล (JSON) |

## การใช้งาน AJAX ในโปรเจกต์

- **โหลดตาราง:** `GET /trainee/table` คืนค่า HTML partial
- **Create / Update / Delete:** ส่ง `POST` พร้อม `_token` (CSRF) คืนค่า JSON `{ status, message }`
- ดูตัวอย่างได้ที่ `resources/views/trainee/index.blade.php` และ `create.blade.php`

## License

โปรเจกต์นี้อิงจาก [Laravel Framework](https://laravel.com) ซึ่งเป็น open-source software ภายใต้ [MIT license](https://opensource.org/licenses/MIT).
