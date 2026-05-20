<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import {
  LayoutDashboard,
  MapPin,
  Puzzle,
  Gamepad2,
  Users,
  Calendar,
  TrendingUp,
  Mail,
  Settings,
  LogOut,
  X,
  Menu,
  Bell
} from 'lucide-vue-next';

const sidebarOpen = ref(false);
const currentPath = computed(() => route().current());
const showLogoutConfirm = ref(false);

const navItems = [
  { name: 'Dashboard', icon: '', route: 'mairie.dashboard', active: ['mairie.dashboard'] },
  { name: 'Lieux', icon: '', route: 'mairie.locations', active: ['mairie.locations', 'mairie.locations.create'] },
  { name: 'Énigmes', icon: '', route: 'mairie.enigmas', active: ['mairie.enigmas', 'mairie.enigmas.create'] },
  { name: 'Parcours', icon: '', route: 'mairie.games', active: ['mairie.games', 'mairie.games.create'] },
  { name: 'Équipes', icon: '', route: 'mairie.teams', active: ['mairie.teams'] },
  { name: 'Événements', icon: '', route: 'mairie.events', active: ['mairie.events'] },
  { name: 'Analytics', icon: '', route: 'mairie.analytics', active: ['mairie.analytics'] },
  { name: 'Signalements', icon: '', route: 'mairie.reports', active: ['mairie.reports'] },
  { name: 'Paramètres', icon: '', route: 'mairie.settings', active: ['mairie.settings'] },
  //******************************* */
  { name: 'Dashboard', icon: LayoutDashboard, route: 'mairie.dashboard', active: ['mairie.dashboard'] },
  { name: 'Lieux', icon: MapPin, route: 'mairie.locations', active: ['mairie.locations', 'mairie.locations.create'] },
  { name: 'Énigmes', icon: Puzzle, route: 'mairie.enigmas', active: ['mairie.enigmas', 'mairie.enigmas.create'] },
  { name: 'Parcours', icon: Gamepad2, route: 'mairie.games', active: ['mairie.games', 'mairie.games.create'] },
  { name: 'Équipes', icon: Users, route: 'mairie.teams', active: ['mairie.teams'] },
  { name: 'Événements', icon: Calendar, route: 'mairie.events', active: ['mairie.events'] },
  { name: 'Analytics', icon: TrendingUp, route: 'mairie.analytics', active: ['mairie.analytics'] },
  { name: 'Signalements', icon: Mail, route: 'mairie.reports', active: ['mairie.reports'] },
  { name: 'Paramètres', icon: Settings, route: 'mairie.settings', active: ['mairie.settings'] },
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
  <div class="min-h-screen bg-[#e8ecf1] text-slate-800 flex relative overflow-hidden font-sans">
    <!-- Arrière-plan stylisé pour la profondeur de champ -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/20 rounded-full blur-[100px] pointer-events-none"></div>

    <!-- Mobile Sidebar Overlay -->
    <Transition enter-active-class="transition-opacity duration-300" leave-active-class="transition-opacity duration-200" enter-from-class="opacity-0" leave-to-class="opacity-0">
      <div
        v-if="sidebarOpen"
        class="fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-sm md:hidden"
        @click="sidebarOpen = false"
      />
    </Transition>

    <!-- Sidebar -->
    <aside
      :class="[
        'fixed z-50 h-full w-72 transform transition-all duration-300 border-r border-white/40 bg-white/35 backdrop-blur-md shadow-[4px_0_24px_rgba(163,177,198,0.25)] flex flex-col',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'
      ]"
    >
      <!-- Sidebar Header -->
      <div class="flex h-20 items-center justify-between border-b border-white/20 px-6 flex-shrink-0">
        <Link :href="route('mairie.dashboard')" class="flex items-center gap-3">
          <img src="/images/logo.png" alt="CityPlay Logo" class="h-9 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.35),-4px_-4px_10px_#ffffff] border border-white/50" />
          <span class="text-lg font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
        </Link>
        <button
          @click="sidebarOpen = false"
          class="md:hidden h-9 w-9 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-600 shadow-[2px_2px_5px_rgba(163,177,198,0.2),-2px_-2px_5px_#ffffff] hover:shadow-inner"
        >
          <X class="h-5 w-5" />
        </button>
      </div>

      <!-- User Info -->
      <div class="border-b border-white/20 p-6 flex-shrink-0">
        <div class="flex items-center gap-4 p-3 rounded-2xl bg-white/30 border border-white/40 shadow-[inset_2px_2px_5px_rgba(163,177,198,0.15),inset_-2px_-2px_5px_#ffffff]">
          <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-white text-sm font-bold shadow-[2px_2px_6px_rgba(163,177,198,0.3)]">
            {{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Mairie</p>
            <p class="text-sm font-bold text-slate-700 truncate mt-0.5">{{ $page.props.auth.user.name }}</p>
          </div>
        </div>
      </div>

      <!-- Navigation Links -->
      <nav class="flex-1 overflow-y-auto p-6 space-y-3">
        <Link
          v-for="item in navItems"
          :key="item.name"
          :href="route(item.route)"
          :class="[
            'flex items-center gap-4 rounded-2xl px-4 py-3 transition-all duration-300 border',
            item.active.some(r => currentPath.value === r)
              ? 'bg-slate-100/50 border-white/10 text-cyan-600 shadow-[inset_4px_4px_8px_rgba(163,177,198,0.55),inset_-4px_-4px_8px_#ffffff]'
              : 'border-transparent text-slate-500 hover:text-slate-800 hover:bg-white/40 hover:shadow-[3px_3px_6px_rgba(163,177,198,0.25),-3px_-3px_6px_#ffffff]'
          ]"
        >
          <span class="bg-white/60 p-2 rounded-xl border border-white/40 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff]">
            <component :is="item.icon" class="h-5 w-5" />
          </span>
          <span class="font-bold text-sm tracking-wide">{{ item.name }}</span>
        </Link>
      </nav>

      <!-- Logout -->
      <div class="border-t border-white/20 p-6 flex-shrink-0">
        <button
          @click="openLogoutConfirm"
          class="flex w-full items-center justify-center gap-3 rounded-2xl px-4 py-3.5 border border-red-200/20 bg-red-500/10 text-red-600 hover:bg-red-500/20 hover:shadow-inner transition-all duration-300 font-bold text-sm tracking-wide shadow-[3px_3px_6px_rgba(239,68,68,0.1),-3px_-3px_6px_#ffffff]"
        >
          <LogOut class="h-5 w-5" />
          <span>Déconnexion</span>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0 md:ml-72">
      <!-- Top Header -->
      <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-white/40 bg-white/25 backdrop-blur-md px-6 md:px-8 shadow-[0_4px_20px_rgba(163,177,198,0.08)] flex-shrink-0">
        <button
          @click="sidebarOpen = true"
          class="md:hidden h-10 w-10 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-700 shadow-[3px_3px_6px_rgba(163,177,198,0.2),-3px_-3px_6px_#ffffff] hover:shadow-inner transition"
        >
          <Menu class="h-5 w-5" />
        </button>
        <div class="flex-1" />
        <div class="relative h-10 w-10 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-700 shadow-[3px_3px_6px_rgba(163,177,198,0.2),-3px_-3px_6px_#ffffff] hover:shadow-inner cursor-pointer transition">
          <Bell class="h-5 w-5" />
          <span class="absolute -top-1 -right-1 h-4.5 w-4.5 rounded-full bg-cyan-500 border-2 border-white flex items-center justify-center text-[9px] text-white font-extrabold shadow-[2px_2px_4px_rgba(163,177,198,0.3)]">3</span>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-y-auto p-6 md:p-8">
        <div class="bg-white/40 backdrop-blur-md border border-white/50 rounded-[2.5rem] p-6 md:p-8 shadow-[12px_12px_24px_rgba(163,177,198,0.35),-12px_-12px_24px_#ffffff]">
          <slot />
        </div>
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
