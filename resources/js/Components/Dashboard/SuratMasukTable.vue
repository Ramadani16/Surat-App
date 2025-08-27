<script setup>
import { defineProps } from 'vue';

const props = defineProps({
  ruanganId: Number,
  ruanganNama: String,
  suratMasuk: {
    type: Array,
    default: () => [],
  },
});
</script>

<template>
  <div class="overflow-x-auto bg-white rounded-lg shadow p-4">
    <h3 class="text-lg font-semibold mb-4">Surat Masuk Ruangan: {{ props.ruanganNama }}</h3>

    <table class="min-w-full table-auto border border-gray-200">
      <thead>
        <tr class="bg-gray-100">
          <th class="px-4 py-2 border">Nomor Surat</th>
          <th class="px-4 py-2 border">Tanggal</th>
          <th class="px-4 py-2 border">Asal</th>
          <th class="px-4 py-2 border">Perihal</th>
          <th class="px-4 py-2 border">File</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="surat in props.suratMasuk" :key="surat.id">
          <td class="px-4 py-2 border">{{ surat.nomor_surat }}</td>
          <td class="px-4 py-2 border">{{ surat.tanggal_surat }}</td>
          <td class="px-4 py-2 border">{{ surat.asal_surat }}</td>
          <td class="px-4 py-2 border">{{ surat.perihal }}</td>
          <td class="px-4 py-2 border">
            <a v-if="surat.file_surat" :href="`/storage/${surat.file_surat}`" target="_blank" class="text-blue-500 hover:underline">Download</a>
            <span v-else>-</span>
          </td>
        </tr>
        <tr v-if="props.suratMasuk.length === 0">
          <td colspan="5" class="text-center py-4 text-gray-500">Belum ada surat masuk untuk ruangan ini</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
