<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h2 class="text-center text-3xl font-bold text-gray-900">
          ລົງທະບຽນ
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          ສ້າງບັນຊີໃໝ່
        </p>
      </div>

      <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
        <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
          {{ error }}
        </div>

        <div class="space-y-4">
          <div>
            <label for="username" class="block text-sm font-medium text-gray-700">
              ຊື່ຜູ້ໃຊ້
            </label>
            <input
              id="username"
              v-model="form.username"
              type="text"
              required
              class="input mt-1"
              placeholder="username"
            />
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
              Email
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="input mt-1"
              placeholder="example@email.com"
            />
          </div>

          <div>
            <label for="full_name" class="block text-sm font-medium text-gray-700">
              ຊື່ເຕັມ
            </label>
            <input
              id="full_name"
              v-model="form.full_name"
              type="text"
              class="input mt-1"
              placeholder="ຊື່ ແລະ ນາມສະກຸນ"
            />
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
              ລະຫັດຜ່ານ
            </label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              required
              minlength="6"
              class="input mt-1"
              placeholder="••••••••"
            />
            <p class="mt-1 text-xs text-gray-500">ຕ້ອງມີຢ່າງໜ້ອຍ 6 ຕົວອັກສອນ</p>
          </div>
        </div>

        <div>
          <button
            type="submit"
            :disabled="loading"
            class="w-full btn btn-primary"
          >
            {{ loading ? 'ກຳລັງລົງທະບຽນ...' : 'ລົງທະບຽນ' }}
          </button>
        </div>

        <div class="text-center">
          <RouterLink to="/login" class="text-gold-600 hover:text-gold-700">
            ມີບັນຊີແລ້ວ? ເຂົ້າສູ່ລະບົບ
          </RouterLink>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const form = reactive({
  username: '',
  email: '',
  full_name: '',
  password: '',
})

const loading = ref(false)
const error = ref(null)

async function handleRegister() {
  try {
    loading.value = true
    error.value = null
    await authStore.register(form)
    router.push('/dashboard')
  } catch (err) {
    error.value = err.response?.data?.message || 'ລົງທະບຽນບໍ່ສຳເລັດ'
  } finally {
    loading.value = false
  }
}
</script>
