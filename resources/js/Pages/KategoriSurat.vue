<script setup>
import DashboardSub from './DashboardSub.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { VueGoodTable } from 'vue-good-table-next';
import 'vue-good-table-next/dist/vue-good-table-next.css';

const props = defineProps({
  kategori: Array,
});

// State Modal & Form
const showModal = ref(false);
const form = ref({
  id: null,
  nama_kategori: '',
  deskripsi: '',
});

// Reset form
const resetForm = () => {
  form.value = { id: null, nama_kategori: '', deskripsi: '' };
  showModal.value = false;
};

// Submit (Create/Update)
const submitForm = () => {
  if (form.value.id) {
    router.put(`/kategori-surat/${form.value.id}`, form.value);
  } else {
    router.post('/kategori-surat', form.value);
  }
  resetForm();
};

// Edit
const editData = (item) => {
  form.value = { ...item };
  showModal.value = true;
};

// Delete
const deleteData = (id) => {
  if (confirm('Hapus kategori ini?')) {
    router.delete(`/kategori-surat/${id}`);
  }
};

// Search input
const searchTerm = ref('');

// Table columns
const columns = [
  { label: '#', field: 'no', type: 'number', width: '60px' },
  { label: 'Nama Kategori', field: 'nama_kategori' },
  { label: 'Deskripsi', field: 'deskripsi' },
  { label: 'Aksi', field: 'aksi', sortable: false },
];

// Rows dengan search
const rows = computed(() => {
  return props.kategori.map((k, i) => ({
    no: i + 1,
    ...k,
    deskripsi: k.deskripsi || '-',
  }))
  .filter(row => 
    !searchTerm.value || 
    Object.values(row).some(val => 
      String(val).toLowerCase().includes(searchTerm.value.toLowerCase())
    )
  );
});
</script>

<template>
  <DashboardSub>
    <div class="flex justify-between items-center mb-4">
      <div>
      <h2 class="text-2xl font-bold">Kategori Surat</h2>
      <p class="text-sm text-gray-500">Kelola kategori surat, tambah, edit dan hapus.</p>

      </div>
      <button 
        @click="showModal = true"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
      >
        Tambah Kategori
      </button>
    </div>

    <!-- Search -->
    <div class="mb-4">
      <input
        v-model="searchTerm"
        type="text"
        placeholder="Cari kategori..."
        class="border p-2 rounded w-full"
      />
    </div>

    <!-- Table -->
    <vue-good-table
      :columns="columns"
      :rows="rows"
      :paginate="true"
      :pagination-options="{ enabled: true, perPage: 5 }"
      style-class="vgt-table striped bordered"
    >
      <template #table-row="props">
        <span v-if="props.column.field === 'aksi'" class="flex gap-2">
          <button @click="editData(props.row)" class="text-blue-600 hover:underline">Edit</button>
          <button @click="deleteData(props.row.id)" class="text-red-600 hover:underline">Hapus</button>
        </span>
        <span v-else>
          {{ props.formattedRow[props.column.field] }}
        </span>
      </template>
    </vue-good-table>

    <!-- Modal Form -->
    <div
      v-if="showModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
      <div class="bg-white w-full max-w-md p-6 rounded-lg shadow-lg relative">
        <h3 class="text-xl font-bold mb-4">
          {{ form.id ? 'Edit Kategori Surat' : 'Tambah Kategori Surat' }}
        </h3>

        <form @submit.prevent="submitForm" class="space-y-3">
          <input v-model="form.nama_kategori" placeholder="Nama Kategori" class="w-full border p-2 rounded" required />
          <textarea v-model="form.deskripsi" placeholder="Deskripsi" class="w-full border p-2 rounded"></textarea>

          <div class="flex justify-end gap-2 mt-4">
            <button type="button" @click="resetForm" class="px-4 py-2 border rounded">Batal</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </DashboardSub>
</template>
