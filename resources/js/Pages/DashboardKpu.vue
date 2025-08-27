<script setup>
import { ref } from 'vue';
import { usePage, Link, router } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';

// Import semua komponen ruangan
import RuangA from '@/Components/Dashboard/RuangA.vue';
import RuangB from '@/Components/Dashboard/RuangB.vue';
import RuangC from '@/Components/Dashboard/RuangC.vue';
import RuangD from '@/Components/Dashboard/RuangD.vue';
import RuangE from '@/Components/Dashboard/RuangE.vue';
import RuangF from '@/Components/Dashboard/RuangF.vue';

const page = usePage();
const user = page.props.auth.user;
const suratMasuk = page.props.suratMasuk ?? [];

// Sidebar menu
const menuItems = ref([
  { name: 'Dashboard Surat', link: route('dashboard.kpu'), icon: 'fa-inbox' },
  { name: 'Semua Surat', link: route('lihat.surat'), icon: 'fa-file-lines' },
]);

// Mapping ruangan_id ke komponen
const ruangComponents = {
  1: RuangA,
  2: RuangB,
  3: RuangC,
  4: RuangD,
  5: RuangE,
  6: RuangF,
};

const logout = () => router.post('/logout');

// Sidebar toggle (responsive)
const sidebarOpen = ref(false);
</script>

<template>
  <div class="flex min-h-screen font-['Inter'] bg-gray-100">
    <!-- Mobile sidebar overlay -->
    <div
      v-if="sidebarOpen"
      class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden"
      @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <aside
      class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white flex flex-col shadow-xl transform transition-transform duration-300 lg:translate-x-0"
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >
      <!-- Brand -->
      <div
        class="p-6 text-xl font-bold border-b border-gray-800 flex items-center justify-center space-x-3"
      >
        <i class="fas fa-building-columns text-blue-400"></i>
        <span class="tracking-wide">Pegawai</span>
      </div>

      <!-- Menu -->
      <nav class="flex-1 p-4 overflow-y-auto">
        <ul class="space-y-1">
          <li v-for="item in menuItems" :key="item.link">
  <Link
    :href="item.link"
    class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-600/20 hover:text-white transition duration-200 group"
    @click="sidebarOpen = false"
  >
    <i
      :class="['fas', item.icon, 'mr-3', 'w-5 text-center text-gray-400 group-hover:text-blue-400']"
    ></i>
    <span>{{ item.name }}</span>
  </Link>
</li>

        </ul>
      </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col lg:ml-64">
      <!-- Header dengan tombol toggle di mobile -->
      <Header>
        <template #left>
          <button
            @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden p-2 text-gray-600 hover:text-gray-900"
          >
            <i class="fas fa-bars text-xl"></i>
          </button>
        </template>
      </Header>

      <main class="flex-1 p-6">
        <!-- Render halaman Inertia -->
        <slot>
          <!-- Jika user punya ruangan -->
          <div v-if="user?.ruangan_id && ruangComponents[Number(user.ruangan_id)]">
            <component
              :is="ruangComponents[Number(user.ruangan_id)]"
              :ruangan-id="Number(user.ruangan_id)"
              :ruangan-nama="user?.ruangan_nama"
              :surat-masuk="suratMasuk"
            />
          </div>

          <!-- Jika belum ada ruangan -->
          <div
            v-else
            class="p-8 bg-white rounded-2xl shadow text-center text-gray-600"
          >
            <i class="fas fa-triangle-exclamation text-yellow-500 text-4xl mb-3"></i>
            <p class="font-medium">
              Ruangan belum ditentukan atau biodata belum lengkap.
            </p>
            <p class="text-sm text-gray-500">
              Silakan hubungi admin untuk mengatur ruangan Anda.
            </p>
          </div>
        </slot>
      </main>
    </div>
  </div>
</template>
