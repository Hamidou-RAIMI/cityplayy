<template>
  <div class="min-h-screen bg-slate-950 text-white flex flex-col justify-between p-6 font-sans relative overflow-hidden">
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl pointers-events-none"></div>

    <header class="flex justify-between items-center py-2 relative z-10">
      <h1 class="text-xl font-black tracking-tight bg-gradient-to-r from-white to-neutral-500 bg-clip-text text-transparent">CITYPLAY</h1>
      <Link href="/login" class="text-xs font-bold bg-slate-900 border border-neutral-800 px-4 py-2 rounded-xl hover:border-neutral-700 transition">
        Connexion
      </Link>
    </header>

    <main class="flex flex-col items-center text-center my-auto relative z-10 max-w-sm mx-auto space-y-6">
      <div class="space-y-3">
        <span class="text-[10px] font-bold uppercase tracking-widest text-cyan-400 bg-cyan-500/5 border border-cyan-500/10 px-3 py-1 rounded-full">
          Exploration Urbaine GPS
        </span>
        <h2 class="text-4xl font-black tracking-tight leading-none">
          Redécouvre ta ville par le jeu.
        </h2>
        <p class="text-xs text-neutral-400 leading-relaxed px-4">
          Arpente les rues, résous les énigmes historiques et valide tes positions grâce au radar GPS anti-triche.
        </p>
      </div>

      <Link href="/login" class="w-full bg-white text-slate-950 font-bold py-4 rounded-2xl text-sm transition active:scale-[0.98] shadow-xl text-center block">
        Commencer l'Aventure
      </Link>
    </main>

    <footer class="text-center py-2 relative z-10">
      <p class="text-[10px] text-neutral-600 font-mono">© 2026 CITYPLAY. Tous droits réservés.</p>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>