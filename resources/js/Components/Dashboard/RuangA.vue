<script setup>
defineProps({
  ruanganId: Number,
  ruanganNama: String,
  suratMasuk: Array,
});
</script>

<template>
  <div>
    <h2 class="text-xl font-semibold mb-4">Surat Masuk - {{ ruanganNama }}</h2>

    <table class="w-full border border-gray-300">
      <thead>
        <tr class="bg-gray-100">
          <th class="border px-2 py-1">Nomor Surat</th>
          <th class="border px-2 py-1">Tanggal</th>
          <th class="border px-2 py-1">Asal</th>
          <th class="border px-2 py-1">Perihal</th>
          <th class="border px-2 py-1">File</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="s in suratMasuk" :key="s.id">
          <td class="border px-2 py-1">{{ s.nomor_surat }}</td>
          <td class="border px-2 py-1">{{ s.tanggal_surat }}</td>
          <td class="border px-2 py-1">{{ s.asal_surat }}</td>
          <td class="border px-2 py-1">{{ s.perihal }}</td>
          <td class="border px-2 py-1">
            <a v-if="s.file_surat" :href="`/surat-masuk/${s.id}/download`" target="_blank" class="text-blue-600 hover:underline">Unduh</a>
            <span v-else class="text-gray-400 italic">Tidak ada</span>
          </td>
        </tr>
        <tr v-if="!suratMasuk || suratMasuk.length === 0">
          <td colspan="5" class="text-center text-gray-400 italic py-2">
            Belum ada surat masuk untuk ruangan ini
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
