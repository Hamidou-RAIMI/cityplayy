<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const showingMenu = ref(false);

function logout() {
  router.post(route('logout'));
}
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-white">
    <!-- Navigation -->
    <nav class="border-b border-neutral-800 bg-slate-950/95 backdrop-blur-sm">
      <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <!-- Logo -->
          <div class="flex items-center">
            <Link :href="route('player.home')" class="flex items-center gap-2">
              <div class="h-8 w-8 rounded-full bg-cyan-600 flex items-center justify-center">
                <span class="text-sm font-bold">CP</span>
              </div>
              <span class="text-lg font-semibold text-white">CityPlayy</span>
            </Link>
          </div>

          <!-- User & Logout (Desktop) -->
          <div class="hidden md:flex items-center gap-4">
            <div class="flex items-center gap-3 rounded-full border border-neutral-800 bg-slate-900/60 px-4 py-2">
              <div class="h-8 w-8 rounded-full bg-purple-600 flex items-center justify-center">
                <span class="text-sm font-semibold">{{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}</span>
              </div>
              <span class="text-sm text-neutral-300">{{ $page.props.auth.user.name }}</span>
            </div>
            <button
              @click="logout"
              class="rounded-full border border-red-500/20 bg-red-500/10 px-4 py-2 text-sm text-white hover:bg-red-500/20 transition"
            >
              Déconnexion
            </button>
          </div>

          <!-- Mobile Menu Button -->
          <div class="flex md:hidden">
            <button
              @click="showingMenu = !showingMenu"
              class="inline-flex items-center justify-center rounded-md p-2 text-neutral-400 hover:bg-neutral-800 hover:text-white transition"
            >
              <svg v-if="!showingMenu" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <svg v-else class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div v-if="showingMenu" class="md:hidden border-t border-neutral-800">
        <div class="mx-auto max-w-6xl px-4 py-4 space-y-3">
          <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-purple-600 flex items-center justify-center">
              <span class="text-sm font-semibold">{{ $page.props.auth.user.name?.charAt(0).toUpperCase() }}</span>
            </div>
            <div>
              <div class="text-sm font-semibold">{{ $page.props.auth.user.name }}</div>
              <div class="text-xs text-neutral-500">{{ $page.props.auth.user.email }}</div>
            </div>
          </div>
          <button
            @click="logout"
            class="w-full text-left rounded-lg border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400 hover:bg-red-500/20 transition"
          >
            Déconnexion
          </button>
        </div>
      </div>
    </nav>

    <!-- Page Content -->
    <main class="px-4 py-6">
      <div class="mx-auto max-w-6xl">
        <slot />
      </div>
    </main>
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
