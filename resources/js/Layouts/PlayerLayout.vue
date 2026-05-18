<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const currentPath = computed(() => route().current());

const navItems = [
  { name: 'Accueil', icon: '🏠', route: 'player.home', active: ['player.home'] },
  { name: 'Carte', icon: '🗺️', route: 'player.map', active: ['player.map'] },
  { name: 'Énigmes', icon: '🧩', route: 'player.enigmas', active: ['player.enigmas'] },
  { name: 'Équipe', icon: '👥', route: 'player.team', active: ['player.team'] },
  { name: 'Plus', icon: '☰', active: ['player.ranking', 'player.notifications', 'player.profile'] },
];

const showMoreMenu = ref(false);

function logout() {
  router.post(route('logout'));
}
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-white pb-20">
    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-neutral-800 bg-slate-950/95 backdrop-blur-sm">
      <div class="flex h-16 items-center justify-between px-4">
        <Link :href="route('player.home')" class="flex items-center gap-2">
          <div class="h-8 w-8 rounded-full bg-cyan-600 flex items-center justify-center">
            <span class="text-sm font-bold">CP</span>
          </div>
          <span class="text-lg font-semibold">CityPlayy</span>
        </Link>
        <div class="flex items-center gap-3">
          <Link :href="route('player.notifications')" class="relative p-2 rounded-full hover:bg-neutral-800 transition">
            🔔
            <span class="absolute -top-1 -right-1 h-4 w-4 rounded-full bg-red-500 flex items-center justify-center text-[10px]">3</span>
          </Link>
          <Link :href="route('player.profile')" class="h-9 w-9 rounded-full bg-purple-600 flex items-center justify-center text-sm font-semibold">
            {{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}
          </Link>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 py-6">
      <slot />
    </main>

    <!-- Bottom Navigation (Mobile) -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 border-t border-neutral-800 bg-slate-950/95 backdrop-blur-sm">
      <div class="flex items-center justify-around h-16">
        <Link
          v-for="item in navItems.slice(0, 4)"
          :key="item.name"
          :href="route(item.route)"
          :class="[
            'flex flex-col items-center justify-center gap-1 px-2 py-1 transition',
            item.active.some(r => currentPath.value === r) ? 'text-cyan-400' : 'text-neutral-500 hover:text-neutral-300'
          ]"
        >
          <span class="text-xl">{{ item.icon }}</span>
          <span class="text-[10px] font-medium">{{ item.name }}</span>
        </Link>

        <!-- More Menu Button -->
        <button
          @click="showMoreMenu = !showMoreMenu"
          :class="[
            'flex flex-col items-center justify-center gap-1 px-2 py-1 transition',
            navItems[4].active.some(r => currentPath.value === r) ? 'text-cyan-400' : 'text-neutral-500 hover:text-neutral-300'
          ]"
        >
          <span class="text-xl">☰</span>
          <span class="text-[10px] font-medium">Plus</span>
        </button>
      </div>

      <!-- More Menu Dropdown -->
      <div v-if="showMoreMenu" class="absolute bottom-16 right-0 left-0 border-t border-neutral-800 bg-slate-950">
        <div class="p-4 space-y-2">
          <Link
            :href="route('player.ranking')"
            @click="showMoreMenu = false"
            class="flex items-center gap-3 rounded-xl p-3 hover:bg-neutral-800 transition"
          >
            <span class="text-xl">🏆</span>
            <span class="font-medium">Classement</span>
          </Link>
          <Link
            :href="route('player.notifications')"
            @click="showMoreMenu = false"
            class="flex items-center gap-3 rounded-xl p-3 hover:bg-neutral-800 transition"
          >
            <span class="text-xl">🔔</span>
            <span class="font-medium">Notifications</span>
          </Link>
          <Link
            :href="route('player.profile')"
            @click="showMoreMenu = false"
            class="flex items-center gap-3 rounded-xl p-3 hover:bg-neutral-800 transition"
          >
            <span class="text-xl">👤</span>
            <span class="font-medium">Profil</span>
          </Link>
          <div class="h-px bg-neutral-800 my-2" />
          <button
            @click="logout"
            class="w-full flex items-center gap-3 rounded-xl p-3 text-red-400 hover:bg-red-500/10 transition"
          >
            <span class="text-xl">🚪</span>
            <span class="font-medium">Déconnexion</span>
          </button>
        </div>
      </div>
    </nav>
  </div>
</template>
