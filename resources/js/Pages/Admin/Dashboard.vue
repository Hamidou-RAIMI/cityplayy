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
          <h1 class="text-2xl font-black text-slate-800">Tableau de bord</h1>
        </div>
        <Link
          :href="route('admin.mairies.create')"
          class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-sm font-extrabold text-white hover:from-cyan-300 hover:to-blue-400 shadow-[2px_2px_8px_rgba(163,177,198,0.35)] active:scale-95 transition-all"
        >
          + Nouvelle mairie
        </Link>
      </header>

      <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-[2.5rem] border border-white/50 bg-white/40 p-6 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <p class="text-xs uppercase tracking-[0.3em] font-bold text-slate-500">Mairies</p>
          <p class="mt-3 text-4xl font-black text-cyan-600">{{ stats.totalMairies }}</p>
        </div>
        <div class="rounded-[2.5rem] border border-white/50 bg-white/40 p-6 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <p class="text-xs uppercase tracking-[0.3em] font-bold text-slate-500">Joueurs</p>
          <p class="mt-3 text-4xl font-black text-purple-600">{{ stats.totalPlayers }}</p>
        </div>
        <div class="rounded-[2.5rem] border border-white/50 bg-white/40 p-6 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <p class="text-xs uppercase tracking-[0.3em] font-bold text-slate-500">Villes</p>
          <p class="mt-3 text-4xl font-black text-emerald-600">{{ stats.totalEnvironments }}</p>
        </div>
      </section>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/40 p-6 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-xl font-black text-slate-800">Liste des mairies</h2>
        <div class="mt-6 space-y-4">
          <div v-for="mairie in mairies" :key="mairie.id" class="flex flex-col gap-4 border-b border-white/40 pb-4 last:border-0 last:pb-0">
            <div class="w-full">
              <h3 class="text-lg font-bold text-slate-800">{{ mairie.name }}</h3>
              <p class="text-sm text-slate-500 font-medium">{{ mairie.email }}</p>
              <div v-if="mairie.environments && mairie.environments.length > 0" class="mt-2 flex flex-wrap gap-2">
                <span v-for="env in mairie.environments" :key="env.id" class="inline-flex items-center rounded-xl bg-white/50 border border-white/50 shadow-sm px-3 py-1 text-xs text-slate-600 font-bold">
                  {{ env.name }}
                </span>
              </div>
            </div>
            <div class="flex items-center justify-end gap-3 mt-2">
              <span class="text-xs whitespace-nowrap font-bold mr-auto" :class="mairie.password_changed ? 'text-emerald-600' : 'text-amber-500'">
                {{ mairie.password_changed ? 'Mot de passe changé' : 'Mot de passe temporaire' }}
              </span>
              <Link
                :href="route('admin.mairies.edit', mairie)"
                class="rounded-lg bg-white/50 border border-white/50 px-4 py-2 text-cyan-600 hover:text-cyan-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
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
          <div v-if="mairies.length === 0" class="text-center py-8 text-slate-500 font-bold">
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
