<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ໜັງສືທີ່ອ່ານແລ້ວ</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">
                {{ stats.total_books_read || 0 }}
              </p>
            </div>
            <div class="text-5xl">📚</div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ຈຳນວນບຸກມາກ</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">
                {{ bookmarks.length }}
              </p>
            </div>
            <div class="text-5xl">🔖</div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ເວລາອ່ານລວມ</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">
                {{ stats.total_reading_time || 0 }}
              </p>
              <p class="text-xs text-gray-500">ນາທີ</p>
            </div>
            <div class="text-5xl">⏱️</div>
          </div>
        </div>
      </div>

      <!-- Recent Reading -->
      <div class="card p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">ການອ່ານຫຼ້າສຸດ</h2>

        <div v-if="loadingHistory" class="flex justify-center py-8">
          <div class="spinner"></div>
        </div>

        <div v-else-if="stats.recent_reads && stats.recent_reads.length > 0" class="space-y-4">
          <div
            v-for="item in stats.recent_reads"
            :key="item.id"
            class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors"
            @click="continueReading(item)"
          >
            <div class="flex-1">
              <h3 class="font-semibold">{{ item.book.title_lo }}</h3>
              <p class="text-sm text-gray-600">
                ອ່ານແລ້ວ {{ item.progress_percent }}%
              </p>
            </div>
            <button class="btn btn-outline">ອ່ານຕໍ່</button>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          ຍັງບໍ່ມີປະຫວັດການອ່ານ
        </div>
      </div>

      <!-- Bookmarks -->
      <div class="card p-6">
        <h2 class="text-xl font-bold mb-4">ບຸກມາກຂອງຂ້ອຍ</h2>

        <div v-if="loadingBookmarks" class="flex justify-center py-8">
          <div class="spinner"></div>
        </div>

        <div v-else-if="bookmarks.length > 0" class="space-y-4">
          <div
            v-for="bookmark in bookmarks.slice(0, 5)"
            :key="bookmark.id"
            class="flex items-start justify-between p-4 bg-gray-50 rounded-lg"
          >
            <div class="flex-1">
              <h3 class="font-semibold">{{ bookmark.book.title_lo }}</h3>
              <p v-if="bookmark.note" class="text-sm text-gray-600 mt-1">
                {{ bookmark.note }}
              </p>
            </div>
            <button
              @click="deleteBookmark(bookmark.id)"
              class="text-red-500 hover:text-red-700"
            >
              ລຶບ
            </button>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          ຍັງບໍ່ມີບຸກມາກ
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useBookmarksStore } from '@/stores/bookmarks'
import api from '@/services/api'

const router = useRouter()
const bookmarksStore = useBookmarksStore()

const stats = ref({})
const bookmarks = ref([])
const loadingHistory = ref(false)
const loadingBookmarks = ref(false)

onMounted(async () => {
  await Promise.all([
    fetchStats(),
    fetchBookmarks(),
  ])
})

async function fetchStats() {
  try {
    loadingHistory.value = true
    const response = await api.get('/reading-history/stats/user')
    stats.value = response.data
  } catch (error) {
    console.error('Failed to fetch stats:', error)
  } finally {
    loadingHistory.value = false
  }
}

async function fetchBookmarks() {
  try {
    loadingBookmarks.value = true
    await bookmarksStore.fetchBookmarks()
    bookmarks.value = bookmarksStore.bookmarks
  } catch (error) {
    console.error('Failed to fetch bookmarks:', error)
  } finally {
    loadingBookmarks.value = false
  }
}

function continueReading(item) {
  if (item.chapter_id) {
    router.push({
      name: 'Reading',
      params: {
        bookId: item.book_id,
        chapterId: item.chapter_id,
      }
    })
  }
}

async function deleteBookmark(id) {
  if (confirm('ທ່ານຕ້ອງການລຶບບຸກມາກນີ້ບໍ່?')) {
    try {
      await bookmarksStore.deleteBookmark(id)
      bookmarks.value = bookmarksStore.bookmarks
    } catch (error) {
      console.error('Failed to delete bookmark:', error)
    }
  }
}
</script>
