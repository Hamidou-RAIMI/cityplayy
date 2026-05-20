<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const props = defineProps(['mairies', 'stats']);

const showConfirmDialog = ref(false);
const mairieToDelete = ref(null);

function openDeleteConfirm(mairie) {
  mairieToDelete.value = mairie;
  showConfirmDialog.value = true;
}

function confirmDelete() {
  if (mairieToDelete.value) {
    router.delete(route('admin.mairies.destroy', mairieToDelete.value));
    showConfirmDialog.value = false;
    mairieToDelete.value = null;
  }
}

function closeConfirmDialog() {
  showConfirmDialog.value = false;
  mairieToDelete.value = null;
}
</script>

<template>
  <AdminLayout>
    <div class="space-y-6">
      <header class="flex items-end justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-2xl font-semibold">Tableau de bord</h1>
        </div>
        <Link
          :href="route('admin.mairies.create')"
          class="rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition"
        >
          + Nouvelle mairie
        </Link>
      </header>

      <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Mairies</p>
          <p class="mt-3 text-4xl font-bold text-cyan-400">{{ stats.totalMairies }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Joueurs</p>
          <p class="mt-3 text-4xl font-bold text-purple-400">{{ stats.totalPlayers }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Villes</p>
          <p class="mt-3 text-4xl font-bold text-emerald-400">{{ stats.totalEnvironments }}</p>
        </div>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-xl font-semibold">Liste des mairies</h2>
        <div class="mt-6 space-y-4">
          <div v-for="mairie in mairies" :key="mairie.id" class="flex items-center justify-between gap-4 border-b border-neutral-800 pb-4 last:border-0 last:pb-0 flex-wrap">
            <div class="flex-1 min-w-0">
              <h3 class="text-lg font-semibold">{{ mairie.name }}</h3>
              <p class="text-sm text-neutral-400">{{ mairie.email }}</p>
              <div v-if="mairie.environments && mairie.environments.length > 0" class="mt-2 flex flex-wrap gap-2">
                <span v-for="env in mairie.environments" :key="env.id" class="inline-flex items-center rounded-full bg-slate-800 px-3 py-1 text-xs text-neutral-300">
                  {{ env.name }}
                </span>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-xs whitespace-nowrap" :class="mairie.password_changed ? 'text-emerald-400' : 'text-amber-400'">
                {{ mairie.password_changed ? 'Mot de passe changé' : 'Mot de passe temporaire' }}
              </span>
              <Link
                :href="route('admin.mairies.edit', mairie)"
                class="text-cyan-400 hover:text-cyan-300 text-sm whitespace-nowrap"
              >
                Éditer
              </Link>
              <button
                @click="openDeleteConfirm(mairie)"
                class="text-red-400 hover:text-red-300 text-sm whitespace-nowrap"
              >
                Supprimer
              </button>
            </div>
          </div>
          <div v-if="mairies.length === 0" class="text-center py-8 text-neutral-500">
            Aucune mairie pour le moment.
          </div>
        </div>
      </section>
    </div>

    <ConfirmDialog
      :show="showConfirmDialog"
      title="Supprimer la mairie"
      message="Êtes-vous sûr de vouloir supprimer cette mairie et tous ses environnements ? Cette action est irréversible."
      confirm-text="Supprimer"
      cancel-text="Annuler"
      :is-dangerous="true"
      @confirm="confirmDelete"
      @close="closeConfirmDialog"
    />
  </AdminLayout>
</template>
