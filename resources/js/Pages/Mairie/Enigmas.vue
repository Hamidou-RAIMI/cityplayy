<script setup>
import { ref, computed } from 'vue';
import MairieLayout from '@/Layouts/MairieLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import { Puzzle, Plus, Edit, Trash2, ChevronDown, ChevronUp } from 'lucide-vue-next';

const props = defineProps(['enigmas', 'locations']);

const enigmaToDelete = ref(null);
const expandedEnigmaId = ref(null);

// Forms pour gérer les indices par énigme
const hintForms = ref({});

const deleteConfirmMessage = computed(() => {
  if (!enigmaToDelete.value) return '';
  return `Êtes-vous sûr de vouloir supprimer cette énigme ?`;
});

function openDeleteConfirm(enigma) {
  enigmaToDelete.value = enigma;
}

function confirmDelete() {
  if (enigmaToDelete.value) {
    router.delete(route('mairie.enigmas.destroy', enigmaToDelete.value.id));
    enigmaToDelete.value = null;
  }
}

function closeDeleteConfirm() {
  enigmaToDelete.value = null;
}

function toggleExpand(enigma) {
  if (expandedEnigmaId.value === enigma.id) {
    expandedEnigmaId.value = null;
  } else {
    expandedEnigmaId.value = enigma.id;
    // Initialiser le form pour cette énigme si pas déjà fait
    if (!hintForms.value[enigma.id]) {
      hintForms.value[enigma.id] = useForm({
        hint_text: enigma.hint_text || '',
        hints: enigma.hints && enigma.hints.length > 0 ? [...enigma.hints] : [''],
      });
    }
  }
}

function addHint(enigmaId) {
  hintForms.value[enigmaId].hints.push('');
}

function removeHint(enigmaId, index) {
  if (hintForms.value[enigmaId].hints.length > 1) {
    hintForms.value[enigmaId].hints.splice(index, 1);
  }
}

function saveHints(enigma) {
  const form = hintForms.value[enigma.id];
  const hintsToSave = form.hints.filter(hint => hint.trim() !== '');
  
  // On met à jour les données du formulaire avant l'envoi
  form.transform((data) => ({
    ...data,
    location_id: enigma.location_id,
    difficulty: enigma.difficulty,
    question_text: enigma.question_text,
    description: enigma.description || '',
    hints: hintsToSave.length > 0 ? hintsToSave : null,
    _method: 'PUT',
  })).post(route('mairie.enigmas.update', enigma.id), {
    preserveState: true,
    preserveScroll: true,
  });
}

function getDifficultyColor(difficulty) {
  switch(difficulty) {
    case 'enfant': return 'bg-emerald-100 text-emerald-600 border border-emerald-200 font-bold';
    case '1': return 'bg-cyan-100 text-cyan-600 border border-cyan-200 font-bold';
    case '2': return 'bg-amber-100 text-amber-600 border border-amber-200 font-bold';
    case '3': return 'bg-red-100 text-red-600 border border-red-200 font-bold';
    default: return 'bg-slate-100 text-slate-600 border border-slate-200 font-bold';
  }
}

function getDifficultyLabel(difficulty) {
  switch(difficulty) {
    case 'enfant': return 'Enfant';
    case '1': return 'Niveau 1';
    case '2': return 'Niveau 2';
    case '3': return 'Niveau 3';
    default: return difficulty;
  }
}
</script>

<template>
  <MairieLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600 mb-1">Gestion</p>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Énigmes</h1>
        </div>
        <Link
          :href="route('mairie.enigmas.create')"
          class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold text-xs px-6 py-3 rounded-2xl hover:from-cyan-400 hover:to-blue-500 transition shadow-lg shadow-cyan-500/20 cursor-pointer flex items-center gap-2"
        >
          <Plus class="h-4 w-4" />
          Créer une énigme
        </Link>
      </header>

      <div class="max-w-7xl mx-auto">
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <Puzzle class="h-6 w-6 text-cyan-600" />
            Liste des énigmes ({{ enigmas?.length || 0 }})
          </h2>

          <div v-if="enigmas && enigmas.length > 0" class="space-y-4">
            <div v-for="enigma in enigmas" :key="enigma.id" class="border-b border-white/40 pb-6 mb-2 last:border-0 last:pb-0">
              <div class="flex items-start gap-4 flex-wrap mb-3">
                <div v-if="enigma.question_image" class="flex-shrink-0">
                  <img
                    :src="enigma.question_image.startsWith('http') || enigma.question_image.startsWith('/storage/') ? enigma.question_image : '/storage/' + enigma.question_image"
                    :alt="enigma.question_text"
                    class="w-24 h-24 object-cover rounded-xl border border-white/50 shadow-sm"
                  />
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex items-center gap-3 flex-wrap">
                    <h3 class="text-lg font-bold text-slate-800">{{ enigma.question_text }}</h3>
                    <span :class="['inline-flex items-center rounded-xl px-3 py-1 text-xs', getDifficultyColor(enigma.difficulty)]">
                      {{ getDifficultyLabel(enigma.difficulty) }}
                    </span>
                  </div>
                  <p class="text-slate-500 font-bold text-sm mt-1">
                    Lieu : <span class="text-slate-700">{{ enigma.location?.name || 'Non affecté' }}</span>
                  </p>
                </div>
                <span class="text-slate-400 font-bold text-xs whitespace-nowrap">
                  {{ new Date(enigma.created_at).toLocaleDateString('fr-FR') }}
                </span>
              </div>

              <p v-if="enigma.description" class="text-slate-600 font-medium text-sm mb-4 bg-white/30 rounded-xl p-3 border border-white/40">
                {{ enigma.description }}
              </p>

              <!-- Section pour les indices (visible seulement si expandé) -->
              <div v-if="expandedEnigmaId === enigma.id" class="mb-4 bg-white/50 border border-white/50 shadow-sm rounded-2xl p-6">
                <h4 class="text-sm font-black uppercase tracking-widest text-slate-700 mb-4">Gestion des indices</h4>

                <!-- Indice principal -->
                <div class="mb-4">
                  <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Indice principal (optionnel)</label>
                  <textarea
                    v-model="hintForms[enigma.id].hint_text"
                    rows="2"
                    class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
                    placeholder="Indice principal"
                  ></textarea>
                </div>

                <!-- Indices supplémentaires -->
                <div class="mb-4">
                  <div class="flex items-center justify-between mb-3">
                    <label class="text-xs font-black uppercase tracking-widest text-slate-500">Indices supplémentaires</label>
                    <button
                      type="button"
                      @click="addHint(enigma.id)"
                      class="flex items-center gap-2 rounded-xl bg-white/50 border border-white/50 px-4 py-2 text-cyan-600 hover:text-cyan-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
                    >
                      <Plus class="h-4 w-4" />
                      Ajouter un indice
                    </button>
                  </div>
                  <div class="space-y-3">
                    <div v-for="(hint, index) in hintForms[enigma.id]?.hints" :key="index" class="flex gap-3">
                      <textarea
                        v-model="hintForms[enigma.id].hints[index]"
                        rows="2"
                        class="flex-1 w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
                        :placeholder="`Indice ${index + 1}`"
                      ></textarea>
                      <button
                        v-if="hintForms[enigma.id]?.hints.length > 1"
                        type="button"
                        @click="removeHint(enigma.id, index)"
                        class="rounded-xl bg-white/50 border border-red-200/50 px-4 py-2 text-red-500 hover:text-red-400 hover:bg-red-50 text-sm whitespace-nowrap font-bold transition"
                      >
                        <Trash2 class="h-4 w-4" />
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Bouton sauvegarder -->
                <div class="flex justify-end">
                  <button
                    type="button"
                    @click="saveHints(enigma)"
                    :disabled="hintForms[enigma.id]?.processing"
                    class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all disabled:opacity-50"
                  >
                    {{ hintForms[enigma.id]?.processing ? 'Sauvegarde en cours...' : 'Sauvegarder les indices' }}
                  </button>
                </div>
              </div>

              <!-- Actions -->
              <div class="flex items-center justify-end gap-3 mt-4">
                <button
                  type="button"
                  @click="toggleExpand(enigma)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-white/50 px-4 py-2 text-purple-600 hover:text-purple-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
                >
                  <component :is="expandedEnigmaId === enigma.id ? ChevronUp : ChevronDown" class="h-4 w-4" />
                  {{ expandedEnigmaId === enigma.id ? 'Masquer les indices' : 'Gérer les indices' }}
                </button>
                <Link
                  :href="route('mairie.enigmas.edit', enigma.id)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-white/50 px-4 py-2 text-cyan-600 hover:text-cyan-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
                >
                  <Edit class="h-4 w-4" />
                  Modifier
                </Link>
                <button
                  @click="openDeleteConfirm(enigma)"
                  class="flex items-center gap-2 rounded-lg bg-white/50 border border-red-200/50 px-4 py-2 text-red-500 hover:text-red-400 hover:bg-red-50 text-sm whitespace-nowrap font-bold transition"
                >
                  <Trash2 class="h-4 w-4" />
                  Supprimer
                </button>
              </div>
            </div>
          </div>

          <p v-else class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucune énigme pour le moment. Commencez par en créer une !
          </p>
        </div>
      </div>
    </div>

    <ConfirmDialog
      :show="enigmaToDelete !== null"
      title="Supprimer l'énigme"
      :message="deleteConfirmMessage"
      confirm-text="Supprimer"
      cancel-text="Annuler"
      :is-dangerous="true"
      @confirm="confirmDelete"
      @close="closeDeleteConfirm"
    />
  </MairieLayout>
</template>
