<script setup>
import { usePage } from '@inertiajs/vue3'

const user = usePage().props.auth.user
const props = defineProps({
  ruanganId: Number
})
</script>

<template>
  <div>
    <h2 class="text-xl font-semibold">
      Selamat datang di {{ user?.ruangan_nama ?? 'Ruangan belum ditentukan' }}
    </h2>
  </div>
</template>
