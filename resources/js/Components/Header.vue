<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const isOpen = ref(false);

const toggleMenu = () => {
  isOpen.value = !isOpen.value;
};

const logout = () => {
  router.post('/logout');
};
</script>

<template>
<header class="bg-gradient-to-r from-gray-100 to-gray-300 shadow-sm border-b border-gray-200 flex justify-between items-center px-6 py-3 sticky top-0 z-40 backdrop-blur-sm bg-opacity-95">
    <!-- Logo Section -->
    <div class="flex items-center space-x-3 group">
      <h1 class="text-xl font-semibold bg-gradient-to-r from-blue-600 to-indigo-700 bg-clip-text text-transparent tracking-tight">Aplikasi Surat</h1>
    </div>

    <!-- Profile Dropdown -->
    <div class="relative">
      <button
  @click="toggleMenu"
  @blur="setTimeout(() => isOpen = false, 150)"
  class="flex items-center space-x-2 p-2 hover:text-blue-600 transition-colors duration-300 focus:outline-none focus:ring-0"
>



        <div class="relative">
          <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-100 to-indigo-100 flex items-center justify-center text-gray-700 font-medium border-2 border-white shadow-inner overflow-hidden">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
        </div>
        <span class="text-gray-700 font-medium">Akun</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 transition-transform duration-300" 
             :class="{'rotate-180': isOpen}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>

      <!-- Dropdown Menu -->
      <transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
      >
        <div
          v-if="isOpen"
          class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg overflow-hidden z-50 border border-gray-100 divide-y divide-gray-100"
        >
          <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
            <p class="text-sm font-medium text-gray-500">Signed in as</p>
            <p class="text-sm font-semibold text-gray-900 truncate">user@example.com</p>
          </div>
         
          <Link 
            href="/logout" 
            method="post" 
            as="button" 
            class="block px-4 py-3 text-gray-700 hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-3 w-full text-left"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Sign out</span>
          </Link>
        </div>
      </transition>
    </div>
  </header>
</template>

<style scoped>
/* Enhanced button hover effect */
button:hover {
  transform: translateY(-1px) scale(1.01);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
}

/* Smooth transitions for all interactive elements */
button, a {
  transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.1);
}

/* Focus ring for accessibility */
button:focus {
  @apply outline-none ring-2 ring-blue-500 ring-opacity-30;
}

/* Subtle pulse animation for active state */
@keyframes subtle-pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.02); }
}

.group:hover .group-hover\:animate-subtle-pulse {
  animation: subtle-pulse 1.5s ease-in-out infinite;
}

/* Custom shadow */
.shadow-xs {
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}
</style>