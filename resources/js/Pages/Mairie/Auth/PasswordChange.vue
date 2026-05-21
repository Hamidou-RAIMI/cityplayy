<template>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-900 font-sans relative overflow-hidden flex items-center justify-center p-6">
    <!-- Arrière-plan stylisé pour la profondeur de champ -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/20 rounded-full blur-[120px] pointer-events-none"></div>
    
    <!-- Filigrane logo en arrière-plan -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
      <img src="/images/logo.png" alt="" class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-20 filter grayscale" />
    </div>

    <div class="bg-white/40 border border-white/50 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8 rounded-[2.5rem] max-w-md w-full space-y-6 relative z-10">
      <div class="text-center">
        <img src="/images/logo.png" alt="CityPlay Logo" class="h-16 w-auto mx-auto mb-4 rounded-xl shadow-[2px_2px_5px_rgba(163,177,198,0.25),-2px_-2px_5px_#ffffff] border border-white/50" />
        <h2 class="text-2xl font-black uppercase tracking-tight text-slate-800">Première Connexion</h2>
        <p class="text-xs text-slate-500 font-bold mt-1">Veuillez sécuriser votre compte en modifiant votre mot de passe.</p>
      </div>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="text-[10px] uppercase font-black tracking-widest text-slate-500 mb-1 block">Nouveau mot de passe</label>
          <input type="password" v-model="form.password" class="w-full bg-white/50 border border-white/50 rounded-2xl p-4 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400" required>
        </div>

        <div>
          <label class="text-[10px] uppercase font-black tracking-widest text-slate-500 mb-1 block">Confirmer le mot de passe</label>
          <input type="password" v-model="form.password_confirmation" class="w-full bg-white/50 border border-white/50 rounded-2xl p-4 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400" required>
        </div>

        <button type="submit" :disabled="form.processing" class="w-full bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-extrabold p-4 rounded-2xl text-xs uppercase tracking-wider shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all cursor-pointer disabled:opacity-50">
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