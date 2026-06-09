# SMM Boost — Deploy Guide

## ไฟล์ที่เกี่ยวข้องกับการตั้งค่า

| ไฟล์ | หน้าที่ |
|------|---------|
| `.env` | ค่า config จริง (ห้าม commit) |
| `.env.example` | template สำหรับ reference |
| `config/env.php` | โหลด `.env` → `getenv()` |
| `config/db.php` | สร้าง `$pdo` + define constants |
| `.htaccess` | URL rewrite + security headers |

---

## 1. เตรียม Server

### PHP Requirements
- PHP ≥ 8.0
- Extensions: `pdo_mysql`, `curl`, `json`, `mbstring`, `openssl`

### Apache Modules
- `mod_rewrite` (สำหรับ SEO URL)
- `mod_headers` (สำหรับ security headers)
- `mod_deflate` + `mod_expires` (สำหรับ performance)

---

## 2. อัปโหลดไฟล์

```bash
# สิ่งที่ต้องอัปโหลด
/actions/
/admin/
/api/
/config/
/customer/
/includes/
/seo/
index.php
login.php
logout.php
product.php
portfolio.php
portfolio_detail.php
.htaccess
# ไม่ต้องอัปโหลด: .env, .git/, sql/
```

---

## 3. ตั้งค่า Database

### สร้าง Database บน Hosting

```sql
CREATE DATABASE smm_boost CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'smm_user'@'localhost' IDENTIFIED BY 'YOUR_STRONG_PASSWORD';
GRANT ALL PRIVILEGES ON smm_boost.* TO 'smm_user'@'localhost';
FLUSH PRIVILEGES;
```

### Import Schema

```bash
mysql -u smm_user -p smm_boost < sql/schema.sql
```

---

## 4. สร้างไฟล์ .env บน Server

สร้างไฟล์ `.env` ที่ root ของโปรเจค (ข้างๆ `index.php`):

```env
# Database
DB_HOST=localhost
DB_PORT=3306
DB_NAME=smm_boost
DB_USER=smm_user
DB_PASS=YOUR_STRONG_PASSWORD

# Site
SITE_NAME=SMM Boost
SITE_URL=https://yourdomain.com

# App
APP_ENV=production
APP_DEBUG=false

# Session
SESSION_SECURE=true
SESSION_LIFETIME=7200
```

---

## 5. แก้ .htaccess

เปิดไฟล์ `.htaccess` แก้ `RewriteBase`:

```apache
# ถ้า site อยู่ที่ root domain (https://yourdomain.com)
RewriteBase /

# ถ้าอยู่ใน subfolder (https://yourdomain.com/smm)
RewriteBase /smm/
```

---

## 6. ตั้งค่าผ่าน Admin Panel

เข้า `https://yourdomain.com/admin/` แล้วตั้งค่าเหล่านี้:

### Admin → ตั้งค่าระบบ (`admin/settings.php`)
- **ชื่อเว็บ** — SMM Boost
- **Site URL** — https://yourdomain.com
- **PromptPay ID** — เบอร์โทร/เลขบัตรประชาชน
- **Slip2Go API Token** — จาก app.slip2go.com
- **Slip2Go Endpoint** — https://connect.slip2go.com

### Admin → ผู้ให้บริการ (`admin/providers.php`)
- เพิ่ม provider (Perfectpanel / 247xd / OTP24HR)
- ใส่ API URL + API Key ของแต่ละ provider

---

## 7. สร้าง Admin User (ครั้งแรก)

```bash
# บน server ผ่าน SSH หรือ browser (ลบไฟล์นี้ทิ้งหลังใช้!)
php generate_admin_hash.php
```

หรือ insert ตรงใน DB:

```sql
INSERT INTO users (username, email, password_hash, role, is_active)
VALUES ('admin', 'admin@yourdomain.com', '$2y$12$...bcrypt_hash...', 'admin', 1);
```

---

## 8. Permissions (Linux Hosting)

```bash
# ไฟล์ทั่วไป
find . -type f -name "*.php" -exec chmod 644 {} \;

# โฟลเดอร์
find . -type d -exec chmod 755 {} \;

# .env — อ่านได้เฉพาะ owner
chmod 600 .env

# ถ้ามี uploads folder
chmod 775 uploads/
```

---

## 9. HTTPS + HSTS

หลังจาก SSL Certificate ติดตั้งแล้ว เปิด HSTS ใน `.htaccess`:

```apache
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains; preload"
```

---

## 10. Checklist ก่อน Go-Live

- [ ] `.env` มีค่าถูกต้อง (`APP_DEBUG=false`, `SESSION_SECURE=true`)
- [ ] Database เชื่อมต่อได้
- [ ] `RewriteBase` ใน `.htaccess` ถูก
- [ ] HTTPS ใช้งานได้
- [ ] Admin login เข้าได้
- [ ] เติมเครดิต + สั่งซื้อทดสอบผ่าน
- [ ] Slip2Go test connection สำเร็จ
- [ ] ลบ `generate_admin_hash.php` ออก (ถ้ายังอยู่)
- [ ] ตรวจว่า `.env` ไม่ถูก serve โดย Apache (`curl https://yourdomain.com/.env` ต้อง 403/404)
