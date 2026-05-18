<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environments', 'playerTeams']);
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">🏠 Accueil</h1>
      </header>

      <section v-if="playerTeams && playerTeams.length > 0" class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Mes équipes ({{ playerTeams.length }})</h2>
        <div class="space-y-3">
          <div v-for="team in playerTeams" :key="team.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-4">
            <h3 class="font-semibold text-white">{{ team.name }}</h3>
            <p class="text-neutral-400 text-sm">
              Ville : {{ team.environment?.name || 'Non affectée' }}
            </p>
          </div>
        </div>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Villes disponibles ({{ environments?.length || 0 }})</h2>
        <div v-if="environments && environments.length > 0" class="grid gap-4 md:grid-cols-2">
          <div v-for="env in environments" :key="env.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-4">
            <h3 class="text-lg font-semibold text-white">{{ env.name }}</h3>
            <p class="text-neutral-400 text-sm mt-1">
              Mairie : {{ env.mairie?.name || 'Non renseigné' }}
            </p>
            <p class="text-neutral-500 text-xs mt-2">
              {{ env.locations?.length || 0 }} lieux disponibles
            </p>
            <Link
              :href="route('player.map')"
              class="mt-4 inline-flex rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-500 transition"
            >
              Explorer la carte
            </Link>
          </div>
        </div>
        <p v-else class="text-neutral-500">
          Aucune ville disponible pour le moment.
        </p>
      </section>
    </div>
  </PlayerLayout>
</template>
