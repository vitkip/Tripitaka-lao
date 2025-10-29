<template>
  <div class="reading-view min-h-screen" :class="`theme-${theme}`">
    <!-- Toolbar -->
    <div class="sticky top-0 z-50 bg-white border-b shadow-sm">
      <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16">
          <!-- Back Button -->
          <button @click="goBack" class="p-2 hover:bg-gray-100 rounded-lg">
            ← ກັບຄືນ
          </button>

          <!-- Book Title -->
          <div class="flex-1 text-center">
            <h1 class="text-lg font-semibold line-clamp-1">
              {{ chapter?.title_lo }}
            </h1>
          </div>

          <!-- Reading Controls -->
          <div class="flex items-center gap-2">
            <!-- Font Size -->
            <button @click="decreaseFontSize" class="p-2 hover:bg-gray-100 rounded-lg">
              A-
            </button>
            <span class="text-sm">{{ fontSize }}px</span>
            <button @click="increaseFontSize" class="p-2 hover:bg-gray-100 rounded-lg">
              A+
            </button>

            <!-- Theme -->
            <button @click="toggleTheme" class="p-2 hover:bg-gray-100 rounded-lg">
              {{ theme === 'dark' ? '☀️' : theme === 'sepia' ? '🌙' : '📖' }}
            </button>

            <!-- Bookmark -->
            <button
              @click="toggleBookmark"
              class="p-2 hover:bg-gray-100 rounded-lg"
              :class="{ 'text-gold-500': isBookmarked }"
            >
              🔖
            </button>

            <!-- Settings -->
            <button @click="showSettings = !showSettings" class="p-2 hover:bg-gray-100 rounded-lg">
              ⚙️
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Settings Panel -->
    <div
      v-if="showSettings"
      class="fixed top-16 right-4 bg-white rounded-lg shadow-xl p-4 z-40 w-64"
    >
      <h3 class="font-semibold mb-3">ການຕັ້ງຄ່າການອ່ານ</h3>

      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <label class="text-sm">ສະແດງບາລີ</label>
          <input
            v-model="settings.show_pali"
            type="checkbox"
            @change="updateSettings"
          />
        </div>

        <div class="flex items-center justify-between">
          <label class="text-sm">ບັນທຶກອັດຕະໂນມັດ</label>
          <input
            v-model="settings.auto_bookmark"
            type="checkbox"
            @change="updateSettings"
          />
        </div>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center items-center min-h-[60vh]">
      <div class="spinner"></div>
    </div>

    <!-- Content -->
    <div v-else class="container mx-auto px-4 py-8 max-w-4xl">
      <div class="bg-white rounded-lg shadow-sm p-8">
        <!-- Chapter Title -->
        <h1 class="text-3xl font-bold mb-2">{{ chapter?.title_lo }}</h1>
        <p v-if="chapter?.title_pali && settings.show_pali" class="text-xl text-gray-500 mb-8">
          {{ chapter?.title_pali }}
        </p>

        <!-- Verses -->
        <div
          v-if="verses.length > 0"
          class="space-y-6"
          :style="{
            fontSize: fontSize + 'px',
            fontFamily: settings.font_family,
          }"
        >
          <div
            v-for="(verse, index) in verses"
            :key="verse.id"
            :id="`verse-${verse.id}`"
            class="verse-block relative pl-12"
            @click="markAsRead(index)"
          >
            <!-- Verse Number -->
            <span class="verse-number">{{ verse.verse_number }}</span>

            <!-- Pali Text -->
            <p
              v-if="verse.content_pali && settings.show_pali"
              class="pali-text mb-2"
            >
              {{ verse.content_pali }}
            </p>

            <!-- Lao Text -->
            <p class="reading-content">{{ verse.content_lo }}</p>
          </div>
        </div>

        <div v-else class="text-center py-12 text-gray-500">
          ບໍ່ມີເນື້ອຫາ
        </div>
      </div>

      <!-- Chapter Navigation -->
      <div class="mt-8 flex items-center justify-between">
        <button
          v-if="hasPrevious"
          @click="previousChapter"
          class="btn btn-outline"
        >
          ◄ ບົດກ່ອນໜ້າ
        </button>
        <div v-else></div>

        <div class="text-center">
          <p class="text-sm text-gray-600">ຄວາມຄືບໜ້າ</p>
          <p class="text-2xl font-bold text-gold-600">{{ progressPercent }}%</p>
        </div>

        <button
          v-if="hasNext"
          @click="nextChapter"
          class="btn btn-primary"
        >
          ບົດຖັດໄປ ►
        </button>
        <div v-else></div>
      </div>
    </div>

    <!-- Progress Bar -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg p-4 z-30">
      <div class="container mx-auto max-w-4xl">
        <div class="flex items-center justify-between mb-2">
          <span class="text-sm text-gray-600">ອ່ານແລ້ວ {{ currentVerse + 1 }}/{{ totalVerses }}</span>
          <span class="text-sm font-semibold">{{ progressPercent }}%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
          <div
            class="bg-gold-500 h-2 rounded-full transition-all"
            :style="{ width: progressPercent + '%' }"
          ></div>
        </div>
        <div class="text-xs text-gray-500 mt-1 text-center">
          ເວລາອ່ານ: {{ readingTime }} ນາທີ
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useReadingStore } from '@/stores/reading'
import { useBookmarksStore } from '@/stores/bookmarks'
import { useSettingsStore } from '@/stores/settings'
import api from '@/services/api'

const route = useRoute()
const router = useRouter()
const readingStore = useReadingStore()
const bookmarksStore = useBookmarksStore()
const settingsStore = useSettingsStore()

const chapter = ref(null)
const verses = ref([])
const loading = ref(false)
const showSettings = ref(false)
const fontSize = ref(settingsStore.settings.font_size)
const settings = ref({ ...settingsStore.settings })
const theme = ref(settingsStore.settings.theme)
const currentVerse = ref(0)
const totalVerses = ref(0)
const startTime = ref(Date.now())
const hasPrevious = ref(false)
const hasNext = ref(false)

let saveProgressInterval = null
let scrollTimeout = null

const progressPercent = computed(() => {
  if (totalVerses.value === 0) return 0
  return Math.round(((currentVerse.value + 1) / totalVerses.value) * 100)
})

const readingTime = computed(() => {
  return Math.floor((Date.now() - startTime.value) / 1000 / 60)
})

const isBookmarked = computed(() => {
  return bookmarksStore.isBookmarked(
    parseInt(route.params.bookId),
    parseInt(route.params.chapterId)
  )
})

onMounted(async () => {
  await fetchChapter()
  await bookmarksStore.fetchBookmarks()
  setupAutoSave()
  setupScrollTracking()
})

onUnmounted(() => {
  clearInterval(saveProgressInterval)
  saveProgress()
})

watch(() => settings.value, (newSettings) => {
  settingsStore.updateSettings(newSettings)
}, { deep: true })

async function fetchChapter() {
  try {
    loading.value = true
    const response = await api.get(`/chapters/${route.params.chapterId}/verses`)
    chapter.value = response.data.chapter
    verses.value = response.data.verses
    totalVerses.value = verses.value.length
  } catch (error) {
    console.error('Failed to fetch chapter:', error)
  } finally {
    loading.value = false
  }
}

function setupAutoSave() {
  saveProgressInterval = setInterval(() => {
    saveProgress()
  }, 30000) // Save every 30 seconds
}

function setupScrollTracking() {
  window.addEventListener('scroll', handleScroll)
}

function handleScroll() {
  clearTimeout(scrollTimeout)
  scrollTimeout = setTimeout(() => {
    updateCurrentVerse()
  }, 200)
}

function updateCurrentVerse() {
  const verseElements = document.querySelectorAll('.verse-block')
  const windowHeight = window.innerHeight
  const scrollTop = window.scrollY

  verseElements.forEach((el, index) => {
    const rect = el.getBoundingClientRect()
    if (rect.top >= 0 && rect.top <= windowHeight / 2) {
      currentVerse.value = index
    }
  })
}

function markAsRead(index) {
  currentVerse.value = index
}

async function saveProgress() {
  try {
    await api.post('/reading-history', {
      book_id: parseInt(route.params.bookId),
      chapter_id: parseInt(route.params.chapterId),
      verse_id: verses.value[currentVerse.value]?.id,
      progress_percent: progressPercent.value,
      reading_time: readingTime.value,
    })
  } catch (error) {
    console.error('Failed to save progress:', error)
  }
}

async function toggleBookmark() {
  try {
    if (isBookmarked.value) {
      const bookmark = bookmarksStore.bookmarks.find(
        b => b.book_id === parseInt(route.params.bookId) &&
             b.chapter_id === parseInt(route.params.chapterId)
      )
      if (bookmark) {
        await bookmarksStore.deleteBookmark(bookmark.id)
      }
    } else {
      await bookmarksStore.addBookmark({
        book_id: parseInt(route.params.bookId),
        chapter_id: parseInt(route.params.chapterId),
        verse_id: verses.value[currentVerse.value]?.id,
      })
    }
  } catch (error) {
    console.error('Failed to toggle bookmark:', error)
  }
}

function increaseFontSize() {
  if (fontSize.value < 24) {
    fontSize.value++
    settings.value.font_size = fontSize.value
  }
}

function decreaseFontSize() {
  if (fontSize.value > 14) {
    fontSize.value--
    settings.value.font_size = fontSize.value
  }
}

function toggleTheme() {
  const themes = ['light', 'dark', 'sepia']
  const currentIndex = themes.indexOf(theme.value)
  theme.value = themes[(currentIndex + 1) % themes.length]
  settings.value.theme = theme.value
}

function updateSettings() {
  settingsStore.updateSettings(settings.value)
}

function goBack() {
  router.back()
}

function previousChapter() {
  // Implementation depends on book structure
  alert('ກຳລັງພັດທະນາ')
}

function nextChapter() {
  // Implementation depends on book structure
  alert('ກຳລັງພັດທະນາ')
}
</script>

<style scoped>
.reading-view {
  transition: background-color 0.3s, color 0.3s;
}

.verse-block {
  cursor: pointer;
  padding: 1rem 0;
  transition: background-color 0.2s;
}

.verse-block:hover {
  background-color: rgba(251, 191, 36, 0.05);
}
</style>
