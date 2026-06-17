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

<template>
  <AdminLayout>
    <div class="max-w-2xl mx-auto space-y-6">
      <header>
        <Link
          :href="route('admin.dashboard')"
          class="text-sm font-bold text-slate-500 hover:text-slate-800 transition mb-4 inline-flex items-center gap-2"
        >
          ← Retour au tableau de bord
        </Link>
        <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600">Super Admin</p>
        <h1 class="mt-2 text-3xl font-black text-slate-800">Modifier la mairie</h1>
      </header>

      <form @submit.prevent="submit" class="space-y-4 p-x-8 rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8 bg-blue-300">
        <div class="space-y-4">
          <h2 class="text-lg font-black text-cyan-600">Informations de la mairie</h2>
          
          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Nom de la mairie</label>
            <input
              v-model="form.name"
              type="text"
              required
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
              placeholder="Ex: Mairie de cotonou"
            />
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
              placeholder="mairie@exemple.com"
            />
          </div>
        </div>

        <div class="h-px bg-white/40" />

        <div class="space-y-4">
          <h2 class="text-lg font-black text-purple-600">Environnement associé</h2>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Nom de la ville/environnement</label>
            <input
              v-model="form.environment_name"
              type="text"
              required
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
              placeholder="Ex: cotonou"
            />
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Durée de conservation des données (jours)</label>
            <input
              v-model.number="form.data_retention_days"
              type="number"
              min="1"
              required
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
              placeholder="30"
            />
          </div>

          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Message de conclusion</label>
            <textarea
              v-model="form.conclusion_message"
              required
              rows="4"
              class="mt-1 w-full rounded-xl border border-white/50 bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
              placeholder="Message affiché à la fin du parcours..."
            />
          </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
          <Link
            :href="route('admin.dashboard')"
            class="rounded-xl border border-white/50 bg-white/40 px-6 py-3 text-xs font-black uppercase tracking-wider text-slate-600 hover:bg-white/60 shadow-sm active:scale-95 transition-all"
          >
            Annuler
          </Link>
          <button
            type="submit"
            :disabled="processing"
            class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ processing ? 'Mise à jour...' : 'Mettre à jour' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

