<template>
  <header class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-200">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between h-16">
        <!-- Logo -->
        <RouterLink to="/" class="flex items-center space-x-2">
          <div class="text-2xl font-bold text-gold-600">ພຣະໄຕຣປິດົກ</div>
        </RouterLink>

        <!-- Navigation -->
        <nav class="hidden md:flex items-center space-x-6">
          <RouterLink to="/" class="nav-link">ໜ້າຫຼັກ</RouterLink>
          <RouterLink to="/browse" class="nav-link">ເລືອກອ່ານ</RouterLink>
          <RouterLink to="/search" class="nav-link">ຄົ້ນຫາ</RouterLink>
          <RouterLink to="/dictionary" class="nav-link">ພົດຈະນານຸກົມ</RouterLink>
        </nav>

        <!-- User Menu -->
        <div class="flex items-center space-x-4">
          <template v-if="isAuthenticated">
            <RouterLink to="/dashboard" class="btn btn-outline">
              Dashboard
            </RouterLink>
            <button @click="handleLogout" class="btn btn-secondary">
              ອອກຈາກລະບົບ
            </button>
          </template>
          <template v-else>
            <RouterLink to="/login" class="btn btn-outline">
              ເຂົ້າສູ່ລະບົບ
            </RouterLink>
            <RouterLink to="/register" class="btn btn-primary">
              ລົງທະບຽນ
            </RouterLink>
          </template>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const isAuthenticated = computed(() => authStore.isAuthenticated)

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
.nav-link {
  @apply text-gray-700 hover:text-gold-600 font-medium transition-colors;
}

.nav-link.router-link-active {
  @apply text-gold-600;
}
</style>
