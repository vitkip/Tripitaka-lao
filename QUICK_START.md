# ⚡ Quick Start Guide - ເລີ່ມຕົ້ນໄວ

## 🎯 ສະຫຼຸບດ່ວນ (TL;DR)

```bash
# 1. Import Database
mysql -u root -p < tripitaka_database.sql

# 2. Backend Setup
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan serve  # http://localhost:8000

# 3. Frontend Setup (Terminal ໃໝ່)
cd frontend
npm install
npm run dev  # http://localhost:3000
```

## ✅ ກວດສອບລະບົບ

ກ່ອນເລີ່ມ, ໃຫ້ແນ່ໃຈວ່າທ່ານມີ:

- ✅ XAMPP ຕິດຕັ້ງແລ້ວ ແລະ MySQL ເຮັດວຽກ
- ✅ PHP 8.2+ (`php -v`)
- ✅ Composer (`composer --version`)
- ✅ Node.js 18+ (`node -v`)
- ✅ npm (`npm -v`)

## 📦 ຕິດຕັ້ງພາຍໃນ 5 ນາທີ

### ຂັ້ນທີ 1: ຕິດຕັ້ງ Database (2 ນາທີ)

**ວິທີງ່າຍ - ໃຊ້ phpMyAdmin:**

1. ເປີດ XAMPP → Start Apache & MySQL
2. ໄປທີ່ http://localhost/phpmyadmin
3. ກົດ "Import" → ເລືອກໄຟລ໌ `tripitaka_database.sql`
4. ກົດ "Go"
5. ✅ ສຳເລັດ!

**ວິທີ Command Line:**

```bash
mysql -u root -p < tripitaka_database.sql
# ຖ້າມີລະຫັດຜ່ານ, ໃສ່ລະຫັດຜ່ານຂອງທ່ານ
```

### ຂັ້ນທີ 2: ຕິດຕັ້ງ Backend (2 ນາທີ)

```bash
cd backend

# ຕິດຕັ້ງ dependencies
composer install

# ຕັ້ງຄ່າສະພາບແວດລ້ອມ
cp .env.example .env

# ແກ້ໄຂ .env ດ້ວຍ text editor (ສຳຄັນ!)
# ປ່ຽນຄ່າເຫຼົ່ານີ້:
#   DB_DATABASE=tripitaka_db
#   DB_USERNAME=root
#   DB_PASSWORD=your_mysql_password

# Generate key
php artisan key:generate

# ເລີ່ມ server
php artisan serve
```

ທ່ານຄວນເຫັນ: `Laravel development server started: http://127.0.0.1:8000`

### ຂັ້ນທີ 3: ຕິດຕັ້ງ Frontend (1 ນາທີ)

**ເປີດ Terminal ໃໝ່** (ປ່ອຍ Backend ໄວ້):

```bash
cd frontend

# ຕິດຕັ້ງ dependencies
npm install

# ເລີ່ມ dev server
npm run dev
```

ທ່ານຄວນເຫັນ: `Local: http://localhost:3000/`

## 🎊 ທົດສອບ

1. ເປີດ browser ໄປທີ່: **http://localhost:3000**
2. ທ່ານຄວນເຫັນໜ້າແຮກຂອງແອັບ
3. ກົດ "ລົງທະບຽນ" ເພື່ອສ້າງບັນຊີ
4. ຫຼື ໃຊ້ບັນຊີທົດລອງ:
   - Email: `admin@tripitaka.la`
   - Password: `password123`

## 🐛 ແກ້ບັນຫາດ່ວນ

### ບັນຫາ: "Connection refused" ໃນ Frontend

**ແກ້ໄຂ:**
```bash
# ກວດເບິ່ງວ່າ Backend ເຮັດວຽກບໍ່
# ໄປທີ່: http://localhost:8000
# ຄວນເຫັນ JSON response

# ຖ້າບໍ່ເຮັດວຽກ, restart:
cd backend
php artisan serve
```

### ບັນຫາ: "Access denied" Database

**ແກ້ໄຂ:**
```bash
# ກວດສອບ backend/.env
# ໃຫ້ແນ່ໃຈວ່າ:
DB_DATABASE=tripitaka_db
DB_USERNAME=root
DB_PASSWORD=          # ລະຫັດຜ່ານ MySQL ຂອງທ່ານ

# ທົດສອບເຂົ້າ MySQL:
mysql -u root -p
SHOW DATABASES;
# ຄວນເຫັນ tripitaka_db
```

### ບັນຫາ: Port ຖືກໃຊ້ງານແລ້ວ

**Backend (Port 8000):**
```bash
# ໃຊ້ port ອື່ນ:
php artisan serve --port=8001

# ຈື່ອັບເດດໃນ frontend/.env:
VITE_API_BASE_URL=http://localhost:8001/api
```

**Frontend (Port 3000):**
```bash
# ໃຊ້ port ອື່ນ:
npm run dev -- --port 3001
```

### ບັນຫາ: composer install ຊ້າ

```bash
# ລອງ clear cache:
composer clear-cache
composer install --prefer-dist
```

### ບັນຫາ: npm install ຊ້າ

```bash
# ລອງໃຊ້ cache ໃໝ່:
rm -rf node_modules package-lock.json
npm install --legacy-peer-deps
```

## 📱 ທົດສອບຄຸນສົມບັດ

ຫຼັງຈາກຕິດຕັ້ງສຳເລັດ, ລອງທົດສອບ:

1. ✅ **ລົງທະບຽນ/ເຂົ້າສູ່ລະບົບ**
   - ກົດ "ລົງທະບຽນ" ຫຼື "ເຂົ້າສູ່ລະບົບ"

2. ✅ **ເລືອກອ່ານ**
   - ກົດ "ເລືອກອ່ານ"
   - ເລືອກປິດົກ ຫຼື ນິກາຍ

3. ✅ **Dashboard**
   - ກົດ "Dashboard"
   - ເບິ່ງສະຖິຕິການອ່ານ

4. ✅ **ຄົ້ນຫາ**
   - ກົດ "ຄົ້ນຫາ"
   - ພິມຄຳຄົ້ນຫາ

5. ✅ **ພົດຈະນານຸກົມ**
   - ກົດ "ພົດຈະນານຸກົມ"
   - ຄົ້ນຫາຄຳສັບບາລີ

6. ✅ **ການຕັ້ງຄ່າ**
   - ກົດ "ໂປຣໄຟລ໌"
   - ປັບແຕ່ງ font size, theme

## 🎓 ເອກະສານເພີ່ມເຕີມ

- 📖 **README.md** - ຄູ່ມືການໃຊ້ງານລະອຽດ
- 🔧 **SETUP_GUIDE.md** - ຄູ່ມືຕິດຕັ້ງແບບລະອຽດ
- 📊 **PROJECT_SUMMARY.md** - ສະຫຼຸບໂປຣເຈກ
- 💻 **DEVELOPMENT_PROMPT.md** - Specification ຄົບຖ້ວນ

## 🎯 ຂັ້ນຕອນຕໍ່ໄປ

ຫຼັງຈາກຕິດຕັ້ງສຳເລັດ:

1. ເພີ່ມຂໍ້ມູນຕົວຢ່າງໃນ database
2. ທົດສອບການອ່ານໜັງສື
3. ສ້າງບຸກມາກ
4. ທົດສອບການຄົ້ນຫາ

## ⚠️ ໝາຍເຫດສຳຄັນ

- ⚠️ ໃນ development mode, **ບໍ່ຕ້ອງປິດ terminal** ທີ່ກຳລັງ run backend ແລະ frontend
- ⚠️ ຖ້າປ່ຽນແປງ `.env`, ຕ້ອງ **restart server**
- ⚠️ ຖ້າມີບັນຫາ, ລອງ **clear cache** ກ່ອນ

## 💪 ພ້ອມແລ້ວ!

ຂໍໃຫ້ມີຄວາມສຸກກັບການພັດທະນາ! 🚀

---

**ຕ້ອງການຄວາມຊ່ວຍເຫຼືອ?**
- ເບິ່ງໃນ SETUP_GUIDE.md ສຳລັບການແກ້ບັນຫາລະອຽດ
- ກວດເບິ່ງ logs:
  - Backend: `backend/storage/logs/laravel.log`
  - Frontend: Browser Console (F12)
