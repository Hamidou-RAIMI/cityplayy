<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const sidebarOpen = ref(false);
const currentPath = computed(() => route().current());
const showLogoutConfirm = ref(false);

const navItems = [
  { name: 'Dashboard', icon: LayoutDashboard, route: 'admin.dashboard', active: ['admin.dashboard'] },
  { name: 'Mairies', icon: Building2, route: 'admin.dashboard', active: ['admin.dashboard', 'admin.mairies.create', 'admin.mairies.edit'] },
  { name: 'Utilisateurs', icon: Users, route: 'admin.users', active: ['admin.users'] },
  { name: 'Villes & Territoires', icon: Globe, route: 'admin.cities', active: ['admin.cities'] },
  { name: 'Jeux Globaux', icon: Gamepad2, route: 'admin.global-games', active: ['admin.global-games'] },
  { name: 'Abonnements', icon: CreditCard, route: 'admin.subscriptions', active: ['admin.subscriptions'] },
  { name: 'Analytics', icon: TrendingUp, route: 'admin.analytics', active: ['admin.analytics'] },
  { name: 'Sécurité', icon: Shield, route: 'admin.security', active: ['admin.security'] },
  { name: 'Configuration', icon: Settings, route: 'admin.settings', active: ['admin.settings'] },
];

function openLogoutConfirm() {
  showLogoutConfirm.value = true;
}

function confirmLogout() {
  router.post(route('logout'));
  showLogoutConfirm.value = false;
}

function closeLogoutConfirm() {
  showLogoutConfirm.value = false;
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-900 flex relative overflow-hidden font-sans">

    <!-- Filigrane logo en arrière-plan -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
      <img src="/images/logo.png" alt="" class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-20 filter grayscale" />
    </div>
    <!-- Mobile Sidebar Overlay -->
    <div
      v-if="sidebarOpen"
      class="fixed inset-0 z-40 bg-black/50 md:hidden"
      @click="sidebarOpen = false"
    />

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed md:static z-50 h-full w-72 transform transition-transform duration-300 border-r border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25)]',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
      ]"
    >
      <!-- Sidebar Header -->
      <div class="flex h-16 items-center justify-between border-b border-white/40 px-4">
        <Link :href="route('admin.dashboard')" class="flex items-center gap-2">
          <img src="/images/logo.png" alt="CityPlay Logo" class="h-8 w-auto rounded-xl shadow-[2px_2px_5px_rgba(163,177,198,0.25),-2px_-2px_5px_#ffffff] border border-white/50" />
          <span class="text-lg font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
        </Link>
        <button @click="sidebarOpen = false" class="md:hidden p-2 rounded-lg hover:bg-white/50">
          <X class="h-5 w-5 text-slate-700" />
        </button>
      </div>

      <!-- User Info -->
      <div class="border-b border-white/40 p-4">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-full bg-amber-500 flex items-center justify-center text-sm font-bold text-white shadow-sm border border-white/50">
            {{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-slate-900 truncate">{{ $page.props.auth.user.name }}</p>
            <p class="text-xs text-slate-700 font-bold truncate">{{ $page.props.auth.user.email }}</p>
            <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/10 px-2 py-0.5 text-[10px] text-amber-600 font-black mt-1 border border-amber-500/20 shadow-sm">
              👑 Super Admin
            </span>
          </div>
        </div>
      </div>

      <!-- Navigation Links -->
      <nav class="flex-1 overflow-y-auto p-4 space-y-1">
        <Link
          v-for="item in navItems"
          :key="item.name"
          :href="route(item.route)"
          :class="[
            'flex items-center gap-3 rounded-xl px-3 py-2.5 transition',
            item.active.some(r => currentPath.value === r)
              ? 'bg-white/60 text-cyan-600 border border-white/50 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff]'
              : 'text-slate-600 hover:bg-white/50 hover:text-slate-900 hover:shadow-sm border border-transparent hover:border-white/30'
          ]"
        >
          <component :is="item.icon" class="h-5 w-5" />
          <span class="font-medium text-sm">{{ item.name }}</span>
        </Link>
      </nav>

      <!-- Logout -->
      <div class="border-t border-white/40 p-4">
        <button
          @click="openLogoutConfirm"
          class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-red-400 hover:bg-red-500/10 transition"
        >
          <LogOut class="h-5 w-5" />
          <span class="font-medium text-sm">Déconnexion</span>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 relative z-10">
      <!-- Top Header -->
      <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-white/40 bg-white/20 backdrop-blur-md shadow-[0_4px_20px_rgba(163,177,198,0.08)] px-4 md:px-6">
        <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-xl border border-white/50 bg-white/40 shadow-sm text-slate-700">
          <Menu class="h-5 w-5" />
        </button>
        <div class="flex-1" />
        <div class="relative p-2 rounded-full cursor-pointer hover:bg-white/50 transition">
          <Bell class="h-5 w-5 text-slate-700" />
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-y-auto p-4 md:p-6">
        <slot />
      </main>
    </div>

    <!-- Confirm Dialog for Logout -->
    <ConfirmDialog
      :show="showLogoutConfirm"
      title="Déconnexion"
      message="Êtes-vous sûr de vouloir vous déconnecter ?"
      confirm-text="Déconnexion"
      cancel-text="Annuler"
      :is-dangerous="false"
      @confirm="confirmLogout"
      @close="closeLogoutConfirm"
    />
    <ToastContainer />
  </div>
</template>
