<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6 text-slate-700">
      <header>
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Mon compte</span>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-800">👤 Mon Profil</h1>
      </header>

      <div class="grid gap-6 md:grid-cols-2">
        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-2">Avatar & Identité</h2>
          <div class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm text-center">
            <span class="text-3xl block mb-2">🧑‍🚀</span>
            <p class="text-slate-400 text-xs font-bold">Personnalisation bientôt disponible...</p>
          </div>
        </section>

        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-2">Statistiques de Jeu</h2>
          <div class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm text-center">
            <span class="text-3xl block mb-2">📊</span>
            <p class="text-slate-400 text-xs font-bold">Statistiques détaillées bientôt disponibles...</p>
          </div>
        </section>

        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-2">Historique des Aventures</h2>
          <div class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm text-center">
            <span class="text-3xl block mb-2">⏳</span>
            <p class="text-slate-400 text-xs font-bold">Historique bientôt disponible...</p>
          </div>
        </section>

        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-2">Paramètres de Compte</h2>
          <div class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm text-center">
            <span class="text-3xl block mb-2">⚙️</span>
            <p class="text-slate-400 text-xs font-bold">Préférences bientôt disponibles...</p>
          </div>
        </section>
      </div>
    </div>
  </PlayerLayout>
</template>
