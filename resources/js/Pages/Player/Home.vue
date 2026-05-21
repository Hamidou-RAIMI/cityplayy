<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environments', 'playerTeams']);
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6 text-slate-700">
      <header>
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Bienvenue</span>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-800">🏠 Accueil</h1>
      </header>

      <section v-if="playerTeams && playerTeams.length > 0" class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Mes équipes ({{ playerTeams.length }})</h2>
        <div class="space-y-3">
          <div v-for="team in playerTeams" :key="team.id" class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm">
            <h3 class="text-base font-black text-slate-850">{{ team.name }}</h3>
            <p class="text-slate-400 text-xs font-bold">
              Ville : <span class="text-cyan-600 font-extrabold">{{ team.environment?.name || 'Non affectée' }}</span>
            </p>
          </div>
        </div>
      </section>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Villes disponibles ({{ environments?.length || 0 }})</h2>
        <div v-if="environments && environments.length > 0" class="grid gap-4 md:grid-cols-2">
          <div v-for="env in environments" :key="env.id" class="rounded-2xl border border-white/50 bg-white/20 p-5 shadow-sm flex flex-col justify-between">
            <div>
              <div v-if="env.image_path" class="mb-3">
                <img
                  :src="env.image_path.startsWith('http') || env.image_path.startsWith('/storage/') ? env.image_path : '/storage/' + env.image_path"
                  :alt="env.name"
                  class="w-full h-32 object-cover rounded-xl border border-white/50 shadow-sm"
                />
              </div>
              <h3 class="text-lg font-black text-slate-800"> {{ env.name }}</h3>
              <p class="text-slate-400 text-xs font-bold mt-1">
                Mairie : <span class="text-slate-600 font-extrabold">{{ env.mairie?.name || 'Non renseigné' }}</span>
              </p>
              <p class="text-slate-400 text-xs mt-2 font-bold">
                {{ env.locations?.length || 0 }} lieux disponibles
              </p>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-200">
              <Link
                :href="route('player.map')"
                class="inline-flex rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition active:scale-95"
              >
                Explorer la carte 🗺️
              </Link>
            </div>
          </div>
        </div>
        <p v-else class="text-slate-400 text-sm font-bold italic text-center py-6">
          Aucune ville disponible pour le moment.
        </p>
      </section>
    </div>
  </PlayerLayout>
</template>
