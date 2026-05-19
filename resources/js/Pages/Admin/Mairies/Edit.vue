<template>
  <div class="min-h-screen bg-slate-950 text-white px-4 py-6">
    <div class="max-w-2xl mx-auto space-y-6">
      <header>
        <Link
          :href="route('admin.dashboard')"
          class="text-sm text-neutral-400 hover:text-white transition mb-4 inline-flex items-center gap-2"
        >
          ← Retour au tableau de bord
        </Link>
        <p class="text-xs uppercase tracking-[0.35em] text-neutral-500">Super Admin</p>
        <h1 class="mt-2 text-3xl font-semibold">Modifier la mairie</h1>
      </header>

      <form @submit.prevent="submit" class="space-y-6 rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-8">
        <div class="space-y-4">
          <h2 class="text-lg font-semibold text-cyan-400">Informations de la mairie</h2>
          
          <div>
            <label class="text-sm text-neutral-400">Nom de la mairie</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="mt-2 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none"
              placeholder="Ex: Mairie de cotonou"
            />
          </div>

          <div>
            <label class="text-sm text-neutral-400">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="mt-2 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none"
              placeholder="mairie@exemple.com"
            />
          </div>
        </div>

        <div class="h-px bg-neutral-800" />

        <div class="space-y-4">
          <h2 class="text-lg font-semibold text-purple-400">Environnement associé</h2>

          <div>
            <label class="text-sm text-neutral-400">Nom de la ville/environnement</label>
            <input
              v-model="form.environment_name"
              type="text"
              required
              class="mt-2 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none"
              placeholder="Ex: cotonou"
            />
          </div>

          <div>
            <label class="text-sm text-neutral-400">Durée de conservation des données (jours)</label>
            <input
              v-model.number="form.data_retention_days"
              type="number"
              min="1"
              required
              class="mt-2 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none"
              placeholder="30"
            />
          </div>

          <div>
            <label class="text-sm text-neutral-400">Message de conclusion</label>
            <textarea
              v-model="form.conclusion_message"
              required
              rows="4"
              class="mt-2 w-full rounded-xl border border-neutral-700 bg-slate-950/70 px-4 py-3 text-white placeholder-neutral-600 focus:border-cyan-500 focus:outline-none"
              placeholder="Message affiché à la fin du parcours..."
            />
          </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
          <Link
            :href="route('admin.dashboard')"
            class="rounded-full border border-neutral-700 bg-slate-950/70 px-6 py-3 text-sm text-neutral-300 hover:border-neutral-600 transition"
          >
            Annuler
          </Link>
          <button
            type="submit"
            :disabled="processing"
            class="rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ processing ? 'Mise à jour...' : 'Mettre à jour' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { router, Link } from '@inertiajs/vue3';

const props = defineProps(['mairie', 'environment']);

const processing = ref(false);
const form = ref({
  name: props.mairie.name,
  email: props.mairie.email,
  environment_name: props.environment?.name || '',
  data_retention_days: props.environment?.data_retention_days || 30,
  conclusion_message: props.environment?.conclusion_message || '',
});

function submit() {
  processing.value = true;
  router.put(route('admin.mairies.update', props.mairie), form.value, {
    onFinish: () => {
      processing.value = false;
    },
  });
}
</script>
