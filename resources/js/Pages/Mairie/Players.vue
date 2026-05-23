<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
  Users, 
  Trophy as TrophyIcon, 
  CheckCircle2, 
  XCircle, 
  Clock,
  Search,
  Filter,
  Award
} from 'lucide-vue-next';
import { ref, computed } from 'vue';

const props = defineProps(['sessions']);

const searchQuery = ref('');
const filterMode = ref('all');

const filteredSessions = computed(() => {
  return props.sessions.filter(session => {
    const matchesSearch = session.player_name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                          session.player_email.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesFilter = filterMode.value === 'all' || session.mode === filterMode.value;
    return matchesSearch && matchesFilter;
  });
});

const getModeColor = (mode) => {
  switch (mode) {
    case 'solo': return 'bg-blue-100 text-blue-700 border-blue-200';
    case 'equipe': return 'bg-purple-100 text-purple-700 border-purple-200';
    case 'challenge': return 'bg-orange-100 text-orange-700 border-orange-200';
    default: return 'bg-slate-100 text-slate-700 border-slate-200';
  }
};

const getStatusColor = (status) => {
  switch (status) {
    case 'termine': return 'bg-green-100 text-green-700 border-green-200';
    case 'en_cours': return 'bg-yellow-100 text-yellow-700 border-yellow-200';
    case 'pause': return 'bg-slate-100 text-slate-700 border-slate-200';
    default: return 'bg-slate-100 text-slate-700 border-slate-200';
  }
};
</script>

<template>
  <Head title="Suivi des Joueurs" />

  <MairieLayout>
    <div class="space-y-8">
      <!-- Header -->
      <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-600">Engagement</span>
          <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-800 flex items-center gap-3">
            <Users class="h-8 w-8 text-cyan-500" />
            Suivi des Joueurs
          </h1>
          <p class="text-slate-500 text-sm font-medium mt-1">Consultez la progression et les scores des participants.</p>
        </div>
      </header>

      <!-- Stats Overview -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white/50 border border-white/60 p-5 rounded-3xl shadow-sm">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-cyan-100 rounded-2xl">
              <Users class="h-6 w-6 text-cyan-600" />
            </div>
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Joueurs</p>
              <p class="text-2xl font-black text-slate-800">{{ sessions.length }}</p>
            </div>
          </div>
        </div>
        <div class="bg-white/50 border border-white/60 p-5 rounded-3xl shadow-sm">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-green-100 rounded-2xl">
              <CheckCircle2 class="h-6 w-6 text-green-600" />
            </div>
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Énigmes Résolues</p>
              <p class="text-2xl font-black text-slate-800">{{ sessions.reduce((acc, s) => acc + s.solved_count, 0) }}</p>
            </div>
          </div>
        </div>
        <div class="bg-white/50 border border-white/60 p-5 rounded-3xl shadow-sm">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-orange-100 rounded-2xl">
              <Trophy class="h-6 w-6 text-orange-600" />
            </div>
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Points Cumulés</p>
              <p class="text-2xl font-black text-slate-800">{{ sessions.reduce((acc, s) => acc + s.score, 0) }}</p>
            </div>
          </div>
        </div>
        <div class="bg-white/50 border border-white/60 p-5 rounded-3xl shadow-sm">
          <div class="flex items-center gap-4">
            <div class="p-3 bg-red-100 rounded-2xl">
              <XCircle class="h-6 w-6 text-red-600" />
            </div>
            <div>
              <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Abandons</p>
              <p class="text-2xl font-black text-slate-800">{{ sessions.reduce((acc, s) => acc + s.abandoned_count, 0) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters & Search -->
      <div class="flex flex-col md:flex-row gap-4">
        <div class="relative flex-1">
          <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" />
          <input 
            v-model="searchQuery"
            type="text" 
            placeholder="Rechercher un joueur par nom ou email..."
            class="w-full pl-12 pr-4 py-3.5 bg-white/50 border-white/60 rounded-2xl text-sm font-bold text-slate-700 shadow-inner focus:ring-cyan-500 focus:border-cyan-500 outline-none transition-all"
          />
        </div>
        <div class="flex items-center gap-2 bg-white/50 border border-white/60 p-1.5 rounded-2xl">
          <button 
            @click="filterMode = 'all'"
            :class="['px-4 py-2 text-xs font-black uppercase tracking-wider rounded-xl transition-all', filterMode === 'all' ? 'bg-white shadow-sm text-cyan-600' : 'text-slate-400 hover:text-slate-600']"
          >
            Tous
          </button>
          <button 
            @click="filterMode = 'solo'"
            :class="['px-4 py-2 text-xs font-black uppercase tracking-wider rounded-xl transition-all', filterMode === 'solo' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-400 hover:text-slate-600']"
          >
            Solo
          </button>
          <button 
            @click="filterMode = 'equipe'"
            :class="['px-4 py-2 text-xs font-black uppercase tracking-wider rounded-xl transition-all', filterMode === 'equipe' ? 'bg-white shadow-sm text-purple-600' : 'text-slate-400 hover:text-slate-600']"
          >
            Équipe
          </button>
          <button 
            @click="filterMode = 'challenge'"
            :class="['px-4 py-2 text-xs font-black uppercase tracking-wider rounded-xl transition-all', filterMode === 'challenge' ? 'bg-white shadow-sm text-orange-600' : 'text-slate-400 hover:text-slate-600']"
          >
            Challenge
          </button>
        </div>
      </div>

      <!-- Players Table -->
      <div class="overflow-x-auto rounded-[2rem] border border-white/60 bg-white/20 shadow-xl backdrop-blur-sm">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-white/40">
              <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400">Joueur</th>
              <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Mode</th>
              <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Énigmes</th>
              <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Points</th>
              <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Statut</th>
              <th class="px-6 py-5 text-[10px] font-black uppercase tracking-widest text-slate-400">Dernière activité</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/20">
            <tr v-for="session in filteredSessions" :key="session.id" class="hover:bg-white/30 transition-colors group">
              <td class="px-6 py-5">
                <div class="flex items-center gap-4">
                  <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 border border-white flex items-center justify-center text-slate-600 font-black text-xs shadow-sm group-hover:scale-110 transition-transform overflow-hidden">
                    <img v-if="session.player_photo_url" :src="session.player_photo_url" class="h-full w-full object-cover" />
                    <span v-else>{{ session.player_name.charAt(0).toUpperCase() }}</span>
                  </div>
                  <div>
                    <p class="text-sm font-black text-slate-800">{{ session.player_name }}</p>
                    <p class="text-[10px] font-bold text-slate-400">{{ session.player_email }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-5 text-center">
                <span :class="['px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border', getModeColor(session.mode)]">
                  {{ session.mode }}
                </span>
              </td>
              <td class="px-6 py-5">
                <div class="flex items-center justify-center gap-4">
                  <div class="flex flex-col items-center">
                    <span class="text-xs font-black text-green-600">{{ session.solved_count }}</span>
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter">Résolues</span>
                  </div>
                  <div class="w-px h-6 bg-white/40"></div>
                  <div class="flex flex-col items-center">
                    <span class="text-xs font-black text-red-500">{{ session.abandoned_count }}</span>
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter">Abandons</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-5 text-center">
                <div class="flex flex-col items-center gap-2">
                  <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-50 rounded-xl border border-yellow-100">
                    <TrophyIcon class="h-3 w-3 text-yellow-600" />
                    <span class="text-sm font-black text-yellow-700">{{ session.total_mairie_points }}</span>
                  </div>
                  <div v-if="session.trophies.length > 0" class="flex -space-x-1.5">
                    <div 
                      v-for="trophy in session.trophies.slice(0, 3)" 
                      :key="trophy.id"
                      class="h-6 w-6 rounded-lg bg-gradient-to-br from-cyan-400 to-blue-500 border border-white flex items-center justify-center text-white shadow-sm"
                      :title="trophy.title"
                    >
                      <Award class="h-3.5 w-3.5" />
                    </div>
                    <div v-if="session.trophies.length > 3" class="h-6 w-6 rounded-lg bg-slate-100 border border-white flex items-center justify-center text-[8px] font-black text-slate-500 shadow-sm">
                      +{{ session.trophies.length - 3 }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-5 text-center">
                <span :class="['px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-wider border', getStatusColor(session.status)]">
                  {{ session.status.replace('_', ' ') }}
                </span>
              </td>
              <td class="px-6 py-5">
                <div class="flex items-center gap-2 text-slate-500">
                  <Clock class="h-3.5 w-3.5" />
                  <span class="text-xs font-bold">{{ session.date }}</span>
                </div>
              </td>
            </tr>
            <tr v-if="filteredSessions.length === 0">
              <td colspan="6" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center gap-2 text-slate-400">
                  <Search class="h-8 w-8 opacity-20" />
                  <p class="text-sm font-bold italic">Aucun joueur trouvé pour cette recherche.</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </MairieLayout>
</template>
