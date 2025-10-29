<template>
  <div id="app" :class="`theme-${theme}`">
    <AppHeader v-if="!isReadingPage" />
    <main class="min-h-screen">
      <RouterView />
    </main>
    <AppFooter v-if="!isReadingPage" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { useSettingsStore } from '@/stores/settings'
import AppHeader from '@/components/layout/AppHeader.vue'
import AppFooter from '@/components/layout/AppFooter.vue'

const route = useRoute()
const settingsStore = useSettingsStore()

const theme = computed(() => settingsStore.settings.theme)
const isReadingPage = computed(() => route.name === 'Reading')
</script>

<style scoped>
#app {
  min-height: 100vh;
  transition: background-color 0.3s, color 0.3s;
}
</style>
