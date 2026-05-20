<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const sidebarOpen = ref(false);
const currentPath = computed(() => route().current());
const showLogoutConfirm = ref(false);

const navItems = [
  { name: 'Dashboard', icon: '📊', route: 'admin.dashboard', active: ['admin.dashboard'] },
  { name: 'Mairies', icon: '🏛️', route: 'admin.dashboard', active: ['admin.dashboard', 'admin.mairies.create', 'admin.mairies.edit'] },
  { name: 'Utilisateurs', icon: '👥', route: 'admin.users', active: ['admin.users'] },
  { name: 'Villes & Territoires', icon: '🌍', route: 'admin.cities', active: ['admin.cities'] },
  { name: 'Jeux Globaux', icon: '🎮', route: 'admin.global-games', active: ['admin.global-games'] },
  { name: 'Abonnements', icon: '💳', route: 'admin.subscriptions', active: ['admin.subscriptions'] },
  { name: 'Analytics', icon: '📈', route: 'admin.analytics', active: ['admin.analytics'] },
  { name: 'Sécurité', icon: '🛡️', route: 'admin.security', active: ['admin.security'] },
  { name: 'Configuration', icon: '⚙️', route: 'admin.settings', active: ['admin.settings'] },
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
  <div class="min-h-screen bg-slate-950 text-white flex">
    <!-- Mobile Sidebar Overlay -->
    <div
      v-if="sidebarOpen"
      class="fixed inset-0 z-40 bg-black/50 md:hidden"
      @click="sidebarOpen = false"
    />

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed md:static z-50 h-full w-72 transform transition-transform duration-300 border-r border-neutral-800 bg-slate-950',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
      ]"
    >
      <!-- Sidebar Header -->
      <div class="flex h-16 items-center justify-between border-b border-neutral-800 px-4">
        <Link :href="route('admin.dashboard')" class="flex items-center gap-2">
          <div class="h-8 w-8 rounded-full bg-cyan-600 flex items-center justify-center">
            <span class="text-sm font-bold">CP</span>
          </div>
          <span class="text-lg font-semibold">CityPlayy</span>
        </Link>
        <button @click="sidebarOpen = false" class="md:hidden p-2 rounded-lg hover:bg-neutral-800">
          ✕
        </button>
      </div>

      <!-- User Info -->
      <div class="border-b border-neutral-800 p-4">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 rounded-full bg-yellow-600 flex items-center justify-center text-sm font-semibold">
            {{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold truncate">{{ $page.props.auth.user.name }}</p>
            <p class="text-xs text-neutral-500 truncate">{{ $page.props.auth.user.email }}</p>
            <span class="inline-flex items-center gap-1 rounded-full bg-yellow-600/20 px-2 py-0.5 text-[10px] text-yellow-400 mt-1">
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
              ? 'bg-cyan-600/20 text-cyan-400'
              : 'text-neutral-400 hover:bg-neutral-800 hover:text-white'
          ]"
        >
          <span class="text-lg">{{ item.icon }}</span>
          <span class="font-medium text-sm">{{ item.name }}</span>
        </Link>
      </nav>

      <!-- Logout -->
      <div class="border-t border-neutral-800 p-4">
        <button
          @click="openLogoutConfirm"
          class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-red-400 hover:bg-red-500/10 transition"
        >
          <span class="text-lg">🚪</span>
          <span class="font-medium text-sm">Déconnexion</span>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Header -->
      <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-neutral-800 bg-slate-950/95 backdrop-blur-sm px-4 md:px-6">
        <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-lg hover:bg-neutral-800">
          ☰
        </button>
        <div class="flex-1" />
        <div class="relative p-2 rounded-full">
          🔔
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
