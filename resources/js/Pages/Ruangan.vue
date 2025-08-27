<script setup>
import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import DashboardSub from './DashboardSub.vue'

// Import Font Awesome icons
import { faPenToSquare, faTrash } from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

const props = defineProps({
  ruangans: Array
})

const form = useForm({
  id: null,
  nama_ruangan: ''
})

const isEdit = ref(false)
const notification = ref('')
const showNotification = ref(false)

function showMessage(msg) {
  notification.value = msg
  showNotification.value = true
  setTimeout(() => (showNotification.value = false), 3000)
}

function addRuangan() {
  form.post(route('ruangan.store'), {
    preserveScroll: true,
    onSuccess: () => {
      showMessage('Ruangan berhasil ditambahkan!')
      form.reset()
      router.reload({ only: ['ruangans'] })
    },
    onError: () => {
      showMessage('Gagal menambahkan ruangan: ' + (form.errors.nama_ruangan || 'Error tidak diketahui'))
    }
  })
}

function editRuangan(ruangan) {
  form.id = ruangan.id
  form.nama_ruangan = ruangan.nama_ruangan
  isEdit.value = true
}

function updateRuangan() {
  form.put(route('ruangan.update', form.id), {
    preserveScroll: true,
    onSuccess: () => {
      showMessage('Ruangan berhasil diperbarui!')
      resetForm()
      router.reload({ only: ['ruangans'] })
    },
    onError: () => {
      showMessage('Gagal memperbarui ruangan: ' + (form.errors.nama_ruangan || 'Error tidak diketahui'))
    }
  })
}

function deleteRuangan(id) {
  if (confirm('Apakah Anda yakin ingin menghapus ruangan ini?')) {
    router.delete(route('ruangan.destroy', id), {
      preserveScroll: true,
      onSuccess: () => {
        showMessage('Ruangan berhasil dihapus!')
        router.reload({ only: ['ruangans'] })
      },
      onError: () => {
        showMessage('Gagal menghapus ruangan')
      }
    })
  }
}

function resetForm() {
  form.reset()
  isEdit.value = false
}
</script>

<template>
  <DashboardSub>
    <h1 class="text-2xl font-bold mb-4 text-black-700">Daftar Ruangan</h1>

    <!-- Notifikasi -->
    <div v-if="showNotification" class="mb-4 px-4 py-2 bg-green-100 border border-green-400 text-green-700 rounded">
      {{ notification }}
    </div>

    <!-- Form -->
    <div class="bg-white rounded shadow p-6 mb-6">
      <form @submit.prevent="isEdit ? updateRuangan() : addRuangan()" class="flex flex-col sm:flex-row gap-4">
        <input
          v-model="form.nama_ruangan"
          type="text"
          placeholder="Masukkan Nama Ruangan"
          class="border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-300 flex-1"
          required
          :disabled="form.processing"
        />
        <div class="flex gap-2">
          <button 
            type="submit" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded disabled:opacity-50"
            :disabled="form.processing"
          >
            <span v-if="form.processing">Memproses...</span>
            <span v-else>{{ isEdit ? 'Update' : 'Tambah' }}</span>
          </button>
          <button 
            v-if="isEdit" 
            type="button" 
            @click="resetForm" 
            class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded"
            :disabled="form.processing"
          >
            Batal
          </button>
        </div>
      </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded shadow p-6 overflow-auto">
      <table class="min-w-full table-auto border-collapse">
        <thead>
          <tr class="bg-gray-100 text-left">
            <th class="border-b px-4 py-2">ID</th>
            <th class="border-b px-4 py-2">Nama Ruangan</th>
            <th class="border-b px-4 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="ruangan in ruangans" :key="ruangan.id" class="hover:bg-gray-50">
            <td class="border-b px-4 py-2">{{ ruangan.id }}</td>
            <td class="border-b px-4 py-2">{{ ruangan.nama_ruangan }}</td>
            <td class="border-b px-4 py-2 flex gap-2">
              <button 
                @click="editRuangan(ruangan)" 
                class="bg-green-500 hover:bg-green-600 text-green px-3 py-1 rounded flex items-center gap-1"
                :disabled="form.processing"
              >
                <FontAwesomeIcon :icon="faPenToSquare" />
                Edit
              </button>
              <button 
                @click="deleteRuangan(ruangan.id)" 
                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded flex items-center gap-1"
                :disabled="form.processing"
              >
                <FontAwesomeIcon :icon="faTrash" />
                Hapus
              </button>
            </td>
          </tr>
          <tr v-if="ruangans.length === 0">
            <td colspan="3" class="px-4 py-2 text-center text-gray-500">Tidak ada data ruangan</td>
          </tr>
        </tbody>
      </table>
    </div>
  </DashboardSub>
</template>