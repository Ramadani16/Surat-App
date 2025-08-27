<template>
  <GuestLayout>
    <Head title="Log in" />

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-white-900 via-gray-700 to-gray-200 p-4">
      <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-gray-800 to-gray-600 p-6 text-white">
          <div class="flex items-center justify-between">
            <div>
              <h1 class="text-2xl font-bold">LOGIN</h1>
              <p class="text-gray-300 text-sm mt-1">Welcome back to Surat APP</p>
            </div>
            <div class="w-14 h-14 bg-white rounded-xl overflow-hidden shadow-md">
<img src="/images/kpu.png" alt="Logo" class="w-full h-full object-contain p-0 scale-150" />
</div>


          </div>
        </div>

        <!-- Form Section -->
        <div class="p-6 bg-gray-50">
          <div v-if="status" class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
            {{ status }}
          </div>

          <form @submit.prevent="submit" class="space-y-5">
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
              <input
                id="email"
                type="email"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-600 focus:border-gray-600 outline-none transition duration-200"
                v-model="form.email"
                required
                autofocus
                autocomplete="username"
                placeholder="your@email.com"
              />
              <InputError class="mt-1" :message="form.errors.email" />
            </div>

            <div>
              <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
              <input
                id="password"
                type="password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-gray-600 focus:border-gray-600 outline-none transition duration-200"
                v-model="form.password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
              />
              <InputError class="mt-1" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
              <label class="flex items-center">
                <input
                  type="checkbox"
                  name="remember"
                  v-model="form.remember"
                  class="h-4 w-4 text-gray-700 focus:ring-gray-600 border-gray-300 rounded"
                />
                <span class="ml-2 text-sm text-gray-600">Remember me</span>
              </label>

              <Link
                v-if="canResetPassword"
                :href="route('password.request')"
                class="text-sm text-gray-700 hover:text-gray-900 hover:underline"
              >
                Forgot password?
              </Link>
            </div>

            <button
              type="submit"
              class="w-full bg-gradient-to-r from-gray-700 to-gray-900 hover:from-gray-800 hover:to-black text-white font-medium py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition duration-200 flex items-center justify-center"
              :disabled="form.processing"
            >
              <span v-if="!form.processing">Log In</span>
              <svg v-else class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
            </button>
          </form>

          
        </div>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
  canResetPassword: Boolean,
  status: String,
});

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  });
};
</script>
