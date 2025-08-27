<script setup>
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Head, useForm } from '@inertiajs/vue3'

defineProps({
  status: {
    type: String,
  },
})

const form = useForm({
  email: '',
})

const submit = () => {
  form.post(route('password.email'))
}
</script>

<template>
  <Head title="Forgot Password" />

  <div class="min-h-screen bg-white-900 flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8 space-y-6">
      <!-- Logo -->
      <div class="flex justify-center">
        <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center shadow">
<img src="/images/kpu.png" alt="Logo" class="w-full h-full object-contain p-0 scale-150" />
        </div>
      </div>

      <!-- Title -->
      <h2 class="text-center text-2xl font-bold text-gray-800">
        Lupa Password?
      </h2>
      <p class="text-sm text-gray-600 text-center">
        Masukkan email Anda dan kami akan mengirim link untuk reset password.
      </p>

      <!-- Status Message -->
      <div v-if="status" class="text-green-600 text-sm text-center font-medium">
        {{ status }}
      </div>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <InputLabel for="email" value="Email" />
          <TextInput
            id="email"
            type="email"
            class="mt-1 block w-full"
            v-model="form.email"
            required
            autofocus
            autocomplete="username"
          />
          <InputError class="mt-2" :message="form.errors.email" />
        </div>

        <div>
          <PrimaryButton
            class="w-full justify-center"
            :class="{ 'opacity-25': form.processing }"
            :disabled="form.processing"
          >
            Kirim Link Reset Password
          </PrimaryButton>
        </div>
      </form>

      <div class="text-center">
        <a href="/" class="text-sm text-indigo-600 hover:underline">
          Kembali ke halaman utama
        </a>
      </div>
    </div>
  </div>
</template>
