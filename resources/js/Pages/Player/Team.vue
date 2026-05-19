<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['teams', 'createdTeams']);
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6 text-slate-700">
      <header class="flex items-end justify-between flex-wrap gap-4">
        <div>
          <h1 class="text-3xl font-black tracking-tight text-slate-800">👥 Équipes</h1>
          <p class="text-sm text-slate-400 mt-1 font-bold">Gérez vos équipes et vos membres</p>
        </div>
        <Link
          :href="route('player.team.create')"
          class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition duration-200 active:scale-95"
        >
          + Créer une équipe
        </Link>
      </header>

      <section v-if="teams && teams.length > 0" class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Mes équipes ({{ teams.length }})</h2>
        <div class="space-y-4">
          <div v-for="team in teams" :key="team.id" class="rounded-2xl border border-white/50 bg-white/20 p-5 shadow-sm">
            <h3 class="text-lg font-black text-slate-850 mb-1">{{ team.name }}</h3>
            <p class="text-slate-400 text-xs font-bold mb-4">
              Ville : <span class="text-cyan-600 font-extrabold">{{ team.environment?.name || 'Non affectée' }}</span>
            </p>
            
            <div v-if="team.members && team.members.length > 0">
              <h4 class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-3">Membres ({{ team.members.length }})</h4>
              <div class="flex flex-wrap gap-2">
                <span v-for="member in team.members" :key="member.id" class="rounded-xl bg-white/55 border border-white/50 px-3 py-1.5 text-xs font-bold text-slate-600 shadow-sm">
                  👤 {{ member.name }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section v-if="createdTeams && createdTeams.length > 0" class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Équipes que j'ai créées ({{ createdTeams.length }})</h2>
        <div class="space-y-3">
          <div v-for="team in createdTeams" :key="team.id" class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm">
            <h3 class="text-base font-black text-slate-850">{{ team.name }}</h3>
            <p class="text-slate-400 text-xs font-bold">
              Ville : <span class="text-cyan-600 font-extrabold">{{ team.environment?.name || 'Non affectée' }}</span>
            </p>
          </div>
        </div>
      </section>

      <section v-if="(!teams || teams.length === 0) && (!createdTeams || createdTeams.length === 0)" class="rounded-[2.5rem] border border-white/50 bg-white/35 p-8 text-center shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-lg font-black text-slate-850 mb-2">Aucune équipe pour le moment</h2>
        <p class="text-slate-400 text-xs font-bold mb-6">
          Créez une équipe ou rejoignez-en une pour commencer l'aventure !
        </p>
        <Link
          :href="route('player.team.create')"
          class="inline-flex rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3.5 text-xs font-black uppercase tracking-wider text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition duration-200 active:scale-95"
        >
          + Créer une équipe
        </Link>
      </section>
    </div>
  </PlayerLayout>
</template>
