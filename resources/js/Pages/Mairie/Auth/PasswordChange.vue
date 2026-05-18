<template>
  <div class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-6">
    <div class="bg-slate-900/50 border border-white/5 p-8 rounded-[2.5rem] max-w-md w-full space-y-6">
      <div>
        <h2 class="text-2xl font-black uppercase tracking-tight">Première Connexion</h2>
        <p class="text-xs text-neutral-400 mt-1">Veuillez sécuriser votre compte en modifiant votre mot de passe.</p>
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="text-[10px] uppercase font-bold tracking-widest text-neutral-500">Nouveau mot de passe</label>
          <input type="password" v-model="form.password" class="w-full bg-slate-950 border border-white/10 rounded-2xl p-4 mt-2 text-sm focus:border-cyan-500 outline-none transition" required>
        </div>

        <div>
          <label class="text-[10px] uppercase font-bold tracking-widest text-neutral-500">Confirmer le mot de passe</label>
          <input type="password" v-model="form.password_confirmation" class="w-full bg-slate-950 border border-white/10 rounded-2xl p-4 mt-2 text-sm focus:border-cyan-500 outline-none transition" required>
        </div>

        <button type="submit" :disabled="form.processing" class="w-full bg-white text-slate-950 font-bold p-4 rounded-2xl text-xs uppercase tracking-wider hover:scale-[1.02] transition cursor-pointer disabled:opacity-50">
          Mettre à jour mon compte
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.post(route('mairie.password.update'));
};
</script>