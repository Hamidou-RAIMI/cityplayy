<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
  Users, 
  UserPlus, 
  MapPin, 
  Calendar,
  Search,
  User
} from 'lucide-vue-next';
import { ref, computed } from 'vue';

const props = defineProps(['teams']);

const searchQuery = ref('');

const filteredTeams = computed(() => {
  return props.teams.filter(team => {
    return team.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
           team.creator_name.toLowerCase().includes(searchQuery.value.toLowerCase());
  });
});
</script>

<template>
  <Head title="Gestion des Équipes" />

  <MairieLayout>
    <div class="space-y-8">
      <!-- Header -->
      <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-600">Collaboration</span>
          <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-800 flex items-center gap-3">
            <Users class="h-8 w-8 text-cyan-500" />
            Gestion des Équipes
          </h1>
          <p class="text-slate-500 text-sm font-medium mt-1">Supervisez les groupes et leurs membres.</p>
        </div>
      </header>

      <!-- Search -->
      <div class="relative max-w-md">
        <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" />
        <input 
          v-model="searchQuery"
          type="text" 
          placeholder="Rechercher une équipe ou un créateur..."
          class="w-full pl-12 pr-4 py-3.5 bg-white/50 border-white/60 rounded-2xl text-sm font-bold text-slate-700 shadow-inner focus:ring-cyan-500 focus:border-cyan-500 outline-none transition-all"
        />
      </div>

      <!-- Teams Grid -->
      <div v-if="filteredTeams.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="team in filteredTeams" 
          :key="team.id" 
          class="group bg-white/40 backdrop-blur-sm border border-white/60 rounded-[2.5rem] p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
        >
          <div class="flex items-start justify-between mb-6">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
              <Users class="h-7 w-7" />
            </div>
            <div class="text-right">
              <span class="inline-flex items-center gap-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                <Calendar class="h-3 w-3" />
                {{ team.date }}
              </span>
            </div>
          </div>

          <h3 class="text-xl font-black text-slate-800 mb-2 truncate">{{ team.name }}</h3>
          
          <div class="space-y-3 mb-6">
            <div class="flex items-center gap-2 text-slate-500">
              <User class="h-4 w-4 text-cyan-500" />
              <span class="text-xs font-bold">Créé par : <span class="text-slate-700">{{ team.creator_name }}</span></span>
            </div>
            <div class="flex items-center gap-2 text-slate-500">
              <MapPin class="h-4 w-4 text-cyan-500" />
              <span class="text-xs font-bold">Ville : <span class="text-slate-700">{{ team.environment_name }}</span></span>
            </div>
          </div>

          <div class="pt-6 border-t border-white/40">
            <div class="flex items-center justify-between mb-4">
              <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Membres ({{ team.members_count }})</span>
              <div class="flex -space-x-2">
                <div 
                  v-for="(member, index) in team.members.slice(0, 3)" 
                  :key="index"
                  class="h-7 w-7 rounded-lg bg-white border border-white/60 flex items-center justify-center text-[10px] font-black text-cyan-600 shadow-sm overflow-hidden"
                  :title="member.name"
                >
                  <img v-if="member.profile_photo_url" :src="member.profile_photo_url" class="h-full w-full object-cover" />
                  <span v-else>{{ member.name.charAt(0).toUpperCase() }}</span>
                </div>
                <div v-if="team.members_count > 3" class="h-7 w-7 rounded-lg bg-slate-100 border border-white/60 flex items-center justify-center text-[10px] font-black text-slate-500 shadow-sm">
                  +{{ team.members_count - 3 }}
                </div>
              </div>
            </div>
            
            <div class="space-y-2 max-h-32 overflow-y-auto pr-2 custom-scrollbar">
              <div v-for="member in team.members" :key="member.email" class="flex items-center justify-between p-2 rounded-xl bg-white/30 border border-white/40">
                <span class="text-[10px] font-bold text-slate-700 truncate">{{ member.name }}</span>
                <span class="text-[9px] font-medium text-slate-400">{{ member.email }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="py-20 text-center rounded-[3rem] border-2 border-dashed border-white/60 bg-white/10">
        <div class="flex flex-col items-center gap-4">
          <div class="p-6 bg-white/40 rounded-full shadow-inner">
            <Users class="h-12 w-12 text-slate-300" />
          </div>
          <div>
            <h3 class="text-lg font-black text-slate-600">Aucune équipe trouvée</h3>
            <p class="text-slate-400 text-sm font-medium">Essayez d'ajuster votre recherche.</p>
          </div>
        </div>
      </div>
    </div>
  </MairieLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(163, 177, 198, 0.3);
  border-radius: 10px;
}
</style>
