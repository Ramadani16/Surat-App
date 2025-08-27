<script setup>
import { ref, computed } from 'vue';
import DashboardKpu from './DashboardKpu.vue';

const props = defineProps({
  pegawai: {
    type: Object,
    default: () => null,
  },
  suratMasuk: {
    type: Array,
    default: () => [],
  },
});

// Search query
const searchQuery = ref('');

// Filter surat masuk berdasarkan pencarian
const filteredSurat = computed(() => {
  if (!searchQuery.value) return props.suratMasuk;
  const q = searchQuery.value.toLowerCase();
  return props.suratMasuk.filter(item =>
    item.nomor_surat.toLowerCase().includes(q) ||
    item.asal_surat.toLowerCase().includes(q) ||
    item.perihal.toLowerCase().includes(q) ||
    (item.deskripsi?.toLowerCase() ?? '').includes(q)
  );
});
</script>

<template>
  <DashboardKpu>
    <h1 class="text-3xl font-bold mb-4 text-gray-800 flex items-center gap-2">
      <i class="fas fa-inbox text-green-500"></i>
Surat Masuk - {{ pegawai?.ruangan?.nama_ruangan ?? '-' }}
    </h1>

    <!-- Search Input -->
    <div class="mb-4">
      <input
        type="text"
        v-model="searchQuery"
        placeholder="Cari surat..."
        class="w-full md:w-1/3 p-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400"
      />
    </div>

    <!-- Table -->
    <div class="bg-white p-4 rounded-xl shadow-lg border border-gray-200 overflow-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-gray-600 font-medium">No</th>
            <th class="px-4 py-3 text-left text-gray-600 font-medium">Nomor Surat</th>
            <th class="px-4 py-3 text-left text-gray-600 font-medium">Tanggal</th>
            <th class="px-4 py-3 text-left text-gray-600 font-medium">Asal Surat</th>
            <th class="px-4 py-3 text-left text-gray-600 font-medium">Perihal</th>
            <th class="px-4 py-3 text-left text-gray-600 font-medium">Deskripsi</th>
            <th class="px-4 py-3 text-center text-gray-600 font-medium">File</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="(item, index) in filteredSurat" :key="item.id" class="hover:bg-gray-50 transition-colors">
            <td class="px-4 py-2">{{ index + 1 }}</td>
            <td class="px-4 py-2">{{ item.nomor_surat }}</td>
            <td class="px-4 py-2">{{ item.tanggal_surat }}</td>
            <td class="px-4 py-2">{{ item.asal_surat }}</td>
            <td class="px-4 py-2">{{ item.perihal }}</td>
            <td class="px-4 py-2">{{ item.deskripsi ?? '-' }}</td>
            <td class="px-4 py-2 text-center">
              <a
                v-if="item.file_surat"
                :href="`/storage/${item.file_surat}`"
                target="_blank"
                download
                class="text-blue-600 hover:text-blue-800 inline-flex items-center gap-1"
              >
                <i class="fas fa-download"></i>
                <span class="text-sm">Unduh</span>
              </a>
              <span v-else class="text-gray-400 italic">-</span>
            </td>
          </tr>

          <tr v-if="filteredSurat.length === 0">
            <td colspan="7" class="text-center py-4 text-gray-400 italic">
              Tidak ada surat untuk ruangan Anda
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </DashboardKpu>
</template>
