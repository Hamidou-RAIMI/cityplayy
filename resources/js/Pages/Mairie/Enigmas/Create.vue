<template>
  <div class="min-h-screen bg-slate-950 text-white p-6 font-sans">
    <div class="max-w-xl mx-auto bg-slate-900/60 border border-neutral-800 rounded-[2.5rem] p-8 shadow-2xl">
      
      <div class="mb-6">
        <h1 class="text-2xl font-black tracking-tight">Créer une Énigme</h1>
        <p class="text-xs text-neutral-400">Associez une énigme textuelle à l'un de vos points d'intérêt</p>
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Sélectionner le Lieu</label>
          <select v-model="form.location_id" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition" required>
            <option value="" disabled>Choisissez un point d'intérêt</option>
            <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
          </select>
          <p v-if="form.errors.location_id" class="text-xs text-red-400 mt-1">{{ form.errors.location_id }}</p>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Difficulté du Challenge</label>
          <select v-model="form.difficulty" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition" required>
            <option value="enfant">Enfant</option>
            <option value="1">Niveau 1 (Facile)</option>
            <option value="2">Niveau 2 (Intermédiaire)</option>
            <option value="3">Niveau 3 (Expert)</option>
          </select>
          <p v-if="form.errors.difficulty" class="text-xs text-red-400 mt-1">{{ form.errors.difficulty }}</p>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Texte de l'Énigme</label>
          <textarea v-model="form.question_text" rows="3" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition resize-none" placeholder="Ex: Je porte une couronne de bronze et veille sur la lagune..." required></textarea>
          <p v-if="form.errors.question_text" class="text-xs text-red-400 mt-1">{{ form.errors.question_text }}</p>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Indice de secours</label>
          <input type="text" v-model="form.hint_text" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition" placeholder="Regardez près des drapeaux officiels..." required />
          <p v-if="form.errors.hint_text" class="text-xs text-red-400 mt-1">{{ form.errors.hint_text }}</p>
        </div>

        <button type="submit" :disabled="form.processing" class="w-full bg-white text-slate-950 font-bold py-4 rounded-xl text-sm transition active:scale-[0.98] disabled:opacity-50 shadow-lg">
          {{ form.processing ? 'Publication...' : 'Publier l\'Énigme' }}
        </button>
      </form>

    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

defineProps({
  locations: Array
});

const form = useForm({
  location_id: '',
  difficulty: '1',
  question_text: '',
  hint_text: '',
});

function submit() {
  form.post(route('mairie.enigmas.store'));
}
</script>