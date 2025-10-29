import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'

export const useBookmarksStore = defineStore('bookmarks', () => {
  const bookmarks = ref([])
  const loading = ref(false)

  async function fetchBookmarks() {
    try {
      loading.value = true
      const response = await api.get('/bookmarks')
      bookmarks.value = response.data
      return response.data
    } catch (err) {
      console.error('Failed to fetch bookmarks:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  async function addBookmark(data) {
    try {
      const response = await api.post('/bookmarks', data)
      bookmarks.value.unshift(response.data.bookmark)
      return response.data
    } catch (err) {
      console.error('Failed to add bookmark:', err)
      throw err
    }
  }

  async function updateBookmark(id, data) {
    try {
      const response = await api.put(`/bookmarks/${id}`, data)
      const index = bookmarks.value.findIndex(b => b.id === id)
      if (index !== -1) {
        bookmarks.value[index] = response.data.bookmark
      }
      return response.data
    } catch (err) {
      console.error('Failed to update bookmark:', err)
      throw err
    }
  }

  async function deleteBookmark(id) {
    try {
      await api.delete(`/bookmarks/${id}`)
      bookmarks.value = bookmarks.value.filter(b => b.id !== id)
    } catch (err) {
      console.error('Failed to delete bookmark:', err)
      throw err
    }
  }

  function isBookmarked(bookId, chapterId = null, verseId = null) {
    return bookmarks.value.some(b => {
      if (verseId) return b.verse_id === verseId
      if (chapterId) return b.chapter_id === chapterId && !b.verse_id
      return b.book_id === bookId && !b.chapter_id && !b.verse_id
    })
  }

  return {
    bookmarks,
    loading,
    fetchBookmarks,
    addBookmark,
    updateBookmark,
    deleteBookmark,
    isBookmarked,
  }
})
