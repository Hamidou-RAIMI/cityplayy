<template>
  <div class="min-h-screen bg-slate-950 text-white p-6 font-sans">
    <div class="max-w-xl mx-auto bg-slate-900/60 border border-neutral-800 rounded-[2.5rem] p-8 shadow-2xl">
      
      <div class="mb-6">
        <h1 class="text-2xl font-black tracking-tight">Ajouter un Point d'Intérêt</h1>
        <p class="text-xs text-neutral-400">Enregistrez un nouveau lieu géospatial pour votre commune</p>
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Nom du Lieu</label>
          <input type="text" v-model="form.name" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition" placeholder="Ex: Place Amazon" required />
          <p v-if="form.errors.name" class="text-xs text-red-400 mt-1">{{ form.errors.name }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Latitude</label>
            <input type="number" step="any" v-model="form.latitude" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm font-mono text-white focus:outline-none focus:border-cyan-500/50 transition" placeholder="6.3708" required />
            <p v-if="form.errors.latitude" class="text-xs text-red-400 mt-1">{{ form.errors.latitude }}</p>
          </div>
          <div>
            <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Longitude</label>
            <input type="number" step="any" v-model="form.longitude" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm font-mono text-white focus:outline-none focus:border-cyan-500/50 transition" placeholder="2.3925" required />
            <p v-if="form.errors.longitude" class="text-xs text-red-400 mt-1">{{ form.errors.longitude }}</p>
          </div>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Ordre d'activation (Étape n°)</label>
          <input type="number" v-model="form.order" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition" placeholder="1" required />
          <p v-if="form.errors.order" class="text-xs text-red-400 mt-1">{{ form.errors.order }}</p>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Photo du Lieu (Optionnelle)</label>
          <input type="file" @change="handleFileChange" accept="image/*" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition file:mr-4 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-cyan-500/10 file:text-cyan-400 hover:file:bg-cyan-500/20" />
          <p v-if="form.errors.image" class="text-xs text-red-400 mt-1">{{ form.errors.image }}</p>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Description Courte / Indication</label>
          <textarea v-model="form.description" rows="2" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition resize-none" placeholder="Description rapide du lieu..." required></textarea>
          <p v-if="form.errors.description" class="text-xs text-red-400 mt-1">{{ form.errors.description }}</p>
        </div>

        <div>
          <label class="text-xs font-bold uppercase tracking-wider text-neutral-400 px-1">Histoire / Anecdotes du Lieu</label>
          <textarea v-model="form.history" rows="4" class="w-full bg-slate-950 border border-neutral-800 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-500/50 transition resize-none" placeholder="Histoire complète ou secrets culturels de ce lieu..." required></textarea>
          <p v-if="form.errors.history" class="text-xs text-red-400 mt-1">{{ form.errors.history }}</p>
        </div>

        <button type="submit" :disabled="form.processing" class="w-full bg-white text-slate-950 font-bold py-4 rounded-xl text-sm transition active:scale-[0.98] disabled:opacity-50 shadow-lg">
          {{ form.processing ? 'Enregistrement...' : 'Enregistrer le Lieu' }}
        </button>
      </form>

    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  order: '',
  latitude: '',
  longitude: '',
  description: '',
  history: '',
  image: null,
});

function handleFileChange(event) {
  form.image = event.target.files[0];
}

function submit() {
  form.post(route('mairie.locations.store'));
}
</script>