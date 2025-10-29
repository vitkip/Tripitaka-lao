# 📘 ຄູ່ມືການຕິດຕັ້ງລະອຽດ - Detailed Setup Guide

## ຂັ້ນຕອນທີ 1: ກວດສອບຄວາມຕ້ອງການ

### ກວດສອບ PHP Version
```bash
php -v
# ຕ້ອງເປັນ PHP 8.2 ຫຼື ສູງກວ່າ
```

### ກວດສອບ Composer
```bash
composer --version
# ຖ້າຍັງບໍ່ມີ ດາວໂຫຼດຈາກ: https://getcomposer.org/
```

### ກວດສອບ Node.js
```bash
node -v
# ຕ້ອງເປັນ v18 ຫຼື ສູງກວ່າ
npm -v
```

### ກວດສອບ MySQL
```bash
mysql --version
# ຕ້ອງເປັນ 8.0 ຫຼື ສູງກວ່າ
```

## ຂັ້ນຕອນທີ 2: ຕິດຕັ້ງຖານຂໍ້ມູນ

### ວິທີທີ 1: ໃຊ้ MySQL Command Line

```bash
# 1. ເຂົ້າສູ່ MySQL
mysql -u root -p

# 2. ໃນ MySQL prompt ໃຫ້ run:
source /Applications/XAMPP/xamppfiles/htdocs/Tripitaka/tripitaka_database.sql

# 3. ກວດສອບວ່າສ້າງສຳເລັດ
SHOW DATABASES;
USE tripitaka_db;
SHOW TABLES;

# 4. ອອກຈາກ MySQL
EXIT;
```

### ວິທີທີ 2: ໃຊ້ phpMyAdmin (ງ່າຍກວ່າ)

1. ເປີດ XAMPP Control Panel
2. Start Apache ແລະ MySQL
3. ເປີດ browser ໄປທີ່ `http://localhost/phpmyadmin`
4. ກົດ "Import" ຢູ່ເທິງ
5. ກົດ "Choose File" ແລະ ເລືອກໄຟລ໌ `tripitaka_database.sql`
6. ກົດ "Go" ຂ້າງລຸ່ມ

## ຂັ້ນຕອນທີ 3: ຕິດຕັ້ງ Backend

```bash
# 1. ເຂົ້າໄປໃນໂຟລ໌ເດີ backend
cd /Applications/XAMPP/xamppfiles/htdocs/Tripitaka/backend

# 2. ຕິດຕັ້ງ dependencies (ອາດໃຊ້ເວລາ 2-3 ນາທີ)
composer install

# 3. ສຳເນົາໄຟລ໌ .env
cp .env.example .env

# 4. ແກ້ໄຂໄຟລ໌ .env
# ເປີດໄຟລ໌ backend/.env ດ້ວຍ text editor
# ແກ້ໄຂຂໍ້ມູນດັ່ງນີ້:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tripitaka_db
DB_USERNAME=root
DB_PASSWORD=           # ໃສ່ລະຫັດຜ່ານ MySQL ຂອງທ່ານ

# 5. Generate application key
php artisan key:generate

# 6. ສ້າງ symbolic link ສຳລັບ storage
php artisan storage:link

# 7. ເລີ່ມ server
php artisan serve

# ຄວນເຫັນຂໍ້ຄວາມ:
# Laravel development server started: http://127.0.0.1:8000
```

### ທົດສອບ Backend

ເປີດ browser ໄປທີ່: `http://localhost:8000`

ຄວນເຫັນ JSON response:
```json
{
  "message": "Tripitaka API Server",
  "version": "1.0.0",
  "status": "running"
}
```

## ຂັ້ນຕອນທີ 4: ຕິດຕັ້ງ Frontend

**ເປີດ Terminal ໃໝ່** (ປ່ອຍ Backend server ໃຫ້ເຮັດວຽກຢູ່)

```bash
# 1. ເຂົ້າໄປໃນໂຟລ໌ເດີ frontend
cd /Applications/XAMPP/xamppfiles/htdocs/Tripitaka/frontend

# 2. ຕິດຕັ້ງ dependencies (ອາດໃຊ້ເວລາ 3-5 ນາທີ)
npm install

# 3. ສຳເນົາໄຟລ໌ .env
cp .env.example .env

# 4. ກວດສອບໄຟລ໌ frontend/.env
# ຄວນເປັນ:
VITE_API_BASE_URL=http://localhost:8000/api
VITE_APP_NAME=Tripitaka Reading App

# 5. ເລີ່ມ development server
npm run dev

# ຄວນເຫັນຂໍ້ຄວາມ:
#   VITE v5.x.x  ready in xxx ms
#   ➜  Local:   http://localhost:3000/
```

### ທົດສອບ Frontend

ເປີດ browser ໄປທີ່: `http://localhost:3000`

ຄວນເຫັນໜ້າແຮກຂອງແອັບພລິເຄຊັນ

## ຂັ້ນຕອນທີ 5: ທົດສອບລະບົບ

### 1. ລົງທະບຽນຜູ້ໃຊ້ໃໝ່

1. ກົດປຸ່ມ "ລົງທະບຽນ"
2. ຕື່ມຂໍ້ມູນ:
   - Username: test_user
   - Email: test@example.com
   - Password: password123
   - Full Name: ຜູ້ໃຊ້ທົດລອງ
3. ກົດ "ລົງທະບຽນ"

### 2. ເຂົ້າສູ່ລະບົບ

ໃຊ້ບັນຊີທີ່ສ້າງໃໝ່ ຫຼື ບັນຊີຕົວຢ່າງ:
- Email: admin@tripitaka.la
- Password: password123

### 3. ທົດສອບຄຸນສົມບັດ

- ✅ ເລືອກອ່ານໜັງສື
- ✅ ຄົ້ນຫາ
- ✅ ບັນທຶກບຸກມາກ
- ✅ ປັບແຕ່ງການຕັ້ງຄ່າ

## ບັນຫາທີ່ພົບເລື້ອຍ ແລະ ວິທີແກ້ໄຂ

### ບັນຫາ 1: Backend ບໍ່ເຮັດວຽກ

**ອາການ**: ເຫັນ error "Connection refused" ຫຼື "500 Server Error"

**ວິທີແກ້:**
```bash
# ກວດສອບ PHP extensions
php -m | grep -E "pdo|mysql|mbstring|xml|curl"

# ຖ້າຂາດ extension ໃດໜຶ່ງ, ແກ້ໄຂໃນ php.ini:
# ລຶບເຄື່ອງໝາຍ ; ໜ້າ extension ທີ່ຕ້ອງການ

# Restart Apache ໃນ XAMPP
```

### ບັນຫາ 2: Database Connection Failed

**ອາການ**: "SQLSTATE[HY000] [1045] Access denied"

**ວິທີແກ້:**
```bash
# ກວດສອບການຕັ້ງຄ່າໃນ backend/.env
# ໃຫ້ແນ່ໃຈວ່າ:
DB_USERNAME=root
DB_PASSWORD=   # ລະຫັດຜ່ານທີ່ຖືກຕ້ອງ

# ທົດສອບເຂົ້າ MySQL:
mysql -u root -p

# ກວດສອບວ່າ database ມີຢູ່:
SHOW DATABASES LIKE 'tripitaka%';
```

### ບັນຫາ 3: CORS Error ໃນ Frontend

**ອາການ**: "blocked by CORS policy"

**ວິທີແກ້:**

ແກ້ໄຂໃນ `backend/.env`:
```env
CORS_ALLOWED_ORIGINS=http://localhost:3000,http://127.0.0.1:3000
SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1:3000
```

ແລ້ວ restart backend server

### ບັນຫາ 4: npm install ຊ້າຫຼາຍ

**ວິທີແກ້:**
```bash
# ລອງໃຊ້ yarn ແທນ npm
npm install -g yarn
yarn install

# ຫຼື ລຶບ node_modules ແລະລອງໃໝ່
rm -rf node_modules package-lock.json
npm install
```

### ບັນຫາ 5: Port 3000 ຖືກໃຊ້ງານແລ້ວ

**ວິທີແກ້:**

ໃຊ້ port ອື່ນ:
```bash
npm run dev -- --port 3001
```

ຫຼື ຢຸດ process ທີ່ໃຊ້ port 3000:
```bash
# Mac/Linux
lsof -ti:3000 | xargs kill -9

# Windows
netstat -ano | findstr :3000
taskkill /PID <PID_NUMBER> /F
```

## ການພັດທະນາຕໍ່

### ເພີ່ມຂໍ້ມູນຕົວຢ່າງ

ເພື່ອເພີ່ມໜັງສືແລະເນື້ອຫາຕົວຢ່າງ, ທ່ານສາມາດ:

1. ໃຊ້ phpMyAdmin ເພື່ອ insert ຂໍ້ມູນເຂົ້າຕາຕະລາງ
2. ສ້າງ Seeder ໃນ Laravel:

```bash
php artisan make:seeder BookSeeder
# ແກ້ໄຂໄຟລ໌ database/seeders/BookSeeder.php
php artisan db:seed --class=BookSeeder
```

### Build Production

ເມື່ອພ້ອມສຳລັບ production:

```bash
# Frontend
cd frontend
npm run build
# ໄຟລ໌ build ຈະຢູ່ໃນ frontend/dist

# Backend
# ແກ້ໄຂ .env ໃຫ້ເປັນ production mode
APP_ENV=production
APP_DEBUG=false
```

## ການສະໜັບສະໜູນ

ຖ້າພົບບັນຫາ:
1. ກວດເບິ່ງໃນ logs:
   - Backend: `backend/storage/logs/laravel.log`
   - Frontend: Browser Console (F12)

2. ຕິດຕໍ່ທີມພັດທະນາ:
   - Email: dev@tripitaka.la
   - GitHub Issues: [repository URL]

---

**ຂໍໃຫ້ສຳເລັດ!** 🎉
