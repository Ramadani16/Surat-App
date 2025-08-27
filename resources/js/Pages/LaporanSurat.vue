<script setup>
import DashboardSub from './DashboardSub.vue';
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { VueGoodTable } from 'vue-good-table-next';
import 'vue-good-table-next/dist/vue-good-table-next.css';

const props = defineProps({
  laporan: Array,
  suratMasuk: Array,
  suratKeluar: Array,
});

// Form tambah laporan
const form = useForm({
  tipeLaporan: '',
  tanggalDibuat: '',
  surat_id: '',
});

// Modal
const showModal = ref(false);
const openModal = () => {
  form.reset();
  showModal.value = true;
};
const closeModal = () => {
  showModal.value = false;
};

// Simpan laporan
const submit = () => {
  form.post(route('laporan.store'), {
    onSuccess: () => closeModal(),
  });
};

// Download laporan
const preview = (row) => {
  const url = route('laporan.preview', { id: row.laporanId });
  window.open(url, '_blank'); // buka PDF di tab baru
};

const destroyLaporan = (id) => {
  if (confirm('Yakin ingin menghapus laporan ini?')) {
    router.delete(route('laporan.destroy', { id }));
  }
};

// Kolom tabel
const columns = [
  { label: 'Tipe Laporan', field: 'tipeLaporan', sortable: true },
  { label: 'Tanggal Dibuat', field: 'tanggalDibuat', sortable: true },
  { label: 'Aksi', field: 'actions' },
];

// Pilihan surat sesuai tipe laporan
const suratOptions = computed(() => {
  if (form.tipeLaporan === 'masuk') return props.suratMasuk;
  if (form.tipeLaporan === 'keluar') return props.suratKeluar;
  return [];
});
</script>

<template>
  <DashboardSub title="Laporan">
    <!-- Header -->
    <div class="mb-4 flex justify-between items-center">
      <h2 class="text-2xl font-semibold">Laporan Surat</h2>
      <button
        @click="openModal"
        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
      >
        Tambah Laporan
      </button>
    </div>

    <!-- Tabel Laporan -->
    <VueGoodTable
      :columns="columns"
      :rows="props.laporan"
      :search-options="{ enabled: true }"
      :pagination-options="{ enabled: true, perPage: 5 }"
    >
      <template #table-row="props">
        <!-- Kolom Aksi -->
        <span v-if="props.column.field === 'actions'">
          <button
  class="text-sm bg-green-500 text-white px-2 py-1 rounded mr-2 hover:bg-green-600"
  @click="preview(props.row)"
>
  Preview
</button>
<button
      class="text-sm bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600"
      @click="destroyLaporan(props.row.laporanId)"
    >
      Hapus
    </button>
        </span>

        <!-- Kolom Tipe Laporan (Format Capitalize) -->
        <span v-else-if="props.column.field === 'tipeLaporan'">
          {{ props.row.tipeLaporan.charAt(0).toUpperCase() + props.row.tipeLaporan.slice(1) }}
        </span>

        <!-- Kolom Lain -->
        <span v-else>
          {{ props.formattedRow[props.column.field] }}
        </span>
      </template>
    </VueGoodTable>

    <!-- Modal Tambah -->
    <div
      v-if="showModal"
      class="fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center z-50"
    >
      <div class="bg-white p-6 rounded shadow-md w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Tambah Laporan</h3>
        <form @submit.prevent="submit">
          <!-- Pilih Tipe Laporan -->
          <div class="mb-4">
            <label class="block text-sm mb-1">Tipe Laporan</label>
            <select
              v-model="form.tipeLaporan"
              class="w-full border border-gray-300 rounded px-3 py-2"
            >
              <option value="" disabled>Pilih Tipe</option>
              <option value="masuk">Surat Masuk</option>
              <option value="keluar">Surat Keluar</option>
            </select>
            <div v-if="form.errors.tipeLaporan" class="text-red-600 text-sm">
              {{ form.errors.tipeLaporan }}
            </div>
          </div>

          <!-- Pilih Surat -->
          <div class="mb-4">
            <label class="block text-sm mb-1">Pilih Surat</label>
            <select
              v-model="form.surat_id"
              class="w-full border border-gray-300 rounded px-3 py-2"
            >
              <option value="" disabled>Pilih Surat</option>
              <option v-for="s in suratOptions" :key="s.id" :value="s.id">
                {{ s.nomor_surat }}
              </option>
            </select>
            <div v-if="form.errors.surat_id" class="text-red-600 text-sm">
              {{ form.errors.surat_id }}
            </div>
          </div>

          <!-- Pilih Tanggal -->
          <div class="mb-4">
            <label class="block text-sm mb-1">Tanggal Dibuat</label>
            <input
              type="date"
              v-model="form.tanggalDibuat"
              class="w-full border border-gray-300 rounded px-3 py-2"
            />
            <div v-if="form.errors.tanggalDibuat" class="text-red-600 text-sm">
              {{ form.errors.tanggalDibuat }}
            </div>
          </div>

          <!-- Tombol Aksi -->
          <div class="flex justify-end">
            <button
              type="button"
              @click="closeModal"
              class="mr-2 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400"
            >
              Batal
            </button>
            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
            >
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </DashboardSub>
</template>
