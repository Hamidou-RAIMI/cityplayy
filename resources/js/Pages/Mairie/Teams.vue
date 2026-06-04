<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';

const props = defineProps(['teams']);
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">👥 Équipes</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Équipes inscrites ({{ teams.length }})</h2>
        
        <div v-if="teams.length > 0" class="space-y-4">
          <div v-for="team in teams" :key="team.id" class="flex items-center justify-between gap-4 border-b border-neutral-800 pb-4 last:border-0 last:pb-0 flex-wrap">
            <div class="flex-1 min-w-0">
              <h3 class="text-lg font-semibold text-white">{{ team.name }}</h3>
              <p class="text-neutral-400 text-sm">
                Environnement : {{ team.environment?.name || 'Non affecté' }}
              </p>
              <p v-if="team.members" class="text-neutral-500 text-sm mt-1">
                {{ team.members.length }} membre(s)
              </p>
            </div>
            <div class="text-right">
              <span class="text-neutral-500 text-sm">
                {{ new Date(team.created_at).toLocaleDateString('fr-FR') }}
              </span>
            </div>
          </div>
        </div>
        
        <p v-else class="text-neutral-500">Aucune équipe pour le moment.</p>
      </section>
    </div>
  </MairieLayout>
</template>
