<template>
  <div class="home">
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-gold-50 to-gold-100 py-20">
      <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">
          ພຣະໄຕຣປິດົກ
        </h1>
        <p class="text-xl text-gray-700 mb-8 max-w-2xl mx-auto">
          ສຳຫຼວດພຣະທຳຂອງພຣະພຸດທະເຈົ້າ ດ້ວຍລະບົບທີ່ທັນສະໄໝ
          ອ່ານງ່າຍ ແລະ ມີຟີເຈີຄົບຄອບ
        </p>
        <div class="flex justify-center space-x-4">
          <RouterLink to="/browse" class="btn btn-primary btn-lg">
            ເລີ່ມອ່ານ
          </RouterLink>
          <RouterLink to="/search" class="btn btn-outline btn-lg">
            ຄົ້ນຫາ
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- Pitaka Categories -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">ປິດົກທັງ 3</h2>

        <div v-if="loading" class="flex justify-center">
          <div class="spinner"></div>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div
            v-for="pitaka in pitakas"
            :key="pitaka.id"
            class="card p-6 cursor-pointer hover:shadow-xl transition-shadow"
            @click="navigateToPitaka(pitaka.id)"
          >
            <h3 class="text-2xl font-bold text-gold-600 mb-2">
              {{ pitaka.name_lo }}
            </h3>
            <p class="text-gray-500 text-sm mb-4">{{ pitaka.name_pali }}</p>
            <p class="text-gray-700">{{ pitaka.description }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Popular Books -->
    <section class="py-16 bg-gray-50">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">ໜັງສືຍອດນິຍົມ</h2>

        <div v-if="loadingBooks" class="flex justify-center">
          <div class="spinner"></div>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
          <div
            v-for="book in popularBooks"
            :key="book.id"
            class="card cursor-pointer"
            @click="navigateToBook(book.id)"
          >
            <div class="aspect-[3/4] bg-gradient-to-br from-gold-100 to-gold-200 flex items-center justify-center">
              <div class="text-6xl">📖</div>
            </div>
            <div class="p-4">
              <h3 class="font-semibold text-lg line-clamp-2 mb-1">
                {{ book.title_lo }}
              </h3>
              <p v-if="book.title_pali" class="text-sm text-gray-500 line-clamp-1">
                {{ book.title_pali }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section class="py-16 bg-white">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">ຟີເຈີເດັ່ນ</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="text-center">
            <div class="text-5xl mb-4">🔖</div>
            <h3 class="text-xl font-semibold mb-2">ບຸກມາກ</h3>
            <p class="text-gray-600">ບັນທຶກຕຳແໜ່ງການອ່ານຂອງທ່ານ</p>
          </div>

          <div class="text-center">
            <div class="text-5xl mb-4">📊</div>
            <h3 class="text-xl font-semibold mb-2">ຕິດຕາມຄວາມຄືບໜ້າ</h3>
            <p class="text-gray-600">ເບິ່ງສະຖິຕິການອ່ານຂອງທ່ານ</p>
          </div>

          <div class="text-center">
            <div class="text-5xl mb-4">🔍</div>
            <h3 class="text-xl font-semibold mb-2">ຄົ້ນຫາ</h3>
            <p class="text-gray-600">ຄົ້ນຫາພຣະທຳທີ່ທ່ານຕ້ອງການ</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useBooksStore } from '@/stores/books'

const router = useRouter()
const booksStore = useBooksStore()

const pitakas = ref([])
const popularBooks = ref([])
const loading = ref(false)
const loadingBooks = ref(false)

onMounted(async () => {
  await Promise.all([
    fetchPitakas(),
    fetchPopularBooks()
  ])
})

async function fetchPitakas() {
  try {
    loading.value = true
    pitakas.value = await booksStore.fetchPitakas()
  } catch (error) {
    console.error('Failed to fetch pitakas:', error)
  } finally {
    loading.value = false
  }
}

async function fetchPopularBooks() {
  try {
    loadingBooks.value = true
    popularBooks.value = await booksStore.fetchPopularBooks(8)
  } catch (error) {
    console.error('Failed to fetch popular books:', error)
  } finally {
    loadingBooks.value = false
  }
}

function navigateToPitaka(id) {
  router.push({ name: 'Browse', query: { pitaka: id } })
}

function navigateToBook(id) {
  router.push({ name: 'BookDetail', params: { id } })
}
</script>

<style scoped>
.btn-lg {
  @apply px-6 py-3 text-lg;
}
</style>
