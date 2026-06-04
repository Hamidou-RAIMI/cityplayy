<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import MairieLayout from '@/Layouts/MairieLayout.vue';

const props = defineProps(['enigma', 'locations']);

const form = ref({
  location_id: props.enigma.location_id,
  difficulty: props.enigma.difficulty,
  question_text: props.enigma.question_text,
  description: props.enigma.description || '',
  hint_text: props.enigma.hint_text || '',
  hints: props.enigma.hints && props.enigma.hints.length > 0 ? [...props.enigma.hints] : [''],
});

const processing = ref(false);

function addHint() {
  form.value.hints.push('');
}

function removeHint(index) {
  if (form.value.hints.length > 1) {
    form.value.hints.splice(index, 1);
  }
}

function submit() {
  processing.value = true;

  const hintsToSave = form.value.hints.filter(hint => hint.trim() !== '');

  router.put(route('mairie.enigmas.update', props.enigma.id), {
    ...form.value,
    hints: hintsToSave.length > 0 ? hintsToSave : null,
  }, {
    onFinish: () => {
      processing.value = false;
    },
  });
}
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Modifier l'énigme</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-8">
        <form @submit.prevent="submit" class="space-y-6">
          <div>
            <label class="text-sm font-medium text-neutral-400">Lieu *</label>
            <select
              v-model="form.location_id"
              required
              class="mt-1 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
            >
              <option value="" disabled>Sélectionner un lieu</option>
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                {{ loc.name }}
              </option>
            </select>
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Difficulté *</label>
            <select
              v-model="form.difficulty"
              required
              class="mt-1 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
            >
              <option value="enfant">Enfant</option>
              <option value="1">Niveau 1</option>
              <option value="2">Niveau 2</option>
              <option value="3">Niveau 3</option>
            </select>
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Question *</label>
            <textarea
              v-model="form.question_text"
              required
              rows="3"
              class="mt-1 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              placeholder="Entrez la question de l'énigme"
            ></textarea>
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Description</label>
            <textarea
              v-model="form.description"
              rows="3"
              class="mt-1 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              placeholder="Description complémentaire (optionnel)"
            ></textarea>
          </div>

          <div>
            <label class="text-sm font-medium text-neutral-400">Indice principal (optionnel)</label>
            <textarea
              v-model="form.hint_text"
              rows="2"
              class="mt-1 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
              placeholder="Indice principal"
            ></textarea>
          </div>

          <div>
            <div class="flex items-center justify-between mb-3">
              <label class="text-sm font-medium text-neutral-400">Indices supplémentaires</label>
              <button
                type="button"
                @click="addHint"
                class="rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-500 transition"
              >
                + Ajouter un indice
              </button>
            </div>
            <div class="space-y-3">
              <div v-for="(hint, index) in form.hints" :key="index" class="flex gap-3">
                <textarea
                  v-model="form.hints[index]"
                  rows="2"
                  class="flex-1 rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20"
                  :placeholder="`Indice ${index + 1}`"
                ></textarea>
                <button
                  v-if="form.hints.length > 1"
                  type="button"
                  @click="removeHint(index)"
                  class="rounded-full bg-red-600/20 px-4 py-2 text-sm font-semibold text-red-400 hover:bg-red-600/30 transition"
                >
                  - Retirer
                </button>
              </div>
            </div>
          </div>

          <div class="flex gap-3 pt-4">
            <button
              type="button"
              @click="router.back()"
              class="flex-1 rounded-full border border-neutral-700 bg-transparent px-6 py-3 text-sm font-semibold text-neutral-400 hover:border-neutral-600 hover:text-white transition"
            >
              Annuler
            </button>
            <button
              type="submit"
              :disabled="processing"
              class="flex-1 rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ processing ? 'Mise à jour en cours...' : 'Mettre à jour l\'énigme' }}
            </button>
          </div>
        </form>
      </section>
    </div>
  </MairieLayout>
</template>
