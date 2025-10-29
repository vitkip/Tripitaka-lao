import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import './assets/css/main.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

// Initialize stores
import { useAuthStore } from './stores/auth'
import { useSettingsStore } from './stores/settings'
import { useSearchStore } from './stores/search'

const authStore = useAuthStore()
const settingsStore = useSettingsStore()
const searchStore = useSearchStore()

authStore.init()
settingsStore.init()
searchStore.loadHistory()

app.mount('#app')
