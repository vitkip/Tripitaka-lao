# PROMPT: ລະບົບເວັບແອັບອ່ານພຣະໄຕຣປິດົກ
# Tripitaka Reading Web Application System

## 📋 ພາບລວມໂຄງການ (Project Overview)

ສ້າງເວັບແອັບພລິເຄຊັນສຳລັບອ່ານພຣະໄຕຣປິດົກ (Tripitaka Buddhist Scripture) ພ້ອມຟີເຈີທີ່ທັນສະໄໝ ແລະ ໃຊ້ງານງ່າຍ. ລະບົບຕ້ອງສະໜັບສະໜູນພາສາລາວ, ບາລີ ແລະ ອັງກິດ.

---

## 🎯 ຄຸນສົມບັດຫຼັກທີ່ຕ້ອງການ (Core Features Required)

### 1. ລະບົບຈັດການເນື້ອຫາ (Content Management)
- ສະແດງໂຄງສ້າງພຣະໄຕຣປິດົກແບບລຳດັບຊັ້ນ:
  * ປິດົກ (Pitaka) → ນິກາຍ (Nikaya) → ວັກຄະ (Vagga) → ສູດ (Sutta) → ບົດທີ່ (Chapter) → ຂໍ້ຄວາມ (Verse)
- ສະແດງເນື້ອຫາພ້ອມກັນຫຼາຍພາສາ (ລາວ, ບາລີ, ອັງກິດ)
- Navigation ທີ່ສະດວກລະຫວ່າງບົດ, ບົດທີ່ ແລະ ຂໍ້ຄວາມ
- Table of Contents (ສາລະບານ) ແບບ expandable

### 2. ລະບົບຜູ້ໃຊ້ງານ (User System)
- ລົງທະບຽນ / ເຂົ້າສູ່ລະບົບ (Register/Login)
- ໂປຣໄຟລ່ຜູ້ໃຊ້ (User Profile)
- ສິດການໃຊ້ງານ (Roles): Admin, Editor, User
- ການຕັ້ງຄ່າສ່ວນບຸກຄົນ:
  * ຂະໜາດຕົວອັກສອນ (Font size: 14-24px)
  * ປະເພດຟອນ (Noto Sans Lao, Phetsarath, Saysettha)
  * Theme (Light, Dark, Sepia)
  * ເປີດ/ປິດການສະແດງພາສາບາລີ

### 3. ລະບົບການອ່ານ (Reading Features)
- **Bookmark (ບຸກມາກ)**
  * ບັນທຶກຕຳແໜ່ງການອ່ານ
  * ເພີ່ມໝາຍເຫດສ່ວນຕົວ
  * ຈັດການບຸກມາກທັງໝົດ

- **Reading History (ປະຫວັດການອ່ານ)**
  * ບັນທຶກຄວາມຄືບໜ້າອັດຕະໂນມັດ
  * ສະແດງ % ທີ່ອ່ານແລ້ວ
  * ຕຳແໜ່ງທີ່ອ່ານຄ້າງໄວ້
  * ເວລາທີ່ໃຊ້ອ່ານ

- **Reading Mode (ໂໝດການອ່ານ)**
  * Continuous scroll (ເລື່ອນຕໍ່ເນື່ອງ)
  * Page by page (ທີລະໜ້າ)
  * Auto-scroll (ເລື່ອນອັດຕະໂນມັດ)

### 4. ລະບົບຄົ້ນຫາ (Search System)
- Full-text search ໃນເນື້ອຫາພາສາລາວ ແລະ ບາລີ
- ຄົ້ນຫາຕາມ:
  * ຊື່ສູດ (Sutta title)
  * ເນື້ອຫາ (Content)
  * ບົດທີ່ (Chapter)
- Highlight ຄຳທີ່ຄົ້ນຫາໃນຜົນລັບ
- ກັ່ນຕອງຜົນການຄົ້ນຫາຕາມນິກາຍ, ປິດົກ
- ບັນທຶກປະຫວັດການຄົ້ນຫາ

### 5. ພົດຈະນານຸກົມບາລີ (Pali Dictionary)
- ຄົ້ນຫາຄຳສັບພາສາບາລີ
- ສະແດງຄວາມໝາຍພາສາລາວ ແລະ ອັງກິດ
- ການອອກສຽງ
- ຕົວຢ່າງການໃຊ້ໃນສູດ
- Click ຄຳບາລີໃນເນື້ອຫາເພື່ອເບິ່ງຄວາມໝາຍທັນທີ (Tooltip/Modal)

### 6. ລະບົບໂຕ້ຕອບ (Social Features)
- **Comments (ຄຳຄິດເຫັນ)**
  * ແບ່ງປັນຄວາມຄິດເຫັນໃນແຕ່ລະສູດ/ບົດທີ່
  * ຕອບກັບຄຳຄິດເຫັນ (Nested comments)
  * Like/Unlike
  * ການອະນຸມັດໂດຍ Admin

- **Sharing (ແບ່ງປັນ)**
  * ແບ່ງປັນຂໍ້ຄວາມສະເພາະ
  * Copy link ໄປຍັງຕຳແໜ່ງສະເພາະ
  * Share ໄປ Social Media

### 7. Dashboard (ໜ້າຄວບຄຸມ)
- **User Dashboard**
  * ສະຖິຕິການອ່ານສ່ວນຕົວ
  * ໜັງສືທີ່ກຳລັງອ່ານ
  * ບຸກມາກທີ່ບັນທຶກໄວ້
  * ເປົ້າໝາຍການອ່ານ (Reading goals)

- **Admin Dashboard**
  * ສະຖິຕິຜູ້ໃຊ້ງານ
  * ເນື້ອຫາຍອດນິຍົມ
  * ຈັດການຄຳຄິດເຫັນ
  * ຈັດການຜູ້ໃຊ້

---

## 🛠️ Technology Stack (ເຕັກໂນໂລຊີທີ່ໃຊ້)

### Backend
```
- Framework: Laravel 11 (PHP) 
- Database: MySQL 8.0+ (ໃຊ້ไຟລ່ tripitaka_database.sql ທີ່ໃຫ້ໄວ້)
- Authentication: JWT ຫຼື Laravel Sanctum
- API: RESTful API
- Cache: Redis (optional)
```

### Frontend
```
- Framework: Vue.js 3 + Composition API ຫຼື React 18
- UI Library: 
  * Tailwind CSS (ຫຼັກ)
  * Headless UI ຫຼື Shadcn/ui
  * Lucide Icons
- State Management: Pinia (Vue) ຫຼື Zustand (React)
- Form Validation: Vee-Validate ຫຼື React Hook Form
- HTTP Client: Axios
- Build Tool: Vite
```

### ຟອນພາສາລາວ (Lao Fonts)
```css
@import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@300;400;500;600;700&display=swap');

/* ຟອນທີ່ໃຊ້ໄດ້:
   - Noto Sans Lao (Google Fonts) - ແນະນຳ
   - Phetsarath OT
   - Saysettha OT
*/
```

---

## 📐 ໂຄງສ້າງໂປຣເຈັກ (Project Structure)

### Backend Structure (Laravel)
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   ├── RegisterController.php
│   │   ├── BookController.php
│   │   ├── ChapterController.php
│   │   ├── VerseController.php
│   │   ├── BookmarkController.php
│   │   ├── ReadingHistoryController.php
│   │   ├── SearchController.php
│   │   ├── DictionaryController.php
│   │   └── CommentController.php
│   ├── Middleware/
│   │   ├── CheckRole.php
│   │   └── TrackReading.php
│   └── Resources/
│       ├── BookResource.php
│       ├── ChapterResource.php
│       └── VerseResource.php
├── Models/
│   ├── User.php
│   ├── PitakaCategory.php
│   ├── Collection.php
│   ├── SubCollection.php
│   ├── Book.php
│   ├── Chapter.php
│   ├── Verse.php
│   ├── Bookmark.php
│   ├── ReadingHistory.php
│   ├── PaliDictionary.php
│   ├── Comment.php
│   └── UserSetting.php
└── Services/
    ├── SearchService.php
    ├── ReadingProgressService.php
    └── StatisticsService.php

routes/
├── api.php  // API routes
└── web.php  // Web routes

database/
├── migrations/
└── seeders/
    └── TripitakaSeeder.php  // Seed ຂໍ້ມູນຕົວຢ່າງ
```

### Frontend Structure (Vue.js)
```
src/
├── components/
│   ├── layout/
│   │   ├── AppHeader.vue
│   │   ├── AppSidebar.vue
│   │   ├── AppFooter.vue
│   │   └── Navigation.vue
│   ├── reading/
│   │   ├── BookList.vue
│   │   ├── ChapterList.vue
│   │   ├── VerseContent.vue
│   │   ├── ReadingProgress.vue
│   │   ├── TableOfContents.vue
│   │   └── ReadingToolbar.vue
│   ├── search/
│   │   ├── SearchBar.vue
│   │   ├── SearchResults.vue
│   │   └── SearchFilters.vue
│   ├── dictionary/
│   │   ├── PaliWordTooltip.vue
│   │   └── DictionaryModal.vue
│   ├── user/
│   │   ├── LoginForm.vue
│   │   ├── RegisterForm.vue
│   │   ├── UserProfile.vue
│   │   ├── UserSettings.vue
│   │   └── Dashboard.vue
│   ├── bookmarks/
│   │   ├── BookmarkButton.vue
│   │   ├── BookmarkList.vue
│   │   └── BookmarkCard.vue
│   ├── comments/
│   │   ├── CommentForm.vue
│   │   ├── CommentList.vue
│   │   └── CommentItem.vue
│   └── common/
│       ├── Loading.vue
│       ├── ErrorMessage.vue
│       ├── Pagination.vue
│       └── Modal.vue
├── views/
│   ├── Home.vue
│   ├── Browse.vue
│   ├── BookDetail.vue
│   ├── Reading.vue
│   ├── Search.vue
│   ├── Dictionary.vue
│   ├── Profile.vue
│   ├── Dashboard.vue
│   └── Admin/
│       ├── Dashboard.vue
│       ├── ManageBooks.vue
│       ├── ManageUsers.vue
│       └── ManageComments.vue
├── stores/
│   ├── auth.js
│   ├── books.js
│   ├── reading.js
│   ├── bookmarks.js
│   ├── settings.js
│   └── search.js
├── composables/
│   ├── useAuth.js
│   ├── useReading.js
│   ├── useBookmark.js
│   ├── useSearch.js
│   └── useLocalStorage.js
├── services/
│   ├── api.js
│   ├── authService.js
│   ├── bookService.js
│   ├── searchService.js
│   └── dictionaryService.js
├── utils/
│   ├── formatters.js
│   ├── validators.js
│   └── helpers.js
├── router/
│   └── index.js
├── App.vue
└── main.js
```

---

## 🎨 UI/UX Requirements (ຄວາມຕ້ອງການດ້ານການອອກແບບ)

### ຫນ້າຈໍຫຼັກ (Main Pages)

#### 1. ໜ້າແຮກ (Home Page)
```
- Hero section ພ້ອມຄຳອະທິບາຍໂຄງການ
- ປິດົກທັງ 3 ແບບ Card view
- ໜັງສືຍອດນິຍົມ / ໜັງສືໃໝ່
- ສະຖິຕິ (ຈຳນວນສູດ, ຜູ້ໃຊ້, ການອ່ານ)
- ຟີເຈີເດັ່ນ (Features highlight)
```

#### 2. ໜ້າເລືອກອ່ານ (Browse Page)
```
Layout:
┌─────────────────────────────────────┐
│  Sidebar (Filters)  │   Content     │
├─────────────────────┼───────────────┤
│  □ ວິໄນປິດົກ        │  [Book Cards] │
│  □ ສຸຕຕັນປິດົກ      │               │
│  □ ອະພິທັມມະປິດົກ   │   Grid 3-4    │
│                     │   columns     │
│  Collections:       │               │
│  □ ທີຄະນິກາຍ         │  Pagination   │
│  □ ມັຊຊິມະນິກາຍ     │               │
└─────────────────────┴───────────────┘

Features:
- Filter by Pitaka, Nikaya
- Sort by: Title, Popularity, Date
- Search bar
- Grid/List view toggle
```

#### 3. ໜ້າອ່ານ (Reading Page)
```
Layout (Desktop):
┌─────────────────────────────────────────┐
│  Header: Book Title | Chapter Title    │
├───┬─────────────────────────────────┬───┤
│ T │  Content Area                   │ D │
│ O │  ════════════════                │ i │
│ C │  [Pali text in gray]            │ c │
│   │  ເນື້ອຫາພາສາລາວ...             │ t │
│   │                                 │ i │
│ E │  [Verse numbers on left]        │ o │
│ x │  Adjustable font size           │ n │
│ p │  Line spacing                   │ a │
│ a │  Theme colors                   │ r │
│ n │                                 │ y │
│ d │  [Bookmark button]              │   │
│   │  [Comment section below]        │ P │
│   │                                 │ a │
│   │                                 │ n │
│   │                                 │ e │
│   │                                 │ l │
├───┴─────────────────────────────────┴───┤
│  Footer: Progress bar | Navigation      │
└─────────────────────────────────────────┘

Toolbar (Floating/Fixed):
[A-] [A+] [🌙] [🔖] [💬] [⚙️] [◄] [►]
Font Theme Bkmk Cmnt Settings Nav
```

#### 4. ໜ້າຄົ້ນຫາ (Search Page)
```
┌─────────────────────────────────────┐
│  Search: [____________] [🔍]        │
├─────────────────────────────────────┤
│  Filters: ☑ Content ☑ Title        │
│           ☑ Lao ☑ Pali              │
├─────────────────────────────────────┤
│  Results (25):                      │
│  ┌─────────────────────────────┐   │
│  │ ມະຫາສະຕິປັດຖານສູດ            │   │
│  │ ...ພຣະພຸດທະເຈົ້າ...          │   │
│  │ Chapter 2, Verse 10          │   │
│  └─────────────────────────────┘   │
│  [More results...]                  │
└─────────────────────────────────────┘
```

### ການອອກແບບ Responsive

#### Mobile View
```
- Hamburger menu for navigation
- Full-width content
- Floating action buttons
- Swipe gestures for navigation
- Bottom navigation bar
```

### Color Scheme (ຊຸດສີ)
```css
/* Light Theme */
--bg-primary: #FFFFFF;
--bg-secondary: #F9FAFB;
--text-primary: #1F2937;
--text-secondary: #6B7280;
--accent: #F59E0B;  /* ສີທອງ */
--border: #E5E7EB;

/* Dark Theme */
--bg-primary: #1F2937;
--bg-secondary: #111827;
--text-primary: #F9FAFB;
--text-secondary: #D1D5DB;
--accent: #F59E0B;
--border: #374151;

/* Sepia Theme */
--bg-primary: #F4F1E8;
--bg-secondary: #E8E2D0;
--text-primary: #5C4A2F;
--text-secondary: #8B7355;
--accent: #C4943B;
--border: #D4CAB8;
```

---

## 🔌 API Endpoints (ຕາຕະລາງ API)

### Authentication
```
POST   /api/register              - ລົງທະບຽນ
POST   /api/login                 - ເຂົ້າສູ່ລະບົບ
POST   /api/logout                - ອອກຈາກລະບົບ
GET    /api/user                  - ຂໍ້ມູນຜູ້ໃຊ້ປະຈຸບັນ
PUT    /api/user/profile          - ອັບເດດໂປຣໄຟລ່
PUT    /api/user/settings         - ອັບເດດການຕັ້ງຄ່າ
```

### Content
```
GET    /api/pitakas               - ລາຍການປິດົກ
GET    /api/collections           - ລາຍການນິກາຍ
GET    /api/collections/{id}      - ລາຍລະອຽດນິກາຍ

GET    /api/books                 - ລາຍການໜັງສື (paginated)
GET    /api/books/{id}            - ລາຍລະອຽດໜັງສື
GET    /api/books/popular         - ໜັງສືຍອດນິຍົມ
GET    /api/books/recent          - ໜັງສືໃໝ່

GET    /api/books/{id}/chapters   - ລາຍການບົດທີ່
GET    /api/chapters/{id}         - ລາຍລະອຽດບົດທີ່
GET    /api/chapters/{id}/verses  - ລາຍການຂໍ້ຄວາມ

GET    /api/verses/{id}           - ຂໍ້ຄວາມສະເພາະ
```

### Reading & Bookmarks
```
GET    /api/bookmarks             - ລາຍການບຸກມາກຂອງຜູ້ໃຊ້
POST   /api/bookmarks             - ສ້າງບຸກມາກ
DELETE /api/bookmarks/{id}        - ລຶບບຸກມາກ

GET    /api/reading-history       - ປະຫວັດການອ່ານ
POST   /api/reading-history       - ບັນທຶກຄວາມຄືບໜ້າ
GET    /api/reading-history/{bookId} - ຄວາມຄືບໜ້າຂອງໜັງສື
```

### Search & Dictionary
```
GET    /api/search?q={query}&type={type}&pitaka={id}
                               - ຄົ້ນຫາເນື້ອຫາ

GET    /api/dictionary?word={word} - ຄົ້ນຫາພົດຈະນານຸກົມ
GET    /api/dictionary/{id}       - ລາຍລະອຽດຄຳສັບ
```

### Comments
```
GET    /api/books/{id}/comments   - ຄຳຄິດເຫັນຂອງໜັງສື
POST   /api/comments              - ສ້າງຄຳຄິດເຫັນ
PUT    /api/comments/{id}         - ແກ້ໄຂຄຳຄິດເຫັນ
DELETE /api/comments/{id}         - ລຶບຄຳຄິດເຫັນ
POST   /api/comments/{id}/like    - ໃຫ້ລາງວັນ
```

### Statistics (Admin)
```
GET    /api/admin/statistics      - ສະຖິຕິລວມ
GET    /api/admin/users           - ຈັດການຜູ້ໃຊ້
GET    /api/admin/comments        - ຈັດການຄຳຄິດເຫັນ
```

---

## 📝 ຕົວຢ່າງ Code Snippets

### 1. Book Card Component (Vue.js)
```vue
<template>
  <div class="book-card group relative overflow-hidden rounded-lg border bg-white shadow-sm hover:shadow-lg transition-all">
    <div class="aspect-[3/4] overflow-hidden bg-gray-100">
      <img 
        :src="book.cover_image || '/default-cover.png'" 
        :alt="book.title_lo"
        class="h-full w-full object-cover group-hover:scale-105 transition-transform"
      />
    </div>
    
    <div class="p-4">
      <h3 class="font-semibold text-lg text-gray-900 line-clamp-2">
        {{ book.title_lo }}
      </h3>
      
      <p v-if="book.title_pali" class="text-sm text-gray-500 mt-1">
        {{ book.title_pali }}
      </p>
      
      <div class="flex items-center gap-2 mt-3 text-sm text-gray-600">
        <span class="flex items-center gap-1">
          <BookOpenIcon class="w-4 h-4" />
          {{ book.total_chapters }} ບົດ
        </span>
        
        <span v-if="readingProgress" class="flex items-center gap-1">
          <ClockIcon class="w-4 h-4" />
          {{ readingProgress }}%
        </span>
      </div>
      
      <button 
        @click="continueReading"
        class="mt-4 w-full px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg transition-colors"
      >
        {{ hasStarted ? 'ອ່ານຕໍ່' : 'ເລີ່ມອ່ານ' }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { BookOpenIcon, ClockIcon } from 'lucide-vue-next'

const props = defineProps({
  book: Object,
  readingProgress: Number
})

const hasStarted = computed(() => props.readingProgress > 0)

const continueReading = () => {
  // Navigate to reading page
}
</script>
```

### 2. Reading View Component
```vue
<template>
  <div class="reading-view" :class="themeClass">
    <!-- Toolbar -->
    <div class="reading-toolbar sticky top-0 z-10 bg-white/80 backdrop-blur border-b">
      <div class="container mx-auto flex items-center justify-between py-3 px-4">
        <button @click="goBack" class="p-2 hover:bg-gray-100 rounded">
          <ArrowLeftIcon class="w-5 h-5" />
        </button>
        
        <div class="flex items-center gap-2">
          <button @click="decreaseFontSize" class="p-2 hover:bg-gray-100 rounded">
            <span class="text-sm">A-</span>
          </button>
          <span class="text-sm">{{ fontSize }}px</span>
          <button @click="increaseFontSize" class="p-2 hover:bg-gray-100 rounded">
            <span class="text-lg">A+</span>
          </button>
          
          <button @click="toggleTheme" class="p-2 hover:bg-gray-100 rounded ml-4">
            <MoonIcon class="w-5 h-5" />
          </button>
          
          <button @click="toggleBookmark" class="p-2 hover:bg-gray-100 rounded">
            <BookmarkIcon :class="{ 'fill-amber-500': isBookmarked }" class="w-5 h-5" />
          </button>
        </div>
      </div>
    </div>
    
    <!-- Content -->
    <div class="container mx-auto px-4 py-8">
      <div class="max-w-4xl mx-auto">
        <!-- Chapter Title -->
        <h1 class="text-3xl font-semibold mb-2">{{ chapter.title_lo }}</h1>
        <p v-if="chapter.title_pali" class="text-xl text-gray-500 mb-8">
          {{ chapter.title_pali }}
        </p>
        
        <!-- Verses -->
        <div class="space-y-6">
          <div 
            v-for="verse in verses" 
            :key="verse.id"
            class="verse-block relative pl-12"
            :style="{ fontSize: fontSize + 'px', lineHeight: lineHeight }"
          >
            <!-- Verse Number -->
            <span class="absolute left-0 text-sm text-gray-400">
              {{ verse.verse_number }}
            </span>
            
            <!-- Pali Text -->
            <p v-if="settings.show_pali" class="text-gray-500 italic mb-2">
              {{ verse.content_pali }}
            </p>
            
            <!-- Lao Text -->
            <p class="text-gray-900 leading-relaxed">
              {{ verse.content_lo }}
            </p>
          </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-4">
          <div class="container mx-auto max-w-4xl">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm text-gray-600">ຄວາມຄືບໜ້າ</span>
              <span class="text-sm font-semibold">{{ progressPercent }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
              <div 
                class="bg-amber-500 h-2 rounded-full transition-all"
                :style="{ width: progressPercent + '%' }"
              ></div>
            </div>
            
            <div class="flex justify-between mt-4">
              <button 
                @click="previousChapter" 
                :disabled="!hasPrevious"
                class="px-4 py-2 border rounded hover:bg-gray-50 disabled:opacity-50"
              >
                ◄ ກ່ອນໜ້າ
              </button>
              
              <button 
                @click="nextChapter"
                :disabled="!hasNext"
                class="px-4 py-2 bg-amber-500 text-white rounded hover:bg-amber-600 disabled:opacity-50"
              >
                ຖັດໄປ ►
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useReadingStore } from '@/stores/reading'
import { useSettingsStore } from '@/stores/settings'

const readingStore = useReadingStore()
const settingsStore = useSettingsStore()

const fontSize = ref(settingsStore.fontSize)
const theme = ref(settingsStore.theme)
const settings = computed(() => settingsStore.settings)

// Auto-save reading progress
let progressInterval
onMounted(() => {
  progressInterval = setInterval(() => {
    readingStore.saveProgress()
  }, 30000) // Save every 30 seconds
})

onUnmounted(() => {
  clearInterval(progressInterval)
  readingStore.saveProgress()
})
</script>
```

### 3. Search Service
```javascript
// services/searchService.js
import api from './api'

export const searchService = {
  async searchContent(query, filters = {}) {
    const params = {
      q: query,
      type: filters.type || 'all', // content, title, both
      pitaka_id: filters.pitakaId,
      collection_id: filters.collectionId,
      language: filters.language || 'lo',
      page: filters.page || 1,
      per_page: filters.perPage || 20
    }
    
    const response = await api.get('/search', { params })
    return response.data
  },
  
  async searchDictionary(word) {
    const response = await api.get('/dictionary', { 
      params: { word } 
    })
    return response.data
  },
  
  async getSearchSuggestions(query) {
    const response = await api.get('/search/suggestions', { 
      params: { q: query } 
    })
    return response.data
  }
}
```

### 4. Reading Progress Composable
```javascript
// composables/useReading.js
import { ref, computed } from 'vue'
import { useRoute } from 'vue-router'
import { bookService } from '@/services/bookService'

export function useReading() {
  const route = useRoute()
  const currentVerse = ref(0)
  const totalVerses = ref(0)
  const startTime = ref(Date.now())
  
  const progressPercent = computed(() => {
    if (totalVerses.value === 0) return 0
    return Math.round((currentVerse.value / totalVerses.value) * 100)
  })
  
  const readingTime = computed(() => {
    return Math.floor((Date.now() - startTime.value) / 1000 / 60) // minutes
  })
  
  const saveProgress = async () => {
    const bookId = route.params.bookId
    const chapterId = route.params.chapterId
    
    await bookService.updateReadingProgress({
      book_id: bookId,
      chapter_id: chapterId,
      verse_id: currentVerse.value,
      progress_percent: progressPercent.value,
      reading_time: readingTime.value
    })
  }
  
  const trackScroll = (event) => {
    // Calculate current verse based on scroll position
    const scrollPercent = (window.scrollY / document.body.scrollHeight) * 100
    currentVerse.value = Math.floor((scrollPercent / 100) * totalVerses.value)
  }
  
  return {
    currentVerse,
    totalVerses,
    progressPercent,
    readingTime,
    saveProgress,
    trackScroll
  }
}
```

---

## ✅ Checklist ການພັດທະນາ

### Phase 1: Setup & Authentication (ອາທິດ 1)
- [ ] ຕິດຕັ້ງ Laravel/Express + Vue/React
- [ ] ຕິດຕັ້ງຖານຂໍ້ມູນຈາກ tripitaka_database.sql
- [ ] ສ້າງລະບົບ Authentication (Login/Register)
- [ ] ສ້າງ Middleware ສຳລັບການກວດສອບສິດ
- [ ] ສ້າງ User Profile & Settings

### Phase 2: Content Management (ອາທິດ 2)
- [ ] API endpoints ສຳລັບ Pitaka, Collection, Book
- [ ] ໜ້າ Browse books ພ້ອມ filters
- [ ] Book detail page
- [ ] Chapter list component
- [ ] Seed ຂໍ້ມູນຕົວຢ່າງ (10-20 ສູດ)

### Phase 3: Reading Features (ອາທິດ 3)
- [ ] Reading view component
- [ ] Font size adjustment
- [ ] Theme switcher (Light/Dark/Sepia)
- [ ] Show/Hide Pali text toggle
- [ ] Reading progress tracking
- [ ] Auto-save progress

### Phase 4: Bookmarks & History (ອາທິດ 4)
- [ ] Bookmark functionality
- [ ] Bookmark management page
- [ ] Reading history display
- [ ] Continue reading feature
- [ ] User dashboard

### Phase 5: Search & Dictionary (ອາທິດ 5)
- [ ] Full-text search implementation
- [ ] Search filters
- [ ] Search results highlighting
- [ ] Pali dictionary integration
- [ ] Click-to-translate Pali words

### Phase 6: Social Features (ອາທິດ 6)
- [ ] Comments system
- [ ] Nested replies
- [ ] Like/Unlike functionality
- [ ] Comment moderation (Admin)
- [ ] Share functionality

### Phase 7: Admin Panel (ອາທິດ 7)
- [ ] Admin dashboard
- [ ] User management
- [ ] Content management (CRUD)
- [ ] Comment moderation
- [ ] Statistics & Analytics

### Phase 8: Testing & Optimization (ອາທິດ 8)
- [ ] Unit tests ສຳລັບ API
- [ ] Component tests
- [ ] Performance optimization
- [ ] Mobile responsive testing
- [ ] Browser compatibility testing

### Phase 9: Deployment
- [ ] Setup production environment
- [ ] Database migration
- [ ] SSL certificate
- [ ] CDN for static assets
- [ ] Backup strategy
- [ ] Monitoring & logging

---

## 🚀 ການເລີ່ມຕົ້ນໄວ (Quick Start Guide)

### ສຳລັບ Backend Developer:

```bash
# 1. Clone project
git clone <repository>
cd tripitaka-backend

# 2. Install dependencies
composer install  # Laravel
# ຫຼື
npm install       # Express

# 3. Setup environment
cp .env.example .env
# ແກ້ໄຂ database credentials

# 4. Create database & migrate
mysql -u root -p < tripitaka_database.sql

# 5. Generate app key (Laravel)
php artisan key:generate

# 6. Run development server
php artisan serve
# ຫຼື
npm run dev
```

### ສຳລັບ Frontend Developer:

```bash
# 1. Clone project
git clone <repository>
cd tripitaka-frontend

# 2. Install dependencies
npm install

# 3. Setup environment
cp .env.example .env
# ແກ້ໄຂ API_BASE_URL

# 4. Run development server
npm run dev

# 5. Build for production
npm run build
```

---

## 📖 ເອກະສານເພີ່ມເຕີມ

### ການອ້າງອິງ:
1. Database Schema: `tripitaka_database.sql`
2. API Documentation: Generate with Swagger/Postman
3. Component Library: Storybook (optional)
4. Style Guide: Tailwind CSS documentation

### ຊັບພະຍາກອນ:
- Lao Fonts: Google Fonts (Noto Sans Lao)
- Icons: Lucide Icons / Heroicons
- Illustrations: unDraw / Storyset (optional)
- Sample Buddhist texts: Access Pali Canon sources

---

## 🎯 ເປົ້າໝາຍສຸດທ້າຍ

ສ້າງເວັບແອັບພລິເຄຊັນທີ່:
✅ ໃຊ້ງານງ່າຍ ແລະ ສວຍງາມ
✅ ໂຫລດໄວ ແລະ ລຽບລື່ນ
✅ ສະໜັບສະໜູນຫຼາຍພາສາ (ລາວ, ບາລີ, ອັງກິດ)
✅ ໃຊ້ໄດ້ທັງ Desktop ແລະ Mobile
✅ ມີຟີເຈີທີ່ສົມບູນແບບສຳລັບການອ່ານ
✅ ເປັນມິດກັບຜູ້ໃຊ້ທຸກລະດັບ

---

**ໝາຍເຫດສຳຄັນ:**
- ໃຫ້ຄວາມສຳຄັນກັບ UX/UI ແລະ Performance
- ເຮັດໃຫ້ລະບົບໃຊ້ງານງ່າຍທີ່ສຸດ
- ຮັກສາການເຄົາລົບຕໍ່ພຣະທຳ (ອອກແບບທີ່ສະຫງົບ, ສີທີ່ເໝາະສົມ)
- ເນັ້ນການອ່ານທີ່ສະບາຍຕາ (ຟອນທີ່ດີ, ຂະໜາດທີ່ເໝາະສົມ)
- ໃຫ້ຜູ້ໃຊ້ປັບແຕ່ງໄດ້ຕາມຄວາມຕ້ອງການ

ສຳເລັດແລ້ວ! ເລີ່ມພັດທະນາໄດ້ເລີຍ! 🚀
