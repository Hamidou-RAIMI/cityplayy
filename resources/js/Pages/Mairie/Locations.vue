<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import MairieLayout from '@/Layouts/MairieLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { MapPin, Plus, Edit, Trash2 } from 'lucide-vue-next';

const props = defineProps(['locations', 'environments']);

const locationToDelete = ref(null);

const deleteConfirmMessage = computed(() => {
  if (!locationToDelete.value) return '';
  return `Êtes-vous sûr de vouloir supprimer ce lieu "${locationToDelete.value.name}" ? Toutes ses énigmes associées seront également supprimées.`;
});

function openDeleteConfirm(location) {
  locationToDelete.value = location;
}

function confirmDelete() {
  if (locationToDelete.value) {
    router.delete(route('mairie.locations.destroy', locationToDelete.value.id));
    locationToDelete.value = null;
  }
}

function closeDeleteConfirm() {
  locationToDelete.value = null;
}
function getImageUrl(path) {
  if (!path) return '';

  // URL complète
  if (path.startsWith('http')) {
    return path;
  }

  // Si le chemin contient déjà storage/
  if (path.startsWith('storage/')) {
    return '/' + path;
  }

  // Si le chemin contient /storage/
  if (path.startsWith('/storage/')) {
    return path;
  }

  // Cas normal
  return `/storage/${path}`;
}
</script>

<template>
  <MairieLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Lieux & Points d'intérêt</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Gestion des lieux de votre ville</p>
        </div>
        <Link
          :href="route('mairie.locations.create')"
          class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-xs px-6 py-3 rounded-2xl hover:from-cyan-400 hover:to-blue-500 transition shadow-lg shadow-cyan-500/20 cursor-pointer flex items-center gap-2"
        >
          <Plus class="h-4 w-4" />
          Ajouter un lieu
        </Link>
      </header>

      <div class="max-w-7xl mx-auto">
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <MapPin class="h-6 w-6 text-cyan-600" />
            Liste des lieux ({{ locations.length }})
          </h2>

          <div v-if="locations.length > 0" class="space-y-4">
            <div
              v-for="loc in locations"
              :key="loc.id"
              class="flex items-start justify-between gap-4 bg-white/20 p-5 rounded-2xl border border-white/40 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] hover:bg-white/30 transition"
            >
              <div class="flex items-start gap-4 flex-1 min-w-0">
                <div v-if="loc.image_path" class="flex-shrink-0">
                  <img
  :src="getImageUrl(loc.image_path)"
  :alt="loc.name"
  class="w-24 h-24 object-cover rounded-xl border border-white/50 shadow-sm"
/>
                </div>
                <div class="flex-1 min-w-0">
                  <h3 class="text-lg font-bold text-slate-800">{{ loc.name }}</h3>
                  <p class="text-sm text-slate-500 mt-1">
                    Environnement : {{ loc.environment?.name || 'Non affecté' }}
                  </p>
                  <p v-if="loc.description" class="text-sm text-slate-600 mt-2">
                    {{ loc.description }}
                  </p>
                  <p class="text-xs text-slate-400 mt-1">
                    {{ new Date(loc.created_at).toLocaleDateString('fr-FR') }}
                  </p>
                </div>
              </div>
              <div class="flex items-center gap-2 flex-shrink-0">
                <Link
                  :href="route('mairie.locations.edit', loc.id)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-white/50 px-4 py-2 text-cyan-600 hover:text-cyan-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
                >
                  <Edit class="h-4 w-4" />
                  Éditer
                </Link>
                <button
                  @click="openDeleteConfirm(loc)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-red-200/50 px-4 py-2 text-red-500 hover:text-red-400 hover:bg-red-50 text-sm whitespace-nowrap font-bold transition"
                >
                  <Trash2 class="h-4 w-4" />
                  Supprimer
                </button>
              </div>
            </div>
          </div>

          <p v-else class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucun lieu pour le moment. Commencez par en créer un !
          </p>
        </div>
      </div>
    </div>

    <ConfirmDialog
      :show="locationToDelete !== null"
      title="Supprimer le lieu"
      :message="deleteConfirmMessage"
      confirm-text="Supprimer"
      cancel-text="Annuler"
      :is-dangerous="true"
      @confirm="confirmDelete"
      @close="closeDeleteConfirm"
    />
  </MairieLayout>
</template>
