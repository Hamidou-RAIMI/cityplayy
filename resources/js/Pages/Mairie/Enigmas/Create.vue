<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import MairieLayout from '@/Layouts/MairieLayout.vue';

const props = defineProps(['locations']);

const form = ref({
  location_id: null,
  difficulty: '1',
  question_text: '',
  description: '',
  hint_text: '',
  hints: [''],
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

  router.post(route('mairie.enigmas.store'), {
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
    <div class="max-w-2xl mx-auto space-y-6">
      <header>
        <Link
          :href="route('mairie.dashboard')"
          class="text-sm font-bold text-slate-500 hover:text-slate-800 transition mb-4 inline-flex items-center gap-2"
        >
          ← Retour au tableau de bord
        </Link>
        <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600">Énigmes</p>
        <h1 class="mt-2 text-3xl font-black text-slate-800">Créer une énigme</h1>
      </header>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8">
        <form @submit.prevent="submit" class="space-y-6">
          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Lieu *</label>
            <select
              v-model="form.location_id"
              required
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all"
            >
              <option value="" disabled>Sélectionner un lieu</option>
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                {{ loc.name }}
              </option>
            </select>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Difficulté *</label>
            <select
              v-model="form.difficulty"
              required
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all"
            >
              <option value="enfant">Enfant</option>
              <option value="1">Niveau 1</option>
              <option value="2">Niveau 2</option>
              <option value="3">Niveau 3</option>
            </select>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Question *</label>
            <textarea
              v-model="form.question_text"
              required
              rows="3"
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
              placeholder="Entrez la question de l'énigme"
            ></textarea>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Description</label>
            <textarea
              v-model="form.description"
              rows="3"
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
              placeholder="Description complémentaire (optionnel)"
            ></textarea>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Indice principal (optionnel)</label>
            <textarea
              v-model="form.hint_text"
              rows="2"
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
              placeholder="Indice principal"
            ></textarea>
          </div>

          <div>
            <div class="flex items-center justify-between mb-3 px-1">
              <label class="text-xs font-black uppercase tracking-widest text-slate-500">Indices supplémentaires</label>
              <button
                type="button"
                @click="addHint"
                class="rounded-xl border border-white/50 bg-white/50 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-cyan-600 hover:bg-white/80 shadow-sm active:scale-95 transition-all"
              >
                + Ajouter
              </button>
            </div>
            <div class="space-y-3">
              <div v-for="(hint, index) in form.hints" :key="index" class="flex gap-3 items-start">
                <textarea
                  v-model="form.hints[index]"
                  rows="2"
                  class="flex-1 rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
                  :placeholder="`Indice ${index + 1}`"
                ></textarea>
                <button
                  v-if="form.hints.length > 1"
                  type="button"
                  @click="removeHint(index)"
                  class="mt-1 rounded-xl bg-red-50/50 border border-red-200/50 px-4 py-3 text-[10px] font-black uppercase tracking-widest text-red-500 hover:bg-red-100 hover:border-red-300 shadow-sm active:scale-95 transition-all"
                >
                  Retirer
                </button>
              </div>
            </div>
          </div>

          <div class="flex justify-end gap-3 pt-4">
            <button
              type="button"
              @click="router.back()"
              class="rounded-xl border border-white/50 bg-white/40 px-6 py-3 text-xs font-black uppercase tracking-wider text-slate-600 hover:bg-white/60 shadow-sm active:scale-95 transition-all"
            >
              Annuler
            </button>
            <button
              type="submit"
              :disabled="processing"
              class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ processing ? 'Création en cours...' : 'Créer l\'énigme' }}
            </button>
          </div>
        </form>
      </section>
    </div>
  </MairieLayout>
</template>
