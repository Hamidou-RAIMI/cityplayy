<script setup>
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Plus, Trash2 } from 'lucide-vue-next';

const props = defineProps(['enigma', 'locations']);

const form = useForm({
  location_id: props.enigma.location_id,
  difficulty: props.enigma.difficulty,
  question_text: props.enigma.question_text,
  description: props.enigma.description || '',
  hint_text: props.enigma.hint_text || '',
  hints: props.enigma.hints && props.enigma.hints.length > 0 ? [...props.enigma.hints] : [''],
});

function addHint() {
  form.hints.push('');
}

function removeHint(index) {
  if (form.hints.length > 1) {
    form.hints.splice(index, 1);
  }
}

function submit() {
  const hintsToSave = form.hints.filter(hint => hint.trim() !== '');
  form.transform((data) => ({
    ...data,
    hints: hintsToSave.length > 0 ? hintsToSave : null,
    _method: 'PUT',
  })).post(route('mairie.enigmas.update', props.enigma.id));
}
</script>

<template>
  <MairieLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <div class="max-w-3xl mx-auto space-y-6">
        <header>
          <Link
            :href="route('mairie.enigmas')"
            class="text-sm font-bold text-slate-500 hover:text-slate-800 transition mb-4 inline-flex items-center gap-2"
          >
            ← Retour sur la liste des énigmes
          </Link>
          <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600">Énigmes</p>
          <h1 class="mt-2 text-3xl font-black text-slate-800">Modifier l'énigme</h1>
        </header>

        <form @submit.prevent="submit" class="space-y-6 rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8">

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Lieu *</label>
            <select
              v-model="form.location_id"
              required
              class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all"
            >
              <option value="" disabled>Sélectionner un lieu</option>
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">
                {{ loc.name }}
              </option>
            </select>
            <p v-if="form.errors.location_id" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.location_id }}</p>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Difficulté *</label>
            <select
              v-model="form.difficulty"
              required
              class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all"
            >
              <option value="enfant">Enfant</option>
              <option value="1">Niveau 1</option>
              <option value="2">Niveau 2</option>
              <option value="3">Niveau 3</option>
            </select>
            <p v-if="form.errors.difficulty" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.difficulty }}</p>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Question *</label>
            <textarea
              v-model="form.question_text"
              required
              rows="3"
              class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
              placeholder="Entrez la question de l'énigme"
            ></textarea>
            <p v-if="form.errors.question_text" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.question_text }}</p>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Description</label>
            <textarea
              v-model="form.description"
              rows="3"
              class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
              placeholder="Description complémentaire (optionnel)"
            ></textarea>
            <p v-if="form.errors.description" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.description }}</p>
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Indice principal (optionnel)</label>
            <textarea
              v-model="form.hint_text"
              rows="2"
              class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
              placeholder="Indice principal"
            ></textarea>
            <p v-if="form.errors.hint_text" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.hint_text }}</p>
          </div>

          <div>
            <div class="flex items-center justify-between mb-3">
              <label class="text-xs font-black uppercase tracking-widest text-slate-500">Indices supplémentaires</label>
              <button
                type="button"
                @click="addHint"
                class="flex items-center gap-2 rounded-xl bg-white/50 border border-white/50 px-4 py-2 text-cyan-600 hover:text-cyan-500 hover:shadow-sm text-sm whitespace-nowrap font-bold transition"
              >
                <Plus class="h-4 w-4" />
                Ajouter un indice
              </button>
            </div>
            <div class="space-y-3">
              <div v-for="(hint, index) in form.hints" :key="index" class="flex gap-3">
                <textarea
                  v-model="form.hints[index]"
                  rows="2"
                  class="flex-1 w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none"
                  :placeholder="`Indice ${index + 1}`"
                ></textarea>
                <button
                  v-if="form.hints.length > 1"
                  type="button"
                  @click="removeHint(index)"
                  class="rounded-xl bg-white/50 border border-red-200/50 px-4 py-2 text-red-500 hover:text-red-400 hover:bg-red-50 text-sm whitespace-nowrap font-bold transition"
                >
                  <Trash2 class="h-4 w-4" />
                </button>
              </div>
            </div>
          </div>

          <div class="pt-4 flex justify-end gap-3">
            <Link
              :href="route('mairie.enigmas')"
              class="rounded-xl border border-white/50 bg-white/40 px-6 py-3 text-xs font-black uppercase tracking-wider text-slate-600 hover:bg-white/60 shadow-sm active:scale-95 transition-all"
            >
              Annuler
            </Link>
            <button type="submit" :disabled="form.processing" class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all disabled:opacity-50">
              {{ form.processing ? 'Mise à jour en cours...' : 'Mettre à jour l\'énigme' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </MairieLayout>
</template>
