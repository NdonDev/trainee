# Laravel + AJAX Starter Project

Starter project สำหรับเริ่มต้นพัฒนาเว็บแอปด้วย **Laravel** และ **jQuery AJAX** พร้อมตัวอย่างระบบ CRUD จัดการข้อมูล Trainee (เพิ่ม / แก้ไข / ลบ / ดูรายละเอียด) โดยไม่ต้อง reload หน้าเว็บ

## คุณสมบัติ

- CRUD ข้อมูล Trainee ผ่าน AJAX (jQuery)
- โหลดตารางข้อมูลแบบ dynamic ด้วย AJAX + DataTables
- แจ้งเตือนด้วย SweetAlert2
- UI ด้วย Bootstrap 5
- Validation ฝั่ง Server พร้อมข้อความภาษาไทย
- รองรับ SQLite (ค่าเริ่มต้น) หรือ MySQL/MariaDB

## เทคโนโลยีที่ใช้

| ส่วน | เทคโนโลยี |
|------|-----------|
| Backend | Laravel 13, PHP 8.3+ |
| Frontend | jQuery, Bootstrap 5, DataTables, SweetAlert2 |
| Database | SQLite (default) / MySQL |

## ความต้องการของระบบ

- PHP >= 8.3
- Composer
- Node.js >= 18 และ npm
- SQLite extension (เปิดอยู่ใน PHP โดยปกติ)
- (ทางเลือก) MySQL/MariaDB หากไม่ใช้ SQLite

## วิธีติดตั้ง

### 1. Clone โปรเจกต์

```bash
git clone https://github.com/<username>/<repository>.git
cd <repository>
```

### 2. ติดตั้ง Dependencies

```bash
composer install
npm install
```

### 3. ตั้งค่า Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. ตั้งค่าฐานข้อมูล

#### ตัวเลือก A: SQLite (แนะนำสำหรับเริ่มต้น)

ค่าใน `.env` จะเป็นแบบนี้อยู่แล้ว:

```env
DB_CONNECTION=sqlite
```

สร้างไฟล์ database แล้วรัน migration:

```bash
touch database/database.sqlite
php artisan migrate
```

#### ตัวเลือก B: MySQL (เช่น XAMPP)

แก้ไขไฟล์ `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trainee
DB_USERNAME=root
DB_PASSWORD=
```

สร้าง database ใน phpMyAdmin หรือ MySQL แล้วรัน:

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

## วิธีอัปโหลดขึ้น GitHub (Public Repository)

### 1. สร้าง Repository บน GitHub

1. เข้า [github.com/new](https://github.com/new)
2. ตั้งชื่อ repository (เช่น `laravel-ajax-starter`)
3. เลือก **Public**
4. **ไม่ต้อง** เลือก "Add a README" (เพราะมีอยู่แล้วในโปรเจกต์)
5. กด **Create repository**

### 2. Push โค้ดจากเครื่อง

```bash
cd /path/to/trainee

# เริ่ม git (ถ้ายังไม่มี)
git init

# ตรวจสอบว่า .env ไม่อยู่ใน staging (มีใน .gitignore แล้ว)
git status

git add .
git commit -m "Initial commit: Laravel + AJAX starter project"

git branch -M main
git remote add origin https://github.com/<username>/<repository>.git
git push -u origin main
```

### สิ่งที่ไม่ควร commit

ไฟล์เหล่านี้ถูก ignore ไว้แล้วใน `.gitignore`:

- `.env` (ข้อมูลลับ / config เครื่อง)
- `vendor/`
- `node_modules/`
- `storage/logs/`

> **หมายเหตุ:** อย่า commit ไฟล์ `.env` ขึ้น GitHub โดยเด็ดขาด

## การใช้งาน AJAX ในโปรเจกต์

- **โหลดตาราง:** `GET /trainee/table` คืนค่า HTML partial
- **Create / Update / Delete:** ส่ง `POST` พร้อม `_token` (CSRF) คืนค่า JSON `{ status, message }`
- ดูตัวอย่างได้ที่ `resources/views/trainee/index.blade.php` และ `create.blade.php`

## License

โปรเจกต์นี้อิงจาก [Laravel Framework](https://laravel.com) ซึ่งเป็น open-source software ภายใต้ [MIT license](https://opensource.org/licenses/MIT).
