# SMM Boost — Social Media Marketing E-commerce

แพลตฟอร์ม e-commerce แบบ credit-wallet สำหรับขายบริการ Social Media Marketing (เพิ่ม followers, likes, views, comments บน Facebook / Instagram / TikTok / YouTube) พัฒนาด้วย PHP (Vanilla) + MySQL + Tailwind CSS อินเทอร์เฟซภาษาไทย รองรับการชำระเงินผ่าน PromptPay

> **หมายเหตุชื่อโฟลเดอร์**: โฟลเดอร์โปรเจกต์ยังชื่อ `solar-service/` (จากโปรเจกต์ตั้งต้น) เปลี่ยนได้ตามต้องการโดยไม่กระทบโค้ด — แค่อัปเดต `SITE_URL` ใน `config/db.php`

## ฟีเจอร์หลัก

### ฝั่งลูกค้า (Public)
- **Landing page ใหม่** ธีมม่วง-ชมพู (gradient violet → fuchsia → pink)
- **สินค้าขายดี** กริดการ์ดพร้อมรูป ราคา จำนวนที่ขาย และ stock คงเหลือ (progress bar) — ดึงสดจาก DB
- **Filter pills** ตาม platform (Facebook / Instagram / TikTok / YouTube / Twitter) แบบ realtime
- **Live activity feed** แสดงออเดอร์ล่าสุดบน hero
- **3-step how-it-works** (สมัคร → เติมเครดิต → สั่งซื้อ)
- **Reviews carousel** + **FAQ accordion** + **Sticky quick-CTA bar**
- **Floating contact buttons** (โทร / LINE) + back-to-top
- **SEO ครบชุด**: meta tags, Open Graph, Twitter card, canonical, JSON-LD (WebSite + Product/Review + FAQPage), sitemap.xml/robots.txt dynamic

### ระบบสมาชิก + กระเป๋าเครดิต
- **สมัคร / เข้าสู่ระบบลูกค้า** (แยกจากระบบ Admin คนละ session key)
- **Wallet system** — เติมเครดิตล่วงหน้า ใช้ซื้อสินค้า ตัดเครดิตทันทีตอนสั่ง
- **PromptPay topup** — แสดง QR + เลข PromptPay → ลูกค้าโอน → อัปโหลดสลิป → admin อนุมัติ → เครดิตเข้าทันที
- **Wallet transactions** — audit trail ทุกการเปลี่ยนแปลงเครดิต (topup / purchase / refund / adjust)
- **Account dashboard** — สรุปเครดิตคงเหลือ ประวัติออเดอร์ ประวัติเครดิต topup ล่าสุด

### ฝั่ง Admin
**ระบบ Admin Panel v2** ทันสมัย พร้อม dark mode + responsive
- **Global Search Palette** (Ctrl+K) ค้นหาข้ามระบบ
- **Notifications bell** — แจ้งเตือน lead ใหม่ / รายการรอตรวจ
- **Dark mode toggle** — บันทึกใน localStorage no-flash
- **Sidebar collapsible** จำสถานะ + mobile drawer

**ระบบจัดการ E-commerce**
- **Products** — CRUD สินค้า SMM, restock, toggle active/featured
- **Orders** — รายการออเดอร์ + เปลี่ยนสถานะ (pending / processing / completed / partial / cancelled / refunded), refund อัตโนมัติคืนเครดิต + คืน stock
- **Topup Requests** — Card grid พร้อมรูปสลิป → ปุ่มอนุมัติ/ปฏิเสธ
- **Customers + Loyalty** — ลูกค้าสะสมแต้ม, 4 tier (Bronze / Silver / Gold / Platinum)

**ระบบเสริม (เก็บไว้จากโครงสร้างเดิม)**
- **Leads + Kanban** — drag-drop เปลี่ยนสถานะ + bulk actions + CSV export
- **Reviews & FAQs** — CRUD พร้อม drag-reorder
- **Sales Agents + Commissions** — จัดการพนักงานขาย + ระบบคอม
- **Coupons** — รหัสส่วนลด % / บาทตายตัว + จำกัดใช้/ผู้ใช้/วันหมดอายุ
- **AI Assistant (Claude)** — chat กับ AI วิเคราะห์ข้อมูลธุรกิจ
- **SEO Settings** — meta/OG/JSON-LD/GA4/GTM แต่ละหน้า
- **Backlink Manager** — ติดตาม referrer + curated backlinks
- **Analytics dashboard** — Chart.js (line/doughnut/bar)
- **Activity Log** — audit trail ทุก action ของ admin
- **User Management** — ผู้ดูแลหลายคน + role-based (admin/staff)
- **Settings** — SMTP, items/page, **DB backup** (download .sql dump)

## เทคโนโลยีที่ใช้

- **Backend:** PHP 8.0+ (Vanilla, ไม่ใช้เฟรมเวิร์ก) เชื่อม DB ผ่าน PDO + Prepared Statements
- **Database:** MySQL / MariaDB (utf8mb4)
- **Frontend:** Tailwind CSS (CDN), Lucide Icons, Chart.js, Google Fonts (Prompt)
- **Auth:** Session-based แยก 2 ระบบ (admin/customer), bcrypt password, CSRF protection
- **AI:** Anthropic Claude API (optional)
- **Payment:** PromptPay QR + manual slip approval

## โครงสร้างโปรเจกต์

```
solar-service/
├── config/
│   └── db.php                  # PDO connection + constants
├── includes/
│   ├── auth.php                # Admin session + CSRF + e()
│   ├── customer_auth.php       # Customer session + wallet helpers
│   ├── seo.php                 # SEO/meta/JSON-LD helpers
│   ├── activity.php            # Activity log + notifications
│   ├── business.php            # Commission/coupon/loyalty utils
│   ├── ai_client.php           # Anthropic API client
│   ├── backlink_tracker.php    # Auto-log HTTP_REFERER
│   ├── header.php              # Public <head>
│   ├── footer.php              # Public footer + floating buttons
│   ├── admin_sidebar.php       # Admin shell (sidebar + topbar + palette)
│   └── admin_footer.php        # Admin shell close
├── assets/
│   ├── css/effects.css         # Reveal/lightbox/sticky/carousel/dark mode
│   └── js/effects.js           # Scroll/counter/calc/coupon-check/etc.
│
├── ── ฝั่งลูกค้า (public) ──
├── index.php                   # SMM landing page
├── product.php                 # Product detail + order form
├── customer/
│   ├── register.php            # Customer signup
│   ├── login.php               # Customer login
│   ├── logout.php              # Customer logout
│   ├── account.php             # Customer dashboard (orders + wallet)
│   └── topup.php               # PromptPay topup form
├── actions/
│   ├── order.php               # Order endpoint (atomic deduct credit + stock)
│   └── lead.php                # Quote/contact form (legacy)
├── api/
│   └── coupon_check.php        # Coupon validation API
├── seo/
│   ├── sitemap.php             # Dynamic sitemap endpoint
│   └── robots.php              # Dynamic robots endpoint
├── .htaccess                   # Clean URLs + cache + security
│
├── ── ฝั่ง Admin ──
├── login.php / logout.php      # Admin auth
├── admin/
│   ├── dashboard.php           # Overview + AI quick-ask widget
│   ├── products.php            # ⭐ SMM products CRUD + stock
│   ├── orders.php              # ⭐ Orders + refund flow
│   ├── topups.php              # ⭐ PromptPay slip approval
│   ├── customers.php           # Loyalty members + points
│   ├── leads.php               # Leads + Kanban + bulk
│   ├── reviews.php / faqs.php  # Frontend content
│   ├── agents.php / commissions.php   # Sales/commissions
│   ├── coupons.php             # Discount codes
│   ├── analytics.php           # Charts dashboard
│   ├── activity.php            # Audit trail
│   ├── ai_chat.php             # Claude chat
│   ├── seo.php                 # SEO config
│   ├── backlinks.php           # Backlinks manager
│   ├── users.php               # Admin user mgmt (admin only)
│   ├── settings.php            # System config + DB backup
│   └── search_api.php          # Cmd+K palette JSON endpoint
│
├── assets/uploads/slips/              # PromptPay slips (auto-created)
└── sql/
    ├── database.sql            # Base schema (users, leads, portfolio)
    ├── seo_migration.sql
    ├── admin_v2_migration.sql  # activity_log, notifications, app_settings
    ├── business_migration.sql  # agents, commissions, coupons, customers, loyalty
    ├── frontend_migration.sql  # reviews, faqs
    ├── backlinks_migration.sql
    ├── ai_migration.sql
    └── smm_migration.sql       # ⭐ products, customer_users, orders, wallet, topup
```

## การติดตั้ง

### 1. วาง code ใน Web Root
```bash
# XAMPP (Windows)   : C:\xampp\htdocs\solar-service
# LAMP / Linux      : /var/www/html/solar-service
```

### 2. สร้าง Database + รัน Migrations (ตามลำดับ)
```bash
mysql -u root -p < sql/database.sql
mysql -u root solar_service < sql/seo_migration.sql
mysql -u root solar_service < sql/admin_v2_migration.sql
mysql -u root solar_service < sql/business_migration.sql
mysql -u root solar_service < sql/frontend_migration.sql
mysql -u root solar_service < sql/backlinks_migration.sql
mysql -u root solar_service < sql/ai_migration.sql
mysql -u root solar_service < sql/smm_migration.sql
```

### 3. ตั้งรหัสผ่าน Admin
```bash
php sql/generate_admin_hash.php
# คัดลอก UPDATE statement ที่ output → รันใน MySQL
# ค่าเริ่มต้น: admin / admin123
```

### 4. ตั้งค่า Connection
แก้ `config/db.php` ถ้าจำเป็น:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'solar_service');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://localhost/solar-service');
```

### 5. ตั้งค่า PromptPay (ผ่านหน้า Admin หรือ DB)
```sql
UPDATE app_settings SET `value`='0812345678'         WHERE `key`='promptpay_id';
UPDATE app_settings SET `value`='Your Company Co.'   WHERE `key`='promptpay_name';
```

### 6. (Optional) ตั้ง AI API Key
- เข้า `/admin/ai_chat.php` → ใส่ Anthropic API key (รับได้จาก console.anthropic.com)

### 7. ตั้ง Permission สำหรับ uploads
```bash
mkdir -p assets/uploads/slips
chmod 755 assets/uploads/slips        # Linux/Mac
# Windows: ไม่ต้องตั้ง — XAMPP ใช้ได้เลย
```

### 8. เปิดเว็บไซต์
- **หน้าลูกค้า:** `http://localhost/solar-service/`
- **สมัครสมาชิก:** `http://localhost/solar-service/customer/register.php`
- **Admin Panel:** `http://localhost/solar-service/login.php` (`admin` / `admin123`)

## Flow การใช้งาน

### ฝั่งลูกค้า
```
1. สมัคร (customer/register.php) → auto-login
2. เติมเครดิต (customer/topup.php) → โอน PromptPay → อัปโหลดสลิป → รอ admin อนุมัติ
3. เลือกสินค้า (index.php → product.php)
4. ใส่ลิงก์เป้าหมาย + จำนวน → กดสั่ง → เครดิตถูกตัดทันที, stock ลด
5. ติดตามใน customer/account.php
```

### ฝั่ง Admin
```
1. เข้า /admin → ดู dashboard + Cmd+K ค้นหาด่วน
2. /admin/topups.php → อนุมัติคำขอเติม → เครดิตเข้าลูกค้าทันที
3. /admin/orders.php → ดู orders → เปลี่ยนสถานะ (cancel/refund auto-คืน credit + stock)
4. /admin/products.php → restock / ปรับราคา / เพิ่มสินค้าใหม่
```

## ความปลอดภัย

- **PDO Prepared Statements** ทุก query ไม่มีการต่อ string
- **CSRF tokens** ทุกฟอร์มที่เปลี่ยนข้อมูล
- **htmlspecialchars** (`e()`) ทุกการแสดงผลที่มาจาก user
- **bcrypt password hashing** (`password_hash` / `password_verify`)
- **Session regeneration** ตอน login
- **Atomic transactions** สำหรับ wallet/order (lock row → check → update)
- **Role-based access** — admin pages ระดับ "admin" เท่านั้น (users.php, settings.php)
- **Activity log** — บันทึกทุก action ของ admin
- **Customer/admin sessions แยกกัน** — ใช้ session keys คนละชุด

## เช็กลิสต์ก่อนใช้งานจริง (Production)

- [ ] เปลี่ยนรหัสผ่าน admin เริ่มต้น
- [ ] ตั้ง PromptPay ID จริง + ชื่อบัญชี
- [ ] ตั้งค่า SEO + ข้อมูลธุรกิจใน `/admin/seo.php`
- [ ] ตั้งค่า GA4 / Google Search Console verify
- [ ] เปลี่ยน Tailwind CDN เป็นไฟล์ build (production)
- [ ] เปิด HTTPS + ตั้ง `session.cookie_secure = 1`
- [ ] เพิ่ม rate limiting (`actions/order.php`, `customer/register.php`, `customer/login.php`)
- [ ] จำกัดสิทธิ์ MySQL user ให้เข้าถึงเฉพาะ DB นี้
- [ ] ตั้ง CRON สำหรับสำรอง DB อัตโนมัติ (ใช้ `/admin/settings.php` → backup เป็น manual)
- [ ] ทดสอบ flow PromptPay จริงก่อน launch

## โทนสี (Brand Palette)

- **Primary gradient:** `#7c3aed` (violet-600) → `#c026d3` (fuchsia-600) → `#ec4899` (pink-500)
- **Background:** White / `#f8fafc` (slate-50) / `#0f172a` (slate-950 dark)
- **Platform colors:**
  - Facebook: `#3b82f6` (blue-500)
  - Instagram: `#ec4899` (pink-500) → `#9333ea` (purple-600)
  - TikTok: `#0f172a` → `#e11d48` (rose-600)
  - YouTube: `#ef4444` (red-500)

## License

โปรเจกต์ส่วนตัว — ปรับใช้ได้ตามต้องการ
