<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import DashboardSub from './DashboardSub.vue';
import { VueGoodTable } from 'vue-good-table-next';
import 'vue-good-table-next/dist/vue-good-table-next.css';

const props = defineProps({
  surat: Array,
  kategori: Array,
});

// State
const showModal = ref(false);
const selectedFile = ref(null);
const removeExistingFile = ref(false);

// Form
const form = ref({
  id: null,
  nomor_surat: '',
  tanggal_surat: '',
  tujuan_surat: '',
  perihal: '',
  deskripsi: '',
  kategori_id: '',
});

// Reset form
const resetForm = () => {
  form.value = {
    id: null,
    nomor_surat: '',
    tanggal_surat: '',
    tujuan_surat: '',
    perihal: '',
    deskripsi: '',
    kategori_id: '',
  };
  selectedFile.value = null;
  removeExistingFile.value = false;
  showModal.value = false;
};

// Edit
const editData = (item) => {
  form.value = {
    id: item.id,
    nomor_surat: item.nomor_surat,
    tanggal_surat: item.tanggal_surat,
    tujuan_surat: item.tujuan_surat,
    perihal: item.perihal,
    deskripsi: item.deskripsi,
    kategori_id: item.kategori_id || '',
  };
  selectedFile.value = null;
  removeExistingFile.value = false;
  showModal.value = true;
};

// Upload file
const handleFileUpload = (e) => {
  selectedFile.value = e.target.files[0];
  removeExistingFile.value = false;
};

// Submit (Tambah/Update)
const submitForm = () => {
  const data = new FormData();
  data.append('nomor_surat', form.value.nomor_surat);
  data.append('tanggal_surat', form.value.tanggal_surat);
  data.append('tujuan_surat', form.value.tujuan_surat);
  data.append('perihal', form.value.perihal);
  data.append('deskripsi', form.value.deskripsi || '');
  data.append('kategori_id', form.value.kategori_id || '');

  if (selectedFile.value) data.append('file_surat', selectedFile.value);
  if (removeExistingFile.value) data.append('remove_file', '1');

  if (form.value.id) {
    data.append('_method', 'PUT');
    router.post(`/surat-keluar/${form.value.id}`, data, { forceFormData: true });
  } else {
    router.post('/surat-keluar', data, { forceFormData: true });
  }

  resetForm();
};

// Hapus
const deleteData = (id) => {
  if (confirm('Yakin hapus surat ini?')) {
    router.delete(`/surat-keluar/${id}`);
  }
};

// Search & Filter
const searchTerm = ref('');
const selectedKategori = ref('');

const columns = [
  { label: '#', field: 'no', type: 'number', width: '60px' },
  { label: 'Nomor Surat', field: 'nomor_surat' },
  { label: 'Tanggal', field: 'tanggal_surat' },
  { label: 'Tujuan', field: 'tujuan_surat' },
  { label: 'Perihal', field: 'perihal' },
  { label: 'Kategori', field: 'kategori_nama' },
  { label: 'File', field: 'file_surat' },
  { label: 'Aksi', field: 'aksi', sortable: false },
];

const rows = computed(() => {
  return props.surat
    .map((item, i) => ({
      no: i + 1,
      ...item,
      kategori_nama: item.kategori?.nama_kategori || '-',
    }))
    .filter((row) => {
      const matchesSearch =
        !searchTerm.value ||
        Object.values(row)
          .filter((v) => typeof v === 'string' || typeof v === 'number')
          .some((val) =>
            String(val).toLowerCase().includes(searchTerm.value.toLowerCase())
          );
      const matchesKategori =
        !selectedKategori.value || row.kategori_id == selectedKategori.value;
      return matchesSearch && matchesKategori;
    });
});
</script>

<template>
  <DashboardSub>
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start mb-4 gap-4">
      <div>
        <h2 class="text-2xl font-bold">Surat Keluar</h2>
        <p class="text-sm text-gray-500">Kelola surat keluar, upload file, edit, dan hapus.</p>
      </div>
      <button @click="showModal = true"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        <i class="fas fa-plus"></i> Tambah Surat
      </button>
    </div>

    <!-- Filter -->
    <div class="flex flex-col md:flex-row gap-4 mb-4">
      <input v-model="searchTerm" type="text" placeholder="Cari surat..." class="border p-2 rounded flex-1" />
      <select v-model="selectedKategori" class="border p-2 rounded">
        <option value="">Semua Kategori</option>
        <option v-for="k in props.kategori" :key="k.id" :value="k.id">{{ k.nama_kategori }}</option>
      </select>
    </div>

    <!-- Tabel -->
    <vue-good-table
      :columns="columns"
      :rows="rows"
      :paginate="true"
      :pagination-options="{ enabled: true, perPage: 5 }"
      style-class="vgt-table striped bordered"
    >
      <template #table-row="props">
        <!-- Aksi -->
        <template v-if="props.column.field === 'aksi'">
          <div class="flex gap-2">
            <button @click="editData(props.row)" class="text-blue-600 hover:underline flex items-center gap-1">
              <i class="fas fa-pen"></i> Edit
            </button>
            <button @click="deleteData(props.row.id)" class="text-red-600 hover:underline flex items-center gap-1">
              <i class="fas fa-trash-alt"></i> Hapus
            </button>
          </div>
        </template>

        <!-- File -->
        <template v-else-if="props.column.field === 'file_surat'">
          <div>
            <a
              v-if="props.row.file_surat"
              :href="`/surat-keluar/${props.row.id}/download`"
              class="text-blue-600 hover:underline"
              target="_blank"
              download
            >
              Unduh
            </a>
            <span v-else class="text-gray-400 italic text-xs">Tidak ada</span>
          </div>
        </template>

        <!-- Kolom lainnya -->
        <template v-else>
          <span>{{ props.formattedRow[props.column.field] }}</span>
        </template>
      </template>
    </vue-good-table>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white w-full max-w-2xl max-h-screen overflow-y-auto rounded-lg shadow-xl">
        <!-- Header Modal -->
        <div class="flex items-center justify-between px-5 py-3 border-b bg-gray-50">
          <h3 class="text-lg font-medium text-gray-800 flex items-center gap-2">
            <i class="fas" :class="form.id ? 'fa-pen text-blue-500' : 'fa-plus text-green-500'"></i>
            {{ form.id ? 'Edit Surat' : 'Tambah Surat' }}
          </h3>
          <button @click="resetForm" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <!-- Body Modal -->
        <div class="p-5 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Nomor Surat -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat*</label>
              <input v-model="form.nomor_surat" placeholder="Nomor surat"
                class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200 focus:border-blue-400" required />
            </div>

            <!-- Tanggal -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Surat*</label>
              <input type="date" v-model="form.tanggal_surat"
                class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200 focus:border-blue-400" required />
            </div>

            <!-- Tujuan Surat -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Tujuan Surat*</label>
              <input v-model="form.tujuan_surat" placeholder="Tujuan surat"
                class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200 focus:border-blue-400" required />
            </div>

            <!-- Perihal -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Perihal*</label>
              <input v-model="form.perihal" placeholder="Perihal surat"
                class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200 focus:border-blue-400" required />
            </div>

            <!-- Kategori -->
            <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
    <select v-model="form.kategori_id"
      class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200 focus:border-blue-400">
      <option value="">-- Pilih Kategori --</option>
      <option v-for="k in props.kategori" :key="k.id" :value="k.id">{{ k.nama_kategori }}</option>
    </select>
  </div>

  <!-- File Upload -->
  <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">File Surat</label>
    <input type="file" @change="handleFileUpload"
      class="block w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100" />

    <!-- File Existing -->
    <div v-if="form.id && props.surat.find(s => s.id === form.id)?.file_surat"
      class="mt-2 flex items-center justify-between">
      <div class="flex items-center text-sm text-gray-600">
        <i class="fas fa-file-pdf text-red-500 mr-1.5"></i>
        <a :href="`/storage/${props.surat.find(s => s.id === form.id)?.file_surat}`" target="_blank"
          class="text-blue-600 hover:underline">
          File saat ini
        </a>
      </div>
      <label class="flex items-center space-x-1.5 text-sm text-gray-600">
        <input type="checkbox" v-model="removeExistingFile"
          class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-400" />
        <span>Hapus</span>
      </label>
    </div>
    <div v-else class="text-sm text-gray-500 italic mt-1">
      Belum ada file
    </div>
  </div>
          </div>

          <!-- Deskripsi -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (opsional)</label>
            <textarea v-model="form.deskripsi" placeholder="Deskripsi surat" rows="2"
              class="w-full px-3 py-2 border rounded focus:ring focus:ring-blue-200 focus:border-blue-400"></textarea>
          </div>

             
        </div>

        <!-- Footer Modal -->
        <div class="flex justify-end space-x-2 px-5 py-3 border-t bg-gray-50">
          <button @click="resetForm"
            class="px-4 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">
            Batal
          </button>
          <button @click="submitForm"
            class="px-4 py-1.5 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700 flex items-center gap-1.5">
            <i class="fas fa-save text-xs"></i>
            {{ form.id ? 'Update' : 'Simpan' }}
          </button>
        </div>
      </div>
    </div>
  </DashboardSub>
</template>

<style scoped>
input[type="file"]::file-selector-button {
  transition: all 0.15s ease;
}
</style>
