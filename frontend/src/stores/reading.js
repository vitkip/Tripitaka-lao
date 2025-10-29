import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'

export const useReadingStore = defineStore('reading', () => {
  const currentChapter = ref(null)
  const verses = ref([])
  const currentVerse = ref(0)
  const totalVerses = ref(0)
  const startTime = ref(null)
  const loading = ref(false)

  const progressPercent = computed(() => {
    if (totalVerses.value === 0) return 0
    return Math.round((currentVerse.value / totalVerses.value) * 100)
  })

  const readingTime = computed(() => {
    if (!startTime.value) return 0
    return Math.floor((Date.now() - startTime.value) / 1000 / 60) // minutes
  })

  async function fetchChapter(chapterId) {
    try {
      loading.value = true
      const response = await api.get(`/chapters/${chapterId}/verses`)
      currentChapter.value = response.data.chapter
      verses.value = response.data.verses
      totalVerses.value = verses.value.length
      startTime.value = Date.now()
      return response.data
    } catch (err) {
      console.error('Failed to fetch chapter:', err)
      throw err
    } finally {
      loading.value = false
    }
  }

  async function saveProgress(bookId, data) {
    try {
      const response = await api.post('/reading-history', {
        book_id: bookId,
        chapter_id: currentChapter.value?.id,
        verse_id: verses.value[currentVerse.value]?.id,
        progress_percent: progressPercent.value,
        reading_time: readingTime.value,
        ...data,
      })
      return response.data
    } catch (err) {
      console.error('Failed to save progress:', err)
      throw err
    }
  }

  async function getReadingHistory(bookId) {
    try {
      const response = await api.get(`/reading-history/${bookId}`)
      return response.data
    } catch (err) {
      console.error('Failed to get reading history:', err)
      return null
    }
  }

  function updateCurrentVerse(index) {
    currentVerse.value = index
  }

  function reset() {
    currentChapter.value = null
    verses.value = []
    currentVerse.value = 0
    totalVerses.value = 0
    startTime.value = null
  }

  return {
    currentChapter,
    verses,
    currentVerse,
    totalVerses,
    progressPercent,
    readingTime,
    loading,
    fetchChapter,
    saveProgress,
    getReadingHistory,
    updateCurrentVerse,
    reset,
  }
})
