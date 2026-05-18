<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environments', 'stats']);
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">📊 Dashboard</h1>
      </header>

      <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Lieux</p>
          <p class="mt-3 text-4xl font-bold text-cyan-400">{{ stats.totalLocations }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Énigmes</p>
          <p class="mt-3 text-4xl font-bold text-purple-400">{{ stats.totalEnigmas }}</p>
        </div>
        <div class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
          <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Équipes</p>
          <p class="mt-3 text-4xl font-bold text-emerald-400">{{ stats.totalTeams }}</p>
        </div>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <div class="flex items-end justify-between mb-4 flex-wrap gap-3">
          <h2 class="text-lg font-semibold">Vos environnements ({{ environments.length }})</h2>
        </div>
        
        <div v-if="environments.length > 0" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
          <div v-for="env in environments" :key="env.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-4">
            <h3 class="font-semibold text-white">{{ env.name }}</h3>
            <p class="text-neutral-500 text-xs mt-2">
              Conservation : {{ env.data_retention_days }} jours
            </p>
            <p class="text-neutral-500 text-xs mt-1">
              Créé le {{ new Date(env.created_at).toLocaleDateString('fr-FR') }}
            </p>
          </div>
        </div>
        
        <p v-else class="text-neutral-500">Aucun environnement pour le moment.</p>
      </section>
    </div>
  </MairieLayout>
</template>
