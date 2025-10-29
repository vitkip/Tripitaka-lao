<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ຜູ້ໃຊ້ທັງໝົດ</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">0</p>
            </div>
            <div class="text-5xl">👥</div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ໜັງສືທັງໝົດ</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">0</p>
            </div>
            <div class="text-5xl">📚</div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ຄຳຄິດເຫັນລໍຖ້າອະນຸມັດ</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">0</p>
            </div>
            <div class="text-5xl">💬</div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600">ການອ່ານມື້ນີ້</p>
              <p class="text-3xl font-bold text-gold-600 mt-2">0</p>
            </div>
            <div class="text-5xl">📖</div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Pending Comments -->
        <div class="card p-6">
          <h2 class="text-xl font-bold mb-4">ຄຳຄິດເຫັນລໍຖ້າອະນຸມັດ</h2>
          <div class="text-center py-8 text-gray-500">
            ຍັງບໍ່ມີຄຳຄິດເຫັນລໍຖ້າອະນຸມັດ
          </div>
        </div>

        <!-- Recent Users -->
        <div class="card p-6">
          <h2 class="text-xl font-bold mb-4">ຜູ້ໃຊ້ໃໝ່</h2>
          <div class="text-center py-8 text-gray-500">
            ຍັງບໍ່ມີຂໍ້ມູນ
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const stats = ref({
  total_users: 0,
  total_books: 0,
  pending_comments: 0,
  today_readings: 0,
})

onMounted(() => {
  // Fetch admin stats
  // TODO: Implement API calls
})
</script>
