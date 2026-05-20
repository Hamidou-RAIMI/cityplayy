<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import ToastContainer from '@/Components/ToastContainer.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const currentPath = computed(() => route().current());
const showLogoutConfirm = ref(false);

const navItems = [
  { name: 'Accueil', icon: '🏠', route: 'player.home', active: ['player.home'] },
  { name: 'Carte', icon: '🗺️', route: 'player.map', active: ['player.map'] },
  { name: 'Énigmes', icon: '🧩', route: 'player.enigmas', active: ['player.enigmas'] },
  { name: 'Équipe', icon: '👥', route: 'player.team', active: ['player.team'] },
  { name: 'Plus', icon: '☰', active: ['player.ranking', 'player.notifications', 'player.profile'] },
];

const showMoreMenu = ref(false);

function openLogoutConfirm() {
  showMoreMenu.value = false;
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
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 pb-24 relative overflow-hidden font-sans">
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

    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-white/40 bg-white/25 backdrop-blur-md shadow-[0_4px_20px_rgba(163,177,198,0.08)]">
      <div class="flex h-16 items-center justify-between px-4">
        <Link :href="route('player.home')" class="flex items-center gap-2.5 relative z-50">
          <img src="/images/logo.png" alt="CityPlayy Logo" class="h-9 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.25),-4px_-4px_10px_#ffffff] border border-white/50" />
          <span class="text-lg font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlayy</span>
        </Link>
        <div class="flex items-center gap-3 relative z-50">
          <Link :href="route('player.notifications')" class="relative h-9 w-9 rounded-xl flex items-center justify-center bg-white/40 border border-white/50 text-slate-700 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff] hover:shadow-inner cursor-pointer transition">
            🔔
            <span class="absolute -top-1 -right-1 h-4 w-4 rounded-full bg-red-500 flex items-center justify-center text-[9px] text-white font-extrabold shadow-[1px_1px_3px_rgba(0,0,0,0.15)]">3</span>
          </Link>
          <Link :href="route('player.profile')" class="h-9 w-9 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-white flex items-center justify-center text-sm font-bold shadow-[2px_2px_6px_rgba(163,177,198,0.3)] border border-white/20">
            {{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}
          </Link>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 py-6 relative z-10">
      <slot />
    </main>

    <!-- Bottom Navigation (Mobile) -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 border-t border-white/40 bg-white/35 backdrop-blur-md shadow-[0_-4px_24px_rgba(163,177,198,0.12)]">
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
          <span class="text-xl">{{ item.icon }}</span>
          <span class="text-[10px] uppercase tracking-wider">{{ item.name }}</span>
        </Link>

        <!-- More Menu Button -->
        <button
          @click="showMoreMenu = !showMoreMenu"
          :class="[
            'flex flex-col items-center justify-center gap-1 px-3 py-1 transition duration-300 rounded-xl',
            navItems[4].active.some(r => currentPath.value === r)
              ? 'text-cyan-600 font-bold bg-white/30 border border-white/40 shadow-[inset_2px_2px_5px_rgba(163,177,198,0.15),inset_-2px_-2px_5px_#ffffff]'
              : 'text-slate-500 hover:text-slate-800'
          ]"
        >
          <span class="text-xl">☰</span>
          <span class="text-[10px] uppercase tracking-wider">Plus</span>
        </button>
      </div>

      <!-- More Menu Dropdown -->
      <div v-if="showMoreMenu" class="absolute bottom-16 right-0 left-0 border-t border-white/30 bg-white/50 backdrop-blur-md shadow-[0_-8px_24px_rgba(163,177,198,0.15)]">
        <div class="p-4 space-y-2">
          <Link
            :href="route('player.ranking')"
            @click="showMoreMenu = false"
            class="flex items-center gap-3 rounded-2xl p-3 text-slate-700 hover:bg-white/50 hover:shadow-[3px_3px_6px_rgba(163,177,198,0.25),-3px_-3px_6px_#ffffff] border border-transparent hover:border-white/30 transition-all"
          >
            <span class="text-xl bg-white/50 p-2 rounded-xl border border-white/40 shadow-sm">🏆</span>
            <span class="font-bold text-sm">Classement</span>
          </Link>
          <Link
            :href="route('player.notifications')"
            @click="showMoreMenu = false"
            class="flex items-center gap-3 rounded-2xl p-3 text-slate-700 hover:bg-white/50 hover:shadow-[3px_3px_6px_rgba(163,177,198,0.25),-3px_-3px_6px_#ffffff] border border-transparent hover:border-white/30 transition-all"
          >
            <span class="text-xl bg-white/50 p-2 rounded-xl border border-white/40 shadow-sm">🔔</span>
            <span class="font-bold text-sm">Notifications</span>
          </Link>
          <Link
            :href="route('player.profile')"
            @click="showMoreMenu = false"
            class="flex items-center gap-3 rounded-2xl p-3 text-slate-700 hover:bg-white/50 hover:shadow-[3px_3px_6px_rgba(163,177,198,0.25),-3px_-3px_6px_#ffffff] border border-transparent hover:border-white/30 transition-all"
          >
            <span class="text-xl bg-white/50 p-2 rounded-xl border border-white/40 shadow-sm">👤</span>
            <span class="font-bold text-sm">Profil</span>
          </Link>
          <div class="h-px bg-white/30 my-2" />
          <button
            @click="openLogoutConfirm(); showMoreMenu = false;"
            class="w-full flex items-center gap-3 rounded-2xl p-3 text-red-600 hover:bg-red-500/10 hover:shadow-inner transition-all duration-300 font-bold"
          >
            <span class="text-xl bg-white/50 p-2 rounded-xl border border-white/40 shadow-sm">🚪</span>
            <span class="text-sm">Déconnexion</span>
          </button>
        </div>
      </div>
    </nav>
    <ToastContainer />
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
  </div>
</template>
