<script setup>
import { Link } from '@inertiajs/vue3';
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Trophy, MapPin, Clock, TrendingUp, ChevronRight, Calendar, Puzzle } from 'lucide-vue-next';

const props = defineProps({
  gameSessions: {
    type: Array,
    default: () => []
  }
});

function getModeLabel(mode) {
  switch(mode) {
    case 'solo': return 'Solo';
    case 'equipe': return 'Équipe';
    case 'challenge': return 'Défi';
    default: return mode;
  }
}

function getDifficultyLabel(diff) {
  switch(diff) {
    case 'enfant': return 'Enfant';
    case '1': return 'F.1';
    case '2': return 'F.2';
    case '3': return 'F.3';
    default: return diff;
  }
}
</script>

<template>
  <PlayerLayout>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 px-4 py-5 font-sans relative overflow-hidden">
    <!-- Arrière-plan stylisé -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="mx-auto max-w-3xl space-y-6 pb-10 relative z-10">
      <!-- En-tête -->
      <section class="rounded-[2rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
        <div class="flex items-center justify-between gap-4 flex-wrap">
          <div>
            <Link href="/home" class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-wider text-slate-400 hover:text-cyan-600 transition">
              <ChevronRight class="w-4 h-4 rotate-180" />
              Retour
            </Link>
            <h1 class="mt-2 text-3xl font-black text-slate-800">Historique des Aventures</h1>
            <p class="mt-2 text-sm text-slate-500 font-medium">
              Retrouvez toutes vos parties passées et vos statistiques
            </p>
          </div>
          <div class="flex items-center gap-3">
            <Link
              href="/enigmes"
              class="rounded-xl bg-white/40 border border-white/50 px-5 py-2.5 text-xs font-black uppercase tracking-wider text-slate-500 hover:bg-white/60 shadow-sm transition-all flex items-center gap-2"
            >
              <Puzzle class="w-4 h-4" />
              Voir mes énigmes
            </Link>
            <div class="h-16 w-16 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-2xl flex items-center justify-center shadow-lg">
              <Trophy class="w-8 h-8 text-white" />
            </div>
          </div>
        </div>
      </section>

      <!-- Liste des parties -->
      <section v-if="gameSessions.length > 0" class="space-y-4">
        <div
          v-for="session in gameSessions"
          :key="session.id"
          class="rounded-[2rem] border border-white/50 bg-white/35 p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md hover:shadow-lg transition-shadow"
        >
          <!-- Première ligne : Ville et Statut -->
          <div class="flex items-start justify-between gap-4">
            <div>
              <div class="flex items-center gap-2">
                <span class="text-cyan-500">
                  <MapPin class="w-5 h-5" />
                </span>
                <h2 class="text-xl font-black text-slate-800">
                  {{ session.city_name || 'Ville inconnue' }}
                </h2>
              </div>
              <div class="flex items-center gap-3 mt-2">
                <span class="flex items-center gap-1 text-xs font-bold uppercase tracking-wider text-slate-400">
                  <Calendar class="w-3 h-3" />
                  {{ new Date(session.created_at).toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric' }) }}
                </span>
                <span
                  :class="[
                    'px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider',
                    session.status === 'termine' ? 'bg-emerald-500/10 text-emerald-600' :
                    session.status === 'en_cours' ? 'bg-cyan-500/10 text-cyan-600' :
                    'bg-amber-500/10 text-amber-600'
                  ]"
                >
                  {{ session.status_label }}
                </span>
              </div>
            </div>
            <div class="text-right">
              <p class="text-xs uppercase tracking-[0.2em] text-slate-400 font-bold">Mode</p>
              <p class="text-sm font-black text-slate-700">{{ getModeLabel(session.mode) }}</p>
              <p class="text-xs font-bold text-slate-400 mt-1">Diff. {{ getDifficultyLabel(session.difficulty) }}</p>
            </div>
          </div>

          <!-- Statistiques -->
          <div class="grid grid-cols-3 gap-3 mt-5 pt-4 border-t border-slate-200">
            <div class="text-center">
              <p class="text-xs uppercase tracking-[0.25em] text-slate-400 font-bold">Étapes</p>
              <p class="mt-1 text-lg font-black text-slate-800">
                {{ session.solved_count }} / {{ session.total_steps }}
              </p>
            </div>
            <div class="text-center">
              <p class="text-xs uppercase tracking-[0.25em] text-slate-400 font-bold">Temps joué</p>
              <p class="mt-1 text-lg font-black text-cyan-600 flex items-center justify-center gap-1">
                <Clock class="w-4 h-4" />
                {{ session.time_played }}
              </p>
            </div>
            <div class="text-center">
              <p class="text-xs uppercase tracking-[0.25em] text-slate-400 font-bold">Réussite</p>
              <p class="mt-1 text-lg font-black text-emerald-600 flex items-center justify-center gap-1">
                <TrendingUp class="w-4 h-4" />
                {{ session.success_ratio }}%
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Pas de parties -->
      <section v-else class="rounded-[2.5rem] border border-white/50 bg-white/35 p-10 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md text-center space-y-6">
        <div class="h-24 w-24 bg-slate-200/50 rounded-full mx-auto flex items-center justify-center">
          <Trophy class="w-12 h-12 text-slate-400" />
        </div>
        <div>
          <h2 class="text-2xl font-black text-slate-800">Pas encore d'aventure !</h2>
          <p class="mt-2 text-sm text-slate-500 font-medium max-w-sm mx-auto">
            Commencez votre première partie pour remplir votre historique !
          </p>
        </div>
        <Link
          href="/home"
          class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-8 py-4 text-base font-extrabold text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition-all duration-300 active:scale-95"
        >
          Commencer une aventure
          <ChevronRight class="w-5 h-5" />
        </Link>
      </section>
    </div>
  </div>
  </PlayerLayout>
</template>
