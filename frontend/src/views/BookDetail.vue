<template>
  <div class="min-h-screen bg-gray-50">
    <div v-if="loading" class="flex justify-center items-center min-h-screen">
      <div class="spinner"></div>
    </div>

    <div v-else-if="book" class="container mx-auto px-4 py-8">
      <!-- Book Header -->
      <div class="bg-white rounded-lg shadow-sm p-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div class="md:col-span-1">
            <div class="aspect-[3/4] bg-gradient-to-br from-gold-100 to-gold-200 rounded-lg flex items-center justify-center">
              <div class="text-9xl">📖</div>
            </div>
          </div>

          <div class="md:col-span-3">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
              {{ book.title_lo }}
            </h1>
            <p v-if="book.title_pali" class="text-xl text-gray-500 mb-4">
              {{ book.title_pali }}
            </p>

            <div class="flex flex-wrap gap-4 mb-6 text-sm text-gray-600">
              <div class="flex items-center gap-2">
                <span class="font-semibold">ປິດົກ:</span>
                <span>{{ book.collection?.pitaka?.name_lo }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="font-semibold">ນິກາຍ:</span>
                <span>{{ book.collection?.name_lo }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="font-semibold">ຈຳນວນບົດທີ່:</span>
                <span>{{ book.total_chapters }} ບົດ</span>
              </div>
            </div>

            <p v-if="book.description" class="text-gray-700 mb-6">
              {{ book.description }}
            </p>

            <button
              @click="startReading"
              class="btn btn-primary btn-lg"
            >
              {{ hasProgress ? 'ອ່ານຕໍ່' : 'ເລີ່ມອ່ານ' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Chapters List -->
      <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold mb-6">ບົດທີ່ທັງໝົດ</h2>

        <div class="space-y-2">
          <div
            v-for="(chapter, index) in chapters"
            :key="chapter.id"
            class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors"
            @click="readChapter(chapter.id)"
          >
            <div>
              <h3 class="font-semibold">
                ບົດທີ່ {{ index + 1 }}: {{ chapter.title_lo }}
              </h3>
              <p v-if="chapter.title_pali" class="text-sm text-gray-500">
                {{ chapter.title_pali }}
              </p>
            </div>
            <div class="text-sm text-gray-600">
              {{ chapter.total_verses }} ຂໍ້
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useBooksStore } from '@/stores/books'
import { useReadingStore } from '@/stores/reading'
import api from '@/services/api'

const route = useRoute()
const router = useRouter()
const booksStore = useBooksStore()
const readingStore = useReadingStore()

const book = ref(null)
const chapters = ref([])
const loading = ref(false)
const progress = ref(null)

const hasProgress = computed(() => progress.value && progress.value.progress_percent > 0)

onMounted(async () => {
  await fetchBook()
  await fetchProgress()
})

async function fetchBook() {
  try {
    loading.value = true
    const bookData = await booksStore.fetchBook(route.params.id)
    book.value = bookData
    chapters.value = bookData.chapters || []
  } catch (error) {
    console.error('Failed to fetch book:', error)
  } finally {
    loading.value = false
  }
}

async function fetchProgress() {
  try {
    progress.value = await readingStore.getReadingHistory(route.params.id)
  } catch (error) {
    console.error('Failed to fetch progress:', error)
  }
}

function startReading() {
  if (chapters.value.length > 0) {
    const chapterId = progress.value?.chapter_id || chapters.value[0].id
    readChapter(chapterId)
  }
}

function readChapter(chapterId) {
  router.push({
    name: 'Reading',
    params: {
      bookId: route.params.id,
      chapterId: chapterId,
    }
  })
}
</script>

<style scoped>
.btn-lg {
  @apply px-8 py-3 text-lg;
}
</style>
