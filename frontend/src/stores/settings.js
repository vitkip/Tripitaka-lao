import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '@/services/api'
import { useAuthStore } from './auth'

export const useSettingsStore = defineStore('settings', () => {
  const settings = ref({
    font_size: 16,
    font_family: 'Noto Sans Lao',
    theme: 'light',
    auto_bookmark: true,
    show_pali: true,
    notification_enabled: true,
  })
  const loading = ref(false)

  async function fetchSettings() {
    const authStore = useAuthStore()
    if (!authStore.isAuthenticated) {
      loadLocalSettings()
      return
    }

    try {
      loading.value = true
      const response = await api.get('/user/settings')
      settings.value = response.data
      saveToLocalStorage()
    } catch (err) {
      console.error('Failed to fetch settings:', err)
      loadLocalSettings()
    } finally {
      loading.value = false
    }
  }

  async function updateSettings(newSettings) {
    const authStore = useAuthStore()
    settings.value = { ...settings.value, ...newSettings }
    saveToLocalStorage()
    applyTheme()

    if (authStore.isAuthenticated) {
      try {
        const response = await api.put('/user/settings', newSettings)
        settings.value = response.data.settings
        return response.data
      } catch (err) {
        console.error('Failed to update settings:', err)
        throw err
      }
    }
  }

  function loadLocalSettings() {
    const saved = localStorage.getItem('user_settings')
    if (saved) {
      settings.value = { ...settings.value, ...JSON.parse(saved) }
    }
    applyTheme()
  }

  function saveToLocalStorage() {
    localStorage.setItem('user_settings', JSON.stringify(settings.value))
  }

  function applyTheme() {
    document.documentElement.setAttribute('data-theme', settings.value.theme)
    document.body.classList.remove('theme-light', 'theme-dark', 'theme-sepia')
    document.body.classList.add(`theme-${settings.value.theme}`)
  }

  function increaseFontSize() {
    if (settings.value.font_size < 24) {
      updateSettings({ font_size: settings.value.font_size + 1 })
    }
  }

  function decreaseFontSize() {
    if (settings.value.font_size > 14) {
      updateSettings({ font_size: settings.value.font_size - 1 })
    }
  }

  function toggleTheme() {
    const themes = ['light', 'dark', 'sepia']
    const currentIndex = themes.indexOf(settings.value.theme)
    const nextTheme = themes[(currentIndex + 1) % themes.length]
    updateSettings({ theme: nextTheme })
  }

  function init() {
    loadLocalSettings()
  }

  return {
    settings,
    loading,
    fetchSettings,
    updateSettings,
    increaseFontSize,
    decreaseFontSize,
    toggleTheme,
    init,
  }
})
