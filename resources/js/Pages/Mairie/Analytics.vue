<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';

const props = defineProps(['stats']);
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">📈 Analytics</h1>
      </header>

      <section class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Lieux</p>
          <p class="mt-3 text-3xl font-bold text-cyan-400">{{ stats.totalLocations }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Énigmes</p>
          <p class="mt-3 text-3xl font-bold text-purple-400">{{ stats.totalEnigmas }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Équipes</p>
          <p class="mt-3 text-3xl font-bold text-emerald-400">{{ stats.totalTeams }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Joueurs</p>
          <p class="mt-3 text-3xl font-bold text-yellow-400">{{ stats.totalPlayers }}</p>
        </div>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Statistiques détaillées</h2>
        <p class="text-neutral-400">Contenu à venir : graphiques, heatmaps, engagement...</p>
      </section>
    </div>
  </MairieLayout>
</template>
