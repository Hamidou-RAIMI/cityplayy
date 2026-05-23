<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import {
  Home,
  Map,
  Puzzle,
  Users,
  Menu,
  Bell,
  Trophy,
  User,
  LogOut,
  X,
  LayoutDashboard,
  History,
  Award
} from 'lucide-vue-next';

const currentPath = computed(() => route().current());
const showMobileMenu = ref(false);
const showLogoutConfirm = ref(false);

const navItems = [
  { name: 'Accueil', icon: Home, route: 'player.home', active: ['player.home'] },
  { name: 'Carte', icon: Map, route: 'player.map', active: ['player.map'] },
  { name: 'Énigmes', icon: Puzzle, route: 'player.enigmas', active: ['player.enigmas'] },
  { name: 'Équipe', icon: Users, route: 'player.team', active: ['player.team'] },
  { name: 'Palmarès', icon: Award, route: 'player.trophies', active: ['player.trophies'] },
  { name: 'Historique', icon: History, route: 'player.history', active: ['player.history'] },
  { name: 'Classement', icon: Trophy, route: 'player.ranking', active: ['player.ranking'] },
  { name: 'Notifications', icon: Bell, route: 'player.notifications', active: ['player.notifications'] },
  { name: 'Profil', icon: User, route: 'player.profile', active: ['player.profile'] },
];

function openLogoutConfirm() {
  showLogoutConfirm.value = true;
  showMobileMenu.value = false;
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
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 relative overflow-hidden font-sans md:pl-72">
    <!-- Arrière-plan stylisé pour la profondeur de champ -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/10 rounded-full blur-[120px] pointer-events-none"></div>

    <!-- Filigrane logo en arrière-plan -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
      <img
        src="/images/logo.png"
        alt=""
        class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-100"
      />
    </div>

    <!-- Sidebar pour Desktop -->
    <aside class="hidden md:flex md:flex-col md:fixed md:inset-y-0 md:left-0 md:w-72 bg-white/40 border-r border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md z-50">
      <div class="p-6 flex-shrink-0 border-b border-white/20">
        <Link :href="route('player.home')" class="flex items-center gap-2.5">
          <img src="/images/logo.png" alt="CityPlay Logo" class="h-10 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.25),-4px_-4px_10px_#ffffff] border border-white/50" />
          <span class="text-xl font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
        </Link>
      </div>

      <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <Link
          v-for="item in navItems"
          :key="item.name"
          :href="route(item.route)"
          :class="[
            'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-300',
            item.active.some(r => currentPath.value === r)
              ? 'bg-white/30 text-cyan-600 shadow-[inset_2px_2px_5px_rgba(163,177,198,0.15),inset_-2px_-2px_5px_#ffffff] border border-white/40'
              : 'text-slate-600 hover:bg-white/20 hover:text-slate-800'
          ]"
        >
          <component :is="item.icon" class="h-5 w-5" />
          <span>{{ item.name }}</span>
        </Link>
      </nav>

      <!-- User Profile Summary (Desktop Sidebar) -->
      <div class="p-4 border-t border-white/20 bg-white/10">
        <Link :href="route('player.profile')" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-white/30 transition-all group">
          <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-white flex items-center justify-center text-xs font-bold shadow-lg border border-white/40 overflow-hidden flex-shrink-0 group-hover:scale-110 transition-transform">
            <img v-if="$page.props.auth.user.profile_photo_url" :src="$page.props.auth.user.profile_photo_url" class="h-full w-full object-cover" />
            <span v-else>{{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}</span>
          </div>
          <div class="min-w-0">
            <p class="text-xs font-black text-slate-800 truncate">{{ $page.props.auth.user.name }}</p>
            <p class="text-[9px] font-bold text-slate-400 truncate uppercase tracking-tighter">Voir mon profil</p>
          </div>
        </Link>
      </div>

      <div class="p-4 border-t border-white/20 flex-shrink-0">
        <button
          @click="openLogoutConfirm"
          class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-500/10 hover:text-red-500 font-bold text-sm transition-all duration-300"
        >
          <LogOut class="h-5 w-5" />
          <span>Déconnexion</span>
        </button>
      </div>
    </aside>

    <!-- Mobile Header -->
    <header class="md:hidden sticky top-0 z-40 border-b border-white/40 bg-white/25 backdrop-blur-md shadow-[0_4px_20px_rgba(163,177,198,0.08)]">
      <div class="flex h-16 items-center justify-between px-4">
        <button
          @click="showMobileMenu = !showMobileMenu"
          class="h-9 w-9 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-700 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff] hover:shadow-inner cursor-pointer transition"
        >
          <component :is="showMobileMenu ? X : Menu" class="h-5 w-5" />
        </button>

        <Link :href="route('player.home')" class="flex items-center gap-2.5">
          <img src="/images/logo.png" alt="CityPlay Logo" class="h-8 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.25),-4px_-4px_10px_#ffffff] border border-white/50" />
          <span class="text-lg font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
        </Link>

        <div class="flex items-center gap-3">
          <Link :href="route('player.notifications')" class="relative h-9 w-9 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-700 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff] hover:shadow-inner cursor-pointer transition">
            <Bell class="h-5 w-5" />
            <span class="absolute -top-1 -right-1 h-4 w-4 rounded-full bg-red-500 flex items-center justify-center text-[9px] text-white font-extrabold shadow-[1px_1px_3px_rgba(0,0,0,0.15)]">3</span>
          </Link>
          <Link :href="route('player.profile')" class="h-9 w-9 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-white flex items-center justify-center text-sm font-bold shadow-[2px_2px_6px_rgba(163,177,198,0.3)] border border-white/20 overflow-hidden">
            <img v-if="$page.props.auth.user.profile_photo_url" :src="$page.props.auth.user.profile_photo_url" class="h-full w-full object-cover" />
            <span v-else>{{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}</span>
          </Link>
        </div>
      </div>
    </header>

    <!-- Mobile Sidebar Overlay -->
    <div v-if="showMobileMenu" class="md:hidden fixed inset-0 z-50">
      <div class="fixed inset-0 bg-black/30 backdrop-blur-sm" @click="showMobileMenu = false"></div>
      <aside class="fixed left-0 top-0 bottom-0 w-72 bg-white/95 border-r border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md z-50">
        <div class="p-6 flex-shrink-0 border-b border-white/20 flex items-center justify-between">
          <Link :href="route('player.home')" @click="showMobileMenu = false" class="flex items-center gap-2.5">
            <img src="/images/logo.png" alt="CityPlay Logo" class="h-10 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.25),-4px_-4px_10px_#ffffff] border border-white/50" />
            <span class="text-xl font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlay</span>
          </Link>
          <button @click="showMobileMenu = false" class="h-9 w-9 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-700">
            <X class="h-5 w-5" />
          </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
          <Link
            v-for="item in navItems"
            :key="item.name"
            :href="route(item.route)"
            @click="showMobileMenu = false"
            :class="[
              'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-300',
              item.active.some(r => currentPath.value === r)
                ? 'bg-white/30 text-cyan-600 shadow-[inset_2px_2px_5px_rgba(163,177,198,0.15),inset_-2px_-2px_5px_#ffffff] border border-white/40'
                : 'text-slate-600 hover:bg-white/20 hover:text-slate-800'
            ]"
          >
            <component :is="item.icon" class="h-5 w-5" />
            <span>{{ item.name }}</span>
          </Link>
        </nav>

        <div class="p-4 border-t border-white/20 flex-shrink-0">
          <button
            @click="openLogoutConfirm"
            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-500/10 hover:text-red-500 font-bold text-sm transition-all duration-300"
          >
            <LogOut class="h-5 w-5" />
            <span>Déconnexion</span>
          </button>
        </div>
      </aside>
    </div>

    <!-- Main Content -->
    <main class="px-4 py-6 md:px-8 md:py-10 relative z-10 md:pb-6 pb-24">
      <slot />
    </main>

    <!-- Bottom Navigation (Mobile Only) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 border-t border-white/40 bg-white/35 backdrop-blur-md shadow-[0_-4px_24px_rgba(163,177,198,0.12)]">
      <div class="flex items-center justify-around h-16">
        <Link
          v-for="item in navItems.slice(0, 4)"
          :key="item.name"
          :href="route(item.route)"
          :class="[
            'flex flex-col items-center justify-center gap-1 px-3 py-1 transition duration-300 rounded-xl',
            item.active.some(r => currentPath.value === r)
              ? 'text-cyan-600 font-bold bg-white/30 border border-white/40 shadow-[inset_2px_2px_5px_rgba(163,177,198,0.15),inset_-2px_-2px_5px_#ffffff]'
              : 'text-slate-500 hover:text-slate-800'
          ]"
        >
          <component :is="item.icon" class="h-6 w-6" />
          <span class="text-[10px] uppercase tracking-wider">{{ item.name }}</span>
        </Link>

        <button
          @click="showMobileMenu = !showMobileMenu"
          :class="[
            'flex flex-col items-center justify-center gap-1 px-3 py-1 transition duration-300 rounded-xl',
            'text-slate-500 hover:text-slate-800'
          ]"
        >
          <Menu class="h-6 w-6" />
          <span class="text-[10px] uppercase tracking-wider">Plus</span>
        </button>
      </div>
    </nav>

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
