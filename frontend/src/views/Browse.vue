<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-bold mb-8">ເລືອກອ່ານ</h1>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              ປິດົກ
            </label>
            <select v-model="filters.pitaka_id" class="input" @change="fetchBooks">
              <option value="">ທັງໝົດ</option>
              <option v-for="pitaka in pitakas" :key="pitaka.id" :value="pitaka.id">
                {{ pitaka.name_lo }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              ນິກາຍ
            </label>
            <select v-model="filters.collection_id" class="input" @change="fetchBooks">
              <option value="">ທັງໝົດ</option>
              <option v-for="collection in collections" :key="collection.id" :value="collection.id">
                {{ collection.name_lo }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              ຄົ້ນຫາ
            </label>
            <input
              v-model="filters.search"
              type="text"
              class="input"
              placeholder="ຊື່ໜັງສື..."
              @input="debounceSearch"
            />
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <div class="spinner"></div>
      </div>

      <!-- Books Grid -->
      <div v-else-if="books.length > 0" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <div
          v-for="book in books"
          :key="book.id"
          class="card cursor-pointer"
          @click="navigateToBook(book.id)"
        >
          <div class="aspect-[3/4] bg-gradient-to-br from-gold-100 to-gold-200 flex items-center justify-center">
            <div class="text-6xl">📖</div>
          </div>
          <div class="p-4">
            <h3 class="font-semibold text-lg line-clamp-2 mb-1">
              {{ book.title_lo }}
            </h3>
            <p v-if="book.title_pali" class="text-sm text-gray-500 line-clamp-1 mb-2">
              {{ book.title_pali }}
            </p>
            <div class="flex items-center text-sm text-gray-600">
              <span>{{ book.total_chapters }} ບົດທີ່</span>
            </div>
          </div>
        </div>
      </div>

      <!-- No Results -->
      <div v-else class="text-center py-12">
        <p class="text-gray-500 text-lg">ບໍ່ພົບໜັງສື</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useBooksStore } from '@/stores/books'

const router = useRouter()
const booksStore = useBooksStore()

const books = ref([])
const pitakas = ref([])
const collections = ref([])
const loading = ref(false)

const filters = reactive({
  pitaka_id: '',
  collection_id: '',
  search: '',
})

let searchTimeout = null

onMounted(async () => {
  await Promise.all([
    loadPitakas(),
    loadCollections(),
    fetchBooks(),
  ])
})

async function loadPitakas() {
  try {
    pitakas.value = await booksStore.fetchPitakas()
  } catch (error) {
    console.error('Failed to load pitakas:', error)
  }
}

async function loadCollections() {
  try {
    collections.value = await booksStore.fetchCollections()
  } catch (error) {
    console.error('Failed to load collections:', error)
  }
}

async function fetchBooks() {
  try {
    loading.value = true
    const params = {}
    if (filters.pitaka_id) params.pitaka_id = filters.pitaka_id
    if (filters.collection_id) params.collection_id = filters.collection_id
    if (filters.search) params.search = filters.search

    const response = await booksStore.fetchBooks(params)
    books.value = response.data
  } catch (error) {
    console.error('Failed to fetch books:', error)
  } finally {
    loading.value = false
  }
}

function debounceSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchBooks()
  }, 500)
}

function navigateToBook(id) {
  router.push({ name: 'BookDetail', params: { id } })
}
</script>
