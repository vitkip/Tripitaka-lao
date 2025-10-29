<template>
  <footer class="bg-gray-900 text-gray-300 mt-auto">
    <div class="container mx-auto px-4 py-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
          <h3 class="text-xl font-bold text-white mb-4">ພຣະໄຕຣປິດົກ</h3>
          <p class="text-sm">
            ລະບົບເວັບແອັບພລິເຄຊັນສຳລັບອ່ານພຣະໄຕຣປິດົກ
            ທີ່ທັນສະໄໝ ແລະ ໃຊ້ງານງ່າຍ
          </p>
        </div>

        <div>
          <h4 class="font-semibold text-white mb-4">ລິ້ງທີ່ເປັນປະໂຫຍດ</h4>
          <ul class="space-y-2 text-sm">
            <li><RouterLink to="/browse" class="hover:text-white">ເລືອກອ່ານ</RouterLink></li>
            <li><RouterLink to="/search" class="hover:text-white">ຄົ້ນຫາ</RouterLink></li>
            <li><RouterLink to="/dictionary" class="hover:text-white">ພົດຈະນານຸກົມ</RouterLink></li>
          </ul>
        </div>

        <div>
          <h4 class="font-semibold text-white mb-4">ຕິດຕໍ່ພວກເຮົາ</h4>
          <p class="text-sm">
            Email: info@tripitaka.la<br>
            Tel: +856 20 xxxx xxxx
          </p>
        </div>
      </div>

      <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
        <p>&copy; {{ new Date().getFullYear() }} Tripitaka Reading App. All rights reserved.</p>
      </div>
    </div>
  </footer>
</template>
