<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
      <h1 class="text-3xl font-bold mb-8">ພົດຈະນານຸກົມບາລີ-ລາວ</h1>

      <!-- Search -->
      <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="flex gap-4">
          <input
            v-model="searchQuery"
            type="text"
            class="input flex-1"
            placeholder="ຄົ້ນຫາຄຳສັບບາລີ..."
            @keyup.enter="handleSearch"
            @input="debounceSearch"
          />
          <button
            @click="handleSearch"
            :disabled="loading"
            class="btn btn-primary"
          >
            🔍 ຄົ້ນຫາ
          </button>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <div class="spinner"></div>
      </div>

      <!-- Results -->
      <div v-else-if="results.length > 0" class="space-y-4">
        <div
          v-for="word in results"
          :key="word.id"
          class="bg-white rounded-lg shadow-sm p-6"
        >
          <h2 class="text-2xl font-bold text-gold-600 mb-2">
            {{ word.pali_word }}
          </h2>

          <div v-if="word.pronunciation" class="text-sm text-gray-500 mb-4">
            ການອອກສຽງ: {{ word.pronunciation }}
          </div>

          <div class="space-y-3">
            <div v-if="word.lao_meaning">
              <h3 class="font-semibold text-gray-700">ຄວາມໝາຍພາສາລາວ:</h3>
              <p class="text-gray-600">{{ word.lao_meaning }}</p>
            </div>

            <div v-if="word.english_meaning">
              <h3 class="font-semibold text-gray-700">ຄວາມໝາຍພາສາອັງກິດ:</h3>
              <p class="text-gray-600">{{ word.english_meaning }}</p>
            </div>

            <div v-if="word.example">
              <h3 class="font-semibold text-gray-700">ຕົວຢ່າງ:</h3>
              <p class="text-gray-600 italic">{{ word.example }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- No Results -->
      <div v-else-if="searched" class="text-center py-12">
        <p class="text-gray-500 text-lg">ບໍ່ພົບຄຳສັບນີ້ໃນພົດຈະນານຸກົມ</p>
      </div>

      <!-- Popular Words -->
      <div v-else class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-bold mb-4">ຄຳສັບທີ່ຄົ້ນຫາເລື້ອຍ</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
          <button
            v-for="word in popularWords"
            :key="word"
            @click="searchQuery = word; handleSearch()"
            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-left"
          >
            {{ word }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import api from '@/services/api'

const searchQuery = ref('')
const results = ref([])
const loading = ref(false)
const searched = ref(false)

const popularWords = ['Buddha', 'Dhamma', 'Sangha', 'Nibbana', 'Sutta', 'Vinaya']

let searchTimeout = null

async function handleSearch() {
  if (!searchQuery.value.trim()) return

  try {
    loading.value = true
    searched.value = true
    const response = await api.get('/dictionary', {
      params: { word: searchQuery.value }
    })
    results.value = response.data
  } catch (error) {
    console.error('Search failed:', error)
    results.value = []
  } finally {
    loading.value = false
  }
}

function debounceSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    if (searchQuery.value.length >= 2) {
      handleSearch()
    }
  }, 500)
}
</script>
