<script setup>
import DashboardSub from './DashboardSub.vue';
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { VueGoodTable } from 'vue-good-table-next';
import 'vue-good-table-next/dist/vue-good-table-next.css';

const props = defineProps({
  pegawai: Array,
  ruangans: Array,
  flash: Object,
  errors: Object,
});

// State modal & form
const showModal = ref(false);
const form = ref({
  pegawaiId: null,
  nama: '',
  nip: '',
  jabatan: '',
  email: '',
  noHP: '',
  ruangan_id: '',
});

// Reset form
const resetForm = () => {
  form.value = {
    pegawaiId: null,
    nama: '',
    nip: '',
    jabatan: '',
    email: '',
    noHP: '',
    ruangan_id: '',
  };
  showModal.value = false;
};

// Submit (create/update)
const submitForm = () => {
  if (form.value.pegawaiId) {
    // UPDATE
    router.put(`/biodata-pegawai/${form.value.pegawaiId}`, form.value, {
      preserveScroll: true,
      onSuccess: () => resetForm(),
    });
  } else {
    // CREATE
    router.post('/biodata-pegawai', form.value, {
      preserveScroll: true,
      onSuccess: () => resetForm(),
    });
  }
};

// Edit
const editData = (item) => {
  form.value = {
    pegawaiId: item.pegawaiId,
    nama: item.nama,
    nip: item.nip,
    jabatan: item.jabatan,
    email: item.email,
    noHP: item.noHP,
    ruangan_id: item.ruangan_id,
  };
  showModal.value = true;
};

// Delete
const deleteData = (pegawaiId) => {
  if (confirm('Hapus data pegawai ini?')) {
    router.delete(`/biodata-pegawai/${pegawaiId}`, {
      preserveScroll: true,
    });
  }
};

// Search
const searchTerm = ref('');

// Columns for table
const columns = [
  { label: '#', field: 'no', type: 'number', width: '60px' },
  { label: 'Nama', field: 'nama' },
  { label: 'NIP', field: 'nip' },
  { label: 'Jabatan', field: 'jabatan' },
  { label: 'Email', field: 'email' },
  { label: 'No HP', field: 'noHP' },
  { label: 'Ruangan', field: 'ruangan_nama' },
  { label: 'Aksi', field: 'aksi', sortable: false },
];

// Rows with search
const rows = computed(() => {
  return props.pegawai.map((p, i) => ({
    no: i + 1,
    ...p,
    ruangan_nama: p.ruangan?.nama_ruangan || '-',
  })).filter(row =>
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
      <h2 class="text-2xl font-bold">Biodata Pegawai</h2>
      <button
        @click="showModal = true"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
      >
        Tambah Pegawai
      </button>
    </div>

    <!-- Flash success -->
    <div v-if="flash?.success" class="alert-success mb-4">
      {{ flash.success }}
    </div>

    <!-- Error messages -->
    <div v-if="errors && Object.keys(errors).length" class="alert-error mb-4">
      <ul>
        <li v-for="(messages, field) in errors" :key="field">
          {{ messages[0] }}
        </li>
      </ul>
    </div>

    <!-- Search -->
    <div class="mb-4">
      <input
        v-model="searchTerm"
        type="text"
        placeholder="Cari pegawai..."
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
          <button @click="deleteData(props.row.pegawaiId)" class="text-red-600 hover:underline">Hapus</button>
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
          {{ form.pegawaiId ? 'Edit Pegawai' : 'Tambah Pegawai' }}
        </h3>

        <form @submit.prevent="submitForm" class="space-y-3">
          <input v-model="form.nama" placeholder="Nama" class="w-full border p-2 rounded" required />
          <input v-model="form.nip" placeholder="NIP" class="w-full border p-2 rounded" required />
          <input v-model="form.jabatan" placeholder="Jabatan" class="w-full border p-2 rounded" required />
          <input v-model="form.email" placeholder="Email" type="email" class="w-full border p-2 rounded" required />
          <input v-model="form.noHP" placeholder="No HP" class="w-full border p-2 rounded" required />

          <!-- Pilihan Ruangan -->
          <select v-model="form.ruangan_id" class="w-full border p-2 rounded" required>
            <option value="" disabled>Pilih Ruangan</option>
            <option v-for="r in props.ruangans" :key="r.id" :value="r.id">
              {{ r.nama_ruangan }}
            </option>
          </select>

          <div class="flex justify-end gap-2 mt-4">
            <button type="button" @click="resetForm" class="px-4 py-2 border rounded">Batal</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </DashboardSub>
</template>

<style scoped>
.alert-success {
  @apply bg-green-100 border border-green-300 text-green-700 px-4 py-2 rounded;
}
.alert-error {
  @apply bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded;
}
</style>
