import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

export const useSearchStore = defineStore('search', () => {
  const results = ref({ books: [], verses: [] })
  const searchHistory = ref([])
  const loading = ref(false)

  async function search(query, filters = {}) {
    try {
      loading.value = true
      const response = await api.get('/search', {
        params: { q: query, ...filters }
      })
      results.value = response.data.results
      addToHistory(query)
      return response.data
    } catch (err) {
      console.error('Search failed:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  async function getSuggestions(query) {
    if (query.length < 2) return []
    try {
      const response = await api.get('/search/suggestions', {
        params: { q: query }
      })
      return response.data
    } catch (err) {
      console.error('Failed to get suggestions:', err)
      return []
    }
  }

  function addToHistory(query) {
    if (!searchHistory.value.includes(query)) {
      searchHistory.value.unshift(query)
      if (searchHistory.value.length > 10) {
        searchHistory.value.pop()
      }
      localStorage.setItem('search_history', JSON.stringify(searchHistory.value))
    }
  }

  function loadHistory() {
    const saved = localStorage.getItem('search_history')
    if (saved) {
      searchHistory.value = JSON.parse(saved)
    }
  }

  function clearHistory() {
    searchHistory.value = []
    localStorage.removeItem('search_history')
  }

  return {
    results,
    searchHistory,
    loading,
    search,
    getSuggestions,
    addToHistory,
    loadHistory,
    clearHistory,
  }
})
