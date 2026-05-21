<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { Building2, Plus, Edit, Trash2, CheckCircle2, AlertTriangle } from 'lucide-vue-next';

const props = defineProps(['mairies']);

const mairieToDelete = ref(null);

const deleteConfirmMessage = computed(() => {
  if (!mairieToDelete.value) return '';
  return `Êtes-vous sûr de vouloir supprimer la mairie "${mairieToDelete.value.name}" ?`;
});

function openDeleteConfirm(mairie) {
  mairieToDelete.value = mairie;
}

function confirmDelete() {
  if (mairieToDelete.value) {
    router.delete(route('admin.mairies.destroy', mairieToDelete.value));
    mairieToDelete.value = null;
  }
}

function closeDeleteConfirm() {
  mairieToDelete.value = null;
}
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Gestion des mairies</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Ajouter, modifier ou supprimer des comptes mairie</p>
        </div>
        <Link
          :href="route('admin.mairies.create')"
          class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-xs px-6 py-3 rounded-2xl hover:from-cyan-400 hover:to-blue-500 transition shadow-lg shadow-cyan-500/20 cursor-pointer flex items-center gap-2"
        >
          <Plus class="h-4 w-4" />
          Nouvelle mairie
        </Link>
      </header>

      <div class="max-w-7xl mx-auto">
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <Building2 class="h-6 w-6 text-cyan-600" />
            Liste des mairies ({{ mairies.length }})
          </h2>

          <div v-if="mairies.length === 0" class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucune mairie pour le moment.
          </div>

          <div v-else class="space-y-4">
            <div
              v-for="mairie in mairies"
              :key="mairie.id"
              class="flex flex-col gap-4 bg-white/20 p-5 rounded-2xl border border-white/40 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] hover:bg-white/30 transition"
            >
              <div class="w-full">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <h3 class="text-lg font-bold text-slate-800">{{ mairie.name }}</h3>
                    <p class="text-sm text-slate-500 font-medium">{{ mairie.email }}</p>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold" :class="mairie.password_changed ? 'bg-emerald-500/10 text-emerald-600' : 'bg-amber-500/10 text-amber-600'">
                      <component :is="mairie.password_changed ? CheckCircle2 : AlertTriangle" class="h-3.5 w-3.5" />
                      {{ mairie.password_changed ? 'Mot de passe changé' : 'Mot de passe temporaire' }}
                    </span>
                  </div>
                </div>

                <div v-if="mairie.environments && mairie.environments.length > 0" class="mt-3 flex flex-wrap gap-2">
                  <span v-for="env in mairie.environments" :key="env.id" class="inline-flex items-center rounded-xl bg-white/50 border border-white/50 shadow-sm px-3 py-1 text-xs text-slate-600 font-bold">
                    {{ env.name }}
                  </span>
                </div>
              </div>

              <div class="flex items-center justify-end gap-3 mt-2">
                <Link
                  :href="route('admin.mairies.edit', mairie)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-white/50 px-4 py-2 text-cyan-600 hover:text-cyan-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
                >
                  <Edit class="h-4 w-4" />
                  Éditer
                </Link>
                <button
                  @click="openDeleteConfirm(mairie)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-red-200/50 px-4 py-2 text-red-500 hover:text-red-400 hover:bg-red-50 text-sm whitespace-nowrap font-bold transition"
                >
                  <Trash2 class="h-4 w-4" />
                  Supprimer
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Dialog for Delete -->
    <ConfirmDialog
      :show="mairieToDelete !== null"
      title="Supprimer la mairie"
      :message="deleteConfirmMessage"
      confirm-text="Supprimer"
      cancel-text="Annuler"
      :is-dangerous="true"
      @confirm="confirmDelete"
      @close="closeDeleteConfirm"
    />
  </AdminLayout>
</template>
