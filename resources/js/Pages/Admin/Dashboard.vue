<script setup>
import { router } from '@inertiajs/vue3';

function logout() {
  router.post('/logout');
}
</script>
<template>
  <div class="min-h-screen bg-slate-950 text-white p-6 font-sans">
    <header class="flex justify-between items-center mb-8 border-b border-neutral-800 pb-4">
      <div>
        <h1 class="text-2xl font-black tracking-tight text-purple-400">SUPER ADMIN PANEL</h1>
        <p class="text-xs text-neutral-400">Surveillance globale du réseau et des infrastructures mairies</p>
      </div>
      <button @click="logout" class="text-xs bg-red-500/10 text-red-400 border border-red-500/20 px-4 py-2 rounded-xl hover:bg-red-500 hover:text-white transition">Déconnexion</button>
    </header>

    <div class="bg-slate-900/60 border border-neutral-800 rounded-[2rem] p-6 max-w-xl">
      <h2 class="text-lg font-bold mb-4">Statut des licences Communes</h2>
      <div class="space-y-3 font-mono text-xs">
        <div class="flex justify-between border-b border-neutral-800 pb-2"><span>Paris Centre :</span><span class="text-emerald-400 font-bold">Actif</span></div>
        <div class="flex justify-between border-b border-neutral-800 pb-2"><span>Lyon Vieux-Lyon :</span><span class="text-emerald-400 font-bold">Actif</span></div>
        <div class="flex justify-between"><span>Marseille Phocée :</span><span class="text-red-400 font-bold">Expiré</span></div>
      </div>
    </div>
  </div>
</template>

