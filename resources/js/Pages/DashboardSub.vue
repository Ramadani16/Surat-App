<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { 
  faHome, 
  faEnvelope, 
  faPaperPlane, 
  faTags,
  faBars,
  faClock,
  faFileAlt,
  faUserTie
  
} from '@fortawesome/free-solid-svg-icons';
import Header from '@/Components/Header.vue';

const page = usePage();

// Props dari Laravel
const props = defineProps({
  stats: Object,
  recentActivities: Array
});

// Sidebar collapse
const isMenuCollapsed = ref(localStorage.getItem('sidebar_collapsed') === 'true' || false);
const toggleMenu = () => {
  isMenuCollapsed.value = !isMenuCollapsed.value;
  localStorage.setItem('sidebar_collapsed', isMenuCollapsed.value);
};

// Menu navigasi
const navItems = ref([
  { name: 'Dashboard', link: '/dashboard-sub', icon: faHome, isHeader: false },
  { name: 'Menu Utama', isHeader: true },
  { name: 'Surat Masuk', link: '/surat-masuk', icon: faEnvelope, isHeader: false },
  { name: 'Surat Keluar', link: '/surat-keluar', icon: faPaperPlane, isHeader: false },
  { name: 'Kategori Surat', link: '/kategori-surat', icon: faTags, isHeader: false },
  { name: 'Laporan', link: '/laporan-surat', icon: faFileAlt, isHeader: false },
    { name: 'Biodata Pegawai', link: '/biodata-pegawai', icon: faUserTie	, isHeader: false }, // ✅ lowercase link
  { name: 'Ruangan', link: '/ruangan', icon: faHome, isHeader: false } // Tambahkan ini

]);



const isActiveLink = (link) => page.url.startsWith(link);
</script>

<template>
  <div class="flex min-h-screen bg-gray-50 font-sans">
    <!-- Sidebar -->
    <aside 
      class="bg-white text-gray-800 flex flex-col shadow-lg z-10 transition-all duration-300"
      :class="isMenuCollapsed ? 'w-20' : 'w-64'"
    >
      <!-- Logo -->
      <div class="p-4 flex items-center justify-between border-b border-gray-100">
        <Link 
          href="/dashboard-sub"
          class="flex items-center space-x-0 overflow-hidden"
          :class="{ 'w-0 opacity-0': isMenuCollapsed }"
        >
          <img src="/images/kpu.png" alt="Logo" class="h-10 w-auto object-contain" />
          <h1 class="text-lg font-bold text-gray-800 whitespace-nowrap">Sub Umum</h1>
        </Link>
        <button 
          @click="toggleMenu" 
          class="p-2 rounded-md hover:bg-gray-100"
        >
          <FontAwesomeIcon :icon="faBars" class="h-5 w-5 text-gray-500" />
        </button>
      </div>

      <!-- Menu -->
      <nav class="flex-1 px-2 py-4 overflow-y-auto space-y-1">
        <template v-for="item in navItems" :key="item.name">
          <div 
            v-if="item.isHeader && !isMenuCollapsed"
            class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider"
          >
            {{ item.name }}
          </div>
          <Link
            v-else-if="!item.isHeader"
            :href="item.link"
            class="flex items-center p-3 rounded-lg transition-all duration-200 group"
            :class="{
              'bg-blue-100 text-blue-700 font-semibold': isActiveLink(item.link),
              'hover:bg-gray-100 text-gray-700': !isActiveLink(item.link),
              'justify-center': isMenuCollapsed
            }"
          >
            <FontAwesomeIcon 
              :icon="item.icon" 
              class="h-5 w-5 flex-shrink-0" 
              :class="{
                'text-blue-600': isActiveLink(item.link),
                'text-gray-500': !isActiveLink(item.link)
              }"
            />
            <span v-if="!isMenuCollapsed" class="ml-3 whitespace-nowrap">
              {{ item.name }}
            </span>
            <span 
              v-else
              class="absolute left-full ml-2 px-2 py-1 text-xs font-medium text-white bg-gray-900 rounded opacity-0 group-hover:opacity-100 whitespace-nowrap transition-opacity"
            >
              {{ item.name }}
            </span>
          </Link>
        </template>
      </nav>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <Header />
      <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
        <div v-if="page.url === '/dashboard-sub'" class="max-w-full mx-auto space-y-6">
          <!-- Judul -->
          <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <div class="text-sm text-gray-500">
              Terakhir diperbarui: {{ new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
            </div>
          </div>

          <!-- Statistik -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
              <p class="text-sm font-medium text-gray-500">Surat Masuk Hari Ini</p>
              <p class="mt-1 text-3xl font-semibold text-gray-900">{{ props.stats.suratMasukHariIni }}</p>
              <FontAwesomeIcon :icon="faEnvelope" class="mt-3 text-blue-500 h-6 w-6" />
            </div>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
              <p class="text-sm font-medium text-gray-500">Surat Keluar Bulan Ini</p>
              <p class="mt-1 text-3xl font-semibold text-gray-900">{{ props.stats.suratKeluarBulanIni }}</p>
              <FontAwesomeIcon :icon="faPaperPlane" class="mt-3 text-green-500 h-6 w-6" />
            </div>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
              <p class="text-sm font-medium text-gray-500">Total Kategori</p>
              <p class="mt-1 text-3xl font-semibold text-gray-900">{{ props.stats.totalKategori }}</p>
              <FontAwesomeIcon :icon="faTags" class="mt-3 text-purple-500 h-6 w-6" />
            </div>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow">
              <p class="text-sm font-medium text-gray-500">Pending Approval</p>
              <p class="mt-1 text-3xl font-semibold text-gray-900">{{ props.stats.pendingApproval }}</p>
              <FontAwesomeIcon :icon="faClock" class="mt-3 text-red-500 h-6 w-6" />
            </div>
          </div>

          <!-- Aktivitas Terbaru -->
          <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Aktivitas Terbaru</h2>
            <div v-for="activity in props.recentActivities" :key="activity.id" class="border-b last:border-0 py-2">
              <p class="text-sm font-medium text-gray-900">{{ activity.description }}</p>
              <p class="text-xs text-gray-500">{{ activity.type }} • {{ activity.date }}</p>
            </div>
          </div>
        </div>

        <!-- Halaman lainnya -->
        <div v-else class="bg-white rounded-lg shadow p-6">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>
