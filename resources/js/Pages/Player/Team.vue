<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['teams', 'createdTeams']);
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6">
      <header class="flex items-end justify-between flex-wrap gap-4">
        <h1 class="text-2xl font-semibold">👥 Équipe</h1>
        <Link
          :href="route('player.team.create')"
          class="rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition"
        >
          + Créer une équipe
        </Link>
      </header>

      <section v-if="teams && teams.length > 0" class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Mes équipes ({{ teams.length }})</h2>
        <div class="space-y-4">
          <div v-for="team in teams" :key="team.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-5">
            <h3 class="text-xl font-semibold text-white mb-2">{{ team.name }}</h3>
            <p class="text-neutral-400 text-sm mb-4">
              Ville : {{ team.environment?.name || 'Non affectée' }}
            </p>
            
            <div v-if="team.members && team.members.length > 0">
              <h4 class="text-sm font-semibold text-neutral-400 mb-3">Membres ({{ team.members.length }})</h4>
              <div class="flex flex-wrap gap-2">
                <span v-for="member in team.members" :key="member.id" class="rounded-full bg-neutral-800 px-3 py-1 text-sm text-neutral-300">
                  {{ member.name }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section v-if="createdTeams && createdTeams.length > 0" class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Équipes que j'ai créées ({{ createdTeams.length }})</h2>
        <div class="space-y-3">
          <div v-for="team in createdTeams" :key="team.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-4">
            <h3 class="font-semibold text-white">{{ team.name }}</h3>
            <p class="text-neutral-400 text-sm">
              Ville : {{ team.environment?.name || 'Non affectée' }}
            </p>
          </div>
        </div>
      </section>

      <section v-if="(!teams || teams.length === 0) && (!createdTeams || createdTeams.length === 0)" class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-8 text-center">
        <h2 class="text-lg font-semibold mb-4">Aucune équipe pour le moment</h2>
        <p class="text-neutral-500 mb-6">
          Créez une équipe ou rejoignez-en une pour commencer l'aventure !
        </p>
        <Link
          :href="route('player.team.create')"
          class="inline-flex rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition"
        >
          + Créer une équipe
        </Link>
      </section>
    </div>
  </PlayerLayout>
</template>
