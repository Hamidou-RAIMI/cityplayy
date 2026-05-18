<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">📊 Dashboard</h1>
      </header>

      <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Statistiques</p>
          <p class="text-neutral-400 mt-2">Contenu à venir...</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Joueurs actifs</p>
          <p class="text-neutral-400 mt-2">Contenu à venir...</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Parcours populaires</p>
          <p class="text-neutral-400 mt-2">Contenu à venir...</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Activité temps réel</p>
          <p class="text-neutral-400 mt-2">Contenu à venir...</p>
        </div>
      </div>
    </div>
  </MairieLayout>
</template>
