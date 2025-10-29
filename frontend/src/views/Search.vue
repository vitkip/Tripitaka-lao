<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-bold mb-8">ຄົ້ນຫາ</h1>

      <!-- Search Form -->
      <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="flex gap-4">
          <input
            v-model="searchQuery"
            type="text"
            class="input flex-1"
            placeholder="ຄົ້ນຫາພຣະທຳ..."
            @keyup.enter="handleSearch"
          />
          <button
            @click="handleSearch"
            :disabled="loading"
            class="btn btn-primary"
          >
            🔍 ຄົ້ນຫາ
          </button>
        </div>

        <!-- Search History -->
        <div v-if="searchStore.searchHistory.length > 0" class="mt-4">
          <p class="text-sm text-gray-600 mb-2">ປະຫວັດການຄົ້ນຫາ:</p>
          <div class="flex flex-wrap gap-2">
            <button
              v-for="(query, index) in searchStore.searchHistory.slice(0, 5)"
              :key="index"
              @click="searchQuery = query; handleSearch()"
              class="px-3 py-1 bg-gray-100 hover:bg-gray-200 rounded-full text-sm"
            >
              {{ query }}
            </button>
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <div class="spinner"></div>
      </div>

      <!-- Results -->
      <div v-else-if="hasResults">
        <!-- Books Results -->
        <div v-if="results.books && results.books.length > 0" class="mb-8">
          <h2 class="text-2xl font-bold mb-4">ໜັງສື ({{ results.books.length }})</h2>
          <div class="bg-white rounded-lg shadow-sm divide-y">
            <div
              v-for="book in results.books"
              :key="book.id"
              class="p-4 hover:bg-gray-50 cursor-pointer"
              @click="navigateToBook(book.id)"
            >
              <h3 class="font-semibold text-lg">{{ book.title_lo }}</h3>
              <p v-if="book.title_pali" class="text-sm text-gray-500">
                {{ book.title_pali }}
              </p>
            </div>
          </div>
        </div>

        <!-- Verses Results -->
        <div v-if="results.verses && results.verses.data && results.verses.data.length > 0">
          <h2 class="text-2xl font-bold mb-4">
            ເນື້ອຫາ ({{ results.verses.total }} ຜົນລັບ)
          </h2>
          <div class="bg-white rounded-lg shadow-sm divide-y">
            <div
              v-for="verse in results.verses.data"
              :key="verse.id"
              class="p-4 hover:bg-gray-50"
            >
              <div class="text-sm text-gray-500 mb-2">
                {{ verse.chapter?.book?.title_lo }} - {{ verse.chapter?.title_lo }}
              </div>
              <p class="text-gray-700" v-html="highlightText(verse.content_lo)"></p>
              <p v-if="verse.content_pali" class="text-sm text-gray-500 italic mt-2" v-html="highlightText(verse.content_pali)"></p>
            </div>
          </div>

          <!-- Pagination -->
          <div v-if="results.verses.last_page > 1" class="mt-6 flex justify-center gap-2">
            <button
              v-for="page in results.verses.last_page"
              :key="page"
              @click="changePage(page)"
              :class="[
                'px-4 py-2 rounded',
                page === results.verses.current_page
                  ? 'bg-gold-500 text-white'
                  : 'bg-white text-gray-700 hover:bg-gray-100'
              ]"
            >
              {{ page }}
            </button>
          </div>
        </div>
      </div>

      <!-- No Results -->
      <div v-else-if="searched" class="text-center py-12">
        <p class="text-gray-500 text-lg">ບໍ່ພົບຜົນການຄົ້ນຫາ</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useSearchStore } from '@/stores/search'

const router = useRouter()
const searchStore = useSearchStore()

const searchQuery = ref('')
const results = ref({})
const loading = ref(false)
const searched = ref(false)
const currentPage = ref(1)

const hasResults = computed(() => {
  return (results.value.books && results.value.books.length > 0) ||
         (results.value.verses && results.value.verses.data && results.value.verses.data.length > 0)
})

async function handleSearch() {
  if (!searchQuery.value.trim()) return

  try {
    loading.value = true
    searched.value = true
    const response = await searchStore.search(searchQuery.value, {
      page: currentPage.value
    })
    results.value = response.results
  } catch (error) {
    console.error('Search failed:', error)
  } finally {
    loading.value = false
  }
}

function highlightText(text) {
  if (!searchQuery.value) return text
  const regex = new RegExp(`(${searchQuery.value})`, 'gi')
  return text.replace(regex, '<mark class="bg-yellow-200">$1</mark>')
}

function navigateToBook(id) {
  router.push({ name: 'BookDetail', params: { id } })
}

async function changePage(page) {
  currentPage.value = page
  await handleSearch()
}
</script>
