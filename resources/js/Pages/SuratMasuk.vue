<template>
  <DashboardSub>
    <div class="mb-4 flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-semibold">Surat Masuk</h1>
        <p class="text-sm text-gray-500">Kelola surat masuk, upload file, edit, dan hapus.</p>
      </div>
      <button @click="resetForm" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        Tambah Surat
      </button>
    </div>

    <vue-good-table :columns="columns" :rows="surat" :search-options="{ enabled: true }">
      <template #table-row="props">
        <template v-if="props.column.field === 'aksi'">
          <button @click="editData(props.row)" class="text-blue-600 hover:underline">Edit</button>
          <button @click="deleteData(props.row.id)" class="ml-2 text-red-600 hover:underline">Hapus</button>
        </template>

        <template v-else-if="props.column.field === 'file_surat'">
          <div>
            <a
              v-if="props.row.file_surat"
              :href="`/surat-masuk/${props.row.id}/download`"
              class="text-blue-600 hover:underline"
              target="_blank"
              download
            >
              Unduh
            </a>
            <span v-else class="text-gray-400 italic text-xs">Tidak ada</span>
          </div>
        </template>

        <template v-else-if="props.column.field === 'ruangan'">
          {{ props.row.ruangan ? props.row.ruangan.nama_ruangan : '-' }}
        </template>

        <template v-else>
          {{ props.formattedRow[props.column.field] }}
        </template>
      </template>
    </vue-good-table>

    <!-- MODAL -->
    <transition name="modal">
      <div v-if="formVisible" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex justify-center items-center px-4">
        <div class="bg-white w-full max-w-2xl max-h-screen overflow-y-auto rounded-lg shadow-xl relative p-6">
          <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h2 class="text-lg font-semibold">
              {{ form.id ? 'Edit Surat Masuk' : 'Tambah Surat Masuk' }}
            </h2>
            <button @click="formVisible = false" class="text-gray-500 hover:text-gray-700 text-xl">&times;</button>
          </div>

          <form @submit.prevent="submitForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Nomor Surat -->
              <div>
                <label>Nomor Surat</label>
                <input v-model="form.nomor_surat" type="text" class="input" required />
              </div>

              <!-- Tanggal Surat -->
              <div>
                <label>Tanggal Surat</label>
                <input v-model="form.tanggal_surat" type="date" class="input" required />
              </div>

              <!-- Asal Surat -->
              <div>
                <label>Asal Surat</label>
                <input v-model="form.asal_surat" type="text" class="input" required />
              </div>

              <!-- Perihal -->
              <div>
                <label>Perihal</label>
                <input v-model="form.perihal" type="text" class="input" required />
              </div>

              <!-- Deskripsi -->
              <div class="md:col-span-2">
                <label>Deskripsi</label>
                <textarea v-model="form.deskripsi" class="input"></textarea>
              </div>

              <!-- Kategori -->
              <div>
                <label>Kategori</label>
                <select v-model="form.kategori_id" class="select-input" required>
                  <option disabled value="">-- Pilih Kategori --</option>
                  <option v-for="k in kategori" :key="k.id" :value="k.id">
                    {{ k.nama_kategori }}
                  </option>
                </select>
              </div>

              <!-- Ruangan -->
              <div>
                <label>Ruangan</label>
                <select v-model="form.ruangan_id" class="select-input" required>
                  <option disabled value="">-- Pilih Ruangan --</option>
                  <option v-for="r in ruangan" :key="r.id" :value="r.id">
                    {{ r.nama_ruangan }}
                  </option>
                </select>
              </div>

              <!-- File Surat -->
              <div>
                <label>File Surat</label>
                <input type="file" @change="handleFileUpload" class="input" />
                <div v-if="form.file_surat" class="text-sm mt-1 text-green-600">File lama terlampir</div>
              </div>
            </div>

            <div class="mt-5 text-right">
              <button type="button" @click="formVisible = false" class="mr-3 px-4 py-2 border rounded-lg">Batal</button>
              <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </transition>
  </DashboardSub>
</template>

<script setup>
import DashboardSub from './DashboardSub.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { VueGoodTable } from 'vue-good-table-next';
import 'vue-good-table-next/dist/vue-good-table-next.css';

const props = defineProps({
  surat: Array,
  kategori: Array,
  ruangan: Array, // pastikan field nama_ruangan ada
});

const columns = [
  { label: 'Nomor Surat', field: 'nomor_surat' },
  { label: 'Tanggal', field: 'tanggal_surat' },
  { label: 'Asal', field: 'asal_surat' },
  { label: 'Perihal', field: 'perihal' },
  { label: 'Ruangan', field: 'ruangan' },
  { label: 'File', field: 'file_surat' },
  { label: 'Aksi', field: 'aksi' },
];

const form = ref({
  id: null,
  nomor_surat: '',
  tanggal_surat: '',
  asal_surat: '',
  perihal: '',
  deskripsi: '',
  kategori_id: '',
  ruangan_id: '',
  file_surat: '',
});

const selectedFile = ref(null);
const formVisible = ref(false);

function resetForm() {
  form.value = {
    id: null,
    nomor_surat: '',
    tanggal_surat: '',
    asal_surat: '',
    perihal: '',
    deskripsi: '',
    kategori_id: '',
    ruangan_id: '',
    file_surat: '',
  };
  selectedFile.value = null;
  formVisible.value = true;
}

function editData(data) {
  form.value = { ...data };
  form.value.ruangan_id = data.ruangan_id || '';
  selectedFile.value = null;
  formVisible.value = true;
}

function handleFileUpload(e) {
  selectedFile.value = e.target.files[0];
}

function submitForm() {
  const data = new FormData();
  data.append('nomor_surat', form.value.nomor_surat);
  data.append('tanggal_surat', form.value.tanggal_surat);
  data.append('asal_surat', form.value.asal_surat);
  data.append('perihal', form.value.perihal);
  data.append('deskripsi', form.value.deskripsi);
  data.append('kategori_id', form.value.kategori_id);
  data.append('ruangan_id', form.value.ruangan_id);

  if (selectedFile.value) data.append('file_surat', selectedFile.value);

  if (form.value.id) {
    data.append('_method', 'PUT');
    router.post(`/surat-masuk/${form.value.id}`, data, { forceFormData: true });
  } else {
    router.post('/surat-masuk', data, { forceFormData: true });
  }

  formVisible.value = false;
}

function deleteData(id) {
  if (confirm('Yakin ingin menghapus data ini?')) {
    router.delete(`/surat-masuk/${id}`);
  }
}
</script>

<style scoped>
.select-input {
  @apply w-full border border-gray-300 rounded-lg px-3 py-2 mt-1 bg-white text-black focus:outline-none focus:ring-2 focus:ring-blue-500;
  appearance: none;
}

.input {
  @apply w-full border-gray-300 rounded-lg px-3 py-2 mt-1 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
  transform: scale(0.95);
}
</style>
