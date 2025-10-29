# ພຣະໄຕຣປິດົກ - Tripitaka Reading Web Application

ລະບົບເວັບແອັບພລິເຄຊັນສຳລັບອ່ານພຣະໄຕຣປິດົກ ທີ່ທັນສະໄໝ ແລະ ໃຊ້ງານງ່າຍ

## 📋 ຄຸນສົມບັດຫຼັກ

- ✅ ອ່ານພຣະໄຕຣປິດົກແບບມີໂຄງສ້າງລຳດັບຊັ້ນ (Pitaka → Collection → Book → Chapter → Verse)
- ✅ ສະແດງເນື້ອຫາຫຼາຍພາສາ (ລາວ, ບາລີ, ອັງກິດ)
- ✅ ບຸກມາກ (Bookmarks) ແລະ ປະຫວັດການອ່ານ
- ✅ ຄົ້ນຫາແບບ Full-text search
- ✅ ພົດຈະນານຸກົມບາລີ-ລາວ
- ✅ ປັບແຕ່ງການອ່ານ (ຂະໜາດຟອນ, ສີ theme, ສະແດງ/ເຊື່ອງບາລີ)
- ✅ ລະບົບຜູ້ໃຊ້ ແລະ ການຄຸ້ມຄອງ
- ✅ ຄຳຄິດເຫັນ ແລະ ແບ່ງປັນ

## 🛠️ Technology Stack

### Backend
- **Framework**: Laravel 11
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum
- **API**: RESTful API

### Frontend
- **Framework**: Vue.js 3 + Composition API
- **UI**: Tailwind CSS
- **State Management**: Pinia
- **Router**: Vue Router
- **HTTP Client**: Axios
- **Build Tool**: Vite

## 📂 ໂຄງສ້າງໂປຣເຈກ

```
Tripitaka/
├── backend/               # Laravel Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Auth/
│   │   │   │   └── Api/
│   │   │   └── Middleware/
│   │   └── Models/
│   ├── routes/
│   │   └── api.php
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── composer.json
│   └── .env.example
│
├── frontend/              # Vue.js Frontend
│   ├── src/
│   │   ├── components/
│   │   │   ├── layout/
│   │   │   ├── reading/
│   │   │   ├── search/
│   │   │   └── ...
│   │   ├── views/
│   │   ├── stores/
│   │   ├── router/
│   │   └── services/
│   ├── package.json
│   ├── vite.config.js
│   └── tailwind.config.js
│
├── tripitaka_database.sql # Database Schema
└── README.md
```

## 🚀 ການຕິດຕັ້ງ (Installation)

### ຄວາມຕ້ອງການລະບົບ (Requirements)

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0
- XAMPP (ສຳລັບ local development)

### 1. ຕິດຕັ້ງ Database

```bash
# ເຂົ້າສູ່ MySQL
mysql -u root -p

# Import database
source tripitaka_database.sql

# ຫຼື ໃຊ້ phpMyAdmin ເພື່ອ import ໄຟລ໌ tripitaka_database.sql
```

### 2. ຕິດຕັ້ງ Backend (Laravel)

```bash
# ເຂົ້າໄປໃນໂຟລ໌ເດີ backend
cd backend

# ຕິດຕັ້ງ dependencies
composer install

# ສຳເນົາໄຟລ໌ .env
cp .env.example .env

# ແກ້ໄຂ .env ດ້ວຍການຕັ້ງຄ່າ database ຂອງທ່ານ:
# DB_DATABASE=tripitaka_db
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Generate application key
php artisan key:generate

# Run migrations (ຖ້າຈຳເປັນ)
php artisan migrate

# ເລີ່ມ server
php artisan serve
# Backend ຈະເຮັດວຽກທີ່ http://localhost:8000
```

### 3. ຕິດຕັ້ງ Frontend (Vue.js)

```bash
# ເປີດ terminal ໃໝ່ ແລະ ເຂົ້າໄປໃນໂຟລ໌ເດີ frontend
cd frontend

# ຕິດຕັ້ງ dependencies
npm install

# ສຳເນົາໄຟລ໌ .env
cp .env.example .env

# ແກ້ໄຂ .env ຖ້າຈຳເປັນ:
# VITE_API_BASE_URL=http://localhost:8000/api

# ເລີ່ມ development server
npm run dev
# Frontend ຈະເຮັດວຽກທີ່ http://localhost:3000
```

## 📝 ການໃຊ້ງານ (Usage)

### ເຂົ້າສູ່ລະບົບ

1. ເປີດ browser ແລະ ໄປທີ່ `http://localhost:3000`
2. ກົດປຸ່ມ "ລົງທະບຽນ" ເພື່ອສ້າງບັນຊີໃໝ່
3. ຫຼື ໃຊ້ບັນຊີທົດລອງ:
   - Username: `admin`
   - Email: `admin@tripitaka.la`
   - Password: `password123`

### ການອ່ານພຣະທຳ

1. ກົດທີ່ "ເລືອກອ່ານ" ເພື່ອເບິ່ງລາຍການໜັງສື
2. ເລືອກປິດົກ → ນິກາຍ → ໜັງສື
3. ກົດອ່ານເພື່ອເລີ່ມອ່ານ
4. ໃຊ້ toolbar ເພື່ອ:
   - ປັບຂະໜາດຕົວອັກສອນ (A-, A+)
   - ປ່ຽນສີ theme (☀️, 🌙)
   - ບັນທຶກບຸກມາກ (🔖)
   - ເບິ່ງຄວາມຄືບໜ້າ

### ຄົ້ນຫາ

1. ໃຊ້ search bar ຢູ່ດ້ານເທິງ
2. ພິມຄຳຄົ້ນຫາ (ພາສາລາວ ຫຼື ບາລີ)
3. ເລືອກ filters ເພື່ອຈຳກັດຜົນການຄົ້ນຫາ

### ພົດຈະນານຸກົມ

1. ໄປທີ່ໜ້າ "ພົດຈະນານຸກົມ"
2. ຄົ້ນຫາຄຳສັບພາສາບາລີ
3. ຫຼື click ຄຳບາລີໃນເນື້ອຫາໂດຍກົງເພື່ອເບິ່ງຄວາມໝາຍ

## 🔧 API Endpoints

### Authentication
```
POST   /api/register              # ລົງທະບຽນ
POST   /api/login                 # ເຂົ້າສູ່ລະບົບ
POST   /api/logout                # ອອກຈາກລະບົບ
GET    /api/user                  # ຂໍ້ມູນຜູ້ໃຊ້
PUT    /api/user/profile          # ອັບເດດໂປຣໄຟລ່
PUT    /api/user/settings         # ອັບເດດການຕັ້ງຄ່າ
```

### Content
```
GET    /api/pitakas               # ລາຍການປິດົກ
GET    /api/collections           # ລາຍການນິກາຍ
GET    /api/books                 # ລາຍການໜັງສື
GET    /api/books/{id}            # ລາຍລະອຽດໜັງສື
GET    /api/chapters/{id}/verses  # ບົດທີ່ພ້ອມຂໍ້ຄວາມ
```

### Reading
```
GET    /api/bookmarks             # ລາຍການບຸກມາກ
POST   /api/bookmarks             # ສ້າງບຸກມາກ
GET    /api/reading-history       # ປະຫວັດການອ່ານ
POST   /api/reading-history       # ບັນທຶກຄວາມຄືບໜ້າ
```

### Search
```
GET    /api/search?q={query}      # ຄົ້ນຫາ
GET    /api/dictionary?word={}    # ຄົ້ນຫາພົດຈະນານຸກົມ
```

## 🎨 Customization

### ປັບແຕ່ງສີ (Colors)

ແກ້ໄຂໄຟລ໌ `frontend/tailwind.config.js`:

```javascript
colors: {
  gold: {
    500: '#F59E0B', // ສີທອງຫຼັກ
  },
  // ...
}
```

### ປັບແຕ່ງຟອນ (Fonts)

ແກ້ໄຂໄຟລ໌ `frontend/src/assets/css/main.css`:

```css
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@300;400;500;600;700&display=swap');
```

## 🐛 Troubleshooting

### ບັນຫາທົ່ວໄປ

1. **Backend ບໍ່ເຮັດວຽກ**
   ```bash
   # ກວດເບິ່ງ PHP version
   php -v  # ຕ້ອງເປັນ 8.2 ຂຶ້ນໄປ

   # ລົບ cache
   php artisan cache:clear
   php artisan config:clear
   ```

2. **Frontend ບໍ່ສາມາດເຊື່ອມຕໍ່ກັບ Backend**
   ```bash
   # ກວດເບິ່ງ CORS settings ໃນ backend/.env
   # ກວດເບິ່ງ API URL ໃນ frontend/.env
   ```

3. **Database connection failed**
   ```bash
   # ກວດເບິ່ງ MySQL ເຮັດວຽກຫຼືບໍ່
   mysql -u root -p

   # ກວດເບິ່ງການຕັ້ງຄ່າໃນ backend/.env
   ```

## 📚 Documentation

ເອກະສານເພີ່ມເຕີມ:
- Laravel Documentation: https://laravel.com/docs
- Vue.js Documentation: https://vuejs.org/guide
- Tailwind CSS: https://tailwindcss.com/docs
- Pinia: https://pinia.vuejs.org

## 🤝 Contributing

ຖ້າທ່ານຕ້ອງການປະກອບສ່ວນໃຫ້ກັບໂປຣເຈກນີ້:

1. Fork repository
2. ສ້າງ feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit ການປ່ຽນແປງ (`git commit -m 'Add some AmazingFeature'`)
4. Push ໄປຫາ branch (`git push origin feature/AmazingFeature`)
5. ເປີດ Pull Request

## 📝 License

MIT License

## 👥 Authors

- Tripitaka Development Team

## 📧 Contact

- Email: info@tripitaka.la
- Website: https://tripitaka.la

---

**ໝາຍເຫດ**: ໂປຣເຈກນີ້ຖືກພັດທະນາຂຶ້ນເພື່ອເຜີຍແຜ່ພຣະທຳ ແລະ ອຳນວຍຄວາມສະດວກໃຫ້ຜູ້ສົນໃຈສຶກສາພຣະໄຕຣປິດົກ.
