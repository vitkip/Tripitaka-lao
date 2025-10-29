<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
      <h1 class="text-3xl font-bold mb-8">ໂປຣໄຟລ໌</h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- User Info -->
        <div class="bg-white rounded-lg shadow-sm p-6">
          <h2 class="text-xl font-bold mb-4">ຂໍ້ມູນສ່ວນຕົວ</h2>

          <form @submit.prevent="updateProfile" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">
                ຊື່ຜູ້ໃຊ້
              </label>
              <input
                v-model="user.username"
                type="text"
                class="input mt-1"
                disabled
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">
                Email
              </label>
              <input
                v-model="user.email"
                type="email"
                class="input mt-1"
                disabled
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">
                ຊື່ເຕັມ
              </label>
              <input
                v-model="profileForm.full_name"
                type="text"
                class="input mt-1"
              />
            </div>

            <button type="submit" class="btn btn-primary w-full">
              ບັນທຶກການປ່ຽນແປງ
            </button>
          </form>
        </div>

        <!-- Settings -->
        <div class="bg-white rounded-lg shadow-sm p-6">
          <h2 class="text-xl font-bold mb-4">ການຕັ້ງຄ່າ</h2>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                ຂະໜາດຟອນ: {{ settings.font_size }}px
              </label>
              <input
                v-model="settings.font_size"
                type="range"
                min="14"
                max="24"
                class="w-full"
                @change="updateSettings"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                ຟອນທີ່ໃຊ້
              </label>
              <select v-model="settings.font_family" class="input" @change="updateSettings">
                <option>Noto Sans Lao</option>
                <option>Phetsarath</option>
                <option>Saysettha</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                ສີ Theme
              </label>
              <select v-model="settings.theme" class="input" @change="updateSettings">
                <option value="light">ສະຫວ່າງ</option>
                <option value="dark">ມືດ</option>
                <option value="sepia">ເຊເປຍ</option>
              </select>
            </div>

            <div class="flex items-center justify-between">
              <label class="text-sm font-medium text-gray-700">
                ສະແດງພາສາບາລີ
              </label>
              <input
                v-model="settings.show_pali"
                type="checkbox"
                class="w-4 h-4"
                @change="updateSettings"
              />
            </div>

            <div class="flex items-center justify-between">
              <label class="text-sm font-medium text-gray-700">
                ບັນທຶກອັດຕະໂນມັດ
              </label>
              <input
                v-model="settings.auto_bookmark"
                type="checkbox"
                class="w-4 h-4"
                @change="updateSettings"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useSettingsStore } from '@/stores/settings'

const authStore = useAuthStore()
const settingsStore = useSettingsStore()

const user = ref(authStore.user)
const settings = reactive({ ...settingsStore.settings })

const profileForm = reactive({
  full_name: user.value?.full_name || '',
})

onMounted(() => {
  Object.assign(settings, settingsStore.settings)
})

async function updateProfile() {
  try {
    await authStore.updateProfile(profileForm)
    alert('ອັບເດດໂປຣໄຟລ໌ສຳເລັດ')
  } catch (error) {
    console.error('Failed to update profile:', error)
    alert('ອັບເດດບໍ່ສຳເລັດ')
  }
}

async function updateSettings() {
  try {
    await settingsStore.updateSettings(settings)
  } catch (error) {
    console.error('Failed to update settings:', error)
  }
}
</script>
