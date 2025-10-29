import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

export const useBooksStore = defineStore('books', () => {
  const books = ref([])
  const currentBook = ref(null)
  const pitakas = ref([])
  const collections = ref([])
  const loading = ref(false)
  const error = ref(null)

  async function fetchBooks(params = {}) {
    try {
      loading.value = true
      error.value = null
      const response = await api.get('/books', { params })
      books.value = response.data.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch books'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function fetchBook(id) {
    try {
      loading.value = true
      error.value = null
      const response = await api.get(`/books/${id}`)
      currentBook.value = response.data
      return response.data
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch book'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function fetchPopularBooks(limit = 10) {
    try {
      const response = await api.get('/books/popular', { params: { limit } })
      return response.data
    } catch (err) {
      console.error('Failed to fetch popular books:', err)
      return []
    }
  }

  async function fetchRecentBooks(limit = 10) {
    try {
      const response = await api.get('/books/recent', { params: { limit } })
      return response.data
    } catch (err) {
      console.error('Failed to fetch recent books:', err)
      return []
    }
  }

  async function fetchPitakas() {
    try {
      const response = await api.get('/pitakas')
      pitakas.value = response.data
      return response.data
    } catch (err) {
      console.error('Failed to fetch pitakas:', err)
      throw err
    }
  }

  async function fetchCollections() {
    try {
      const response = await api.get('/collections')
      collections.value = response.data
      return response.data
    } catch (err) {
      console.error('Failed to fetch collections:', err)
      throw err
    }
  }

  return {
    books,
    currentBook,
    pitakas,
    collections,
    loading,
    error,
    fetchBooks,
    fetchBook,
    fetchPopularBooks,
    fetchRecentBooks,
    fetchPitakas,
    fetchCollections,
  }
})
