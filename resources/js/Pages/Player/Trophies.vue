<script setup>
import { computed } from 'vue';
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
  Award, 
  Lock, 
  Trophy as TrophyIcon, 
  Star, 
  TrendingUp,
  CheckCircle2
} from 'lucide-vue-next';

const props = defineProps({
  earnedTrophies: Array,
  availableTrophies: Array,
});

const isEarned = (trophyId) => props.earnedTrophies.some(t => t.id === trophyId);

const groupedTrophies = computed(() => {
  const groups = {};
  props.availableTrophies.forEach(trophy => {
    const cityName = trophy.mairie?.name || 'Système';
    if (!groups[cityName]) groups[cityName] = [];
    groups[cityName].push(trophy);
  });
  return groups;
});

const getTrophyColor = (points) => {
  if (points <= 1000) return 'from-amber-600 to-amber-800'; // Bronze
  if (points <= 3000) return 'from-slate-300 to-slate-500'; // Silver
  if (points <= 5000) return 'from-yellow-400 to-yellow-600'; // Gold
  if (points <= 8000) return 'from-cyan-400 to-blue-500'; // Platinum
  return 'from-purple-500 to-indigo-700'; // Legend
};
</script>

<template>
  <Head title="Mon Palmarès" />

  <PlayerLayout>
    <div class="max-w-5xl mx-auto space-y-10">
      <!-- Header Section -->
      <header class="text-center space-y-4">
        <div class="inline-flex p-4 bg-white/50 rounded-[2rem] shadow-xl border border-white/50 mb-4 animate-bounce">
          <Award class="h-12 w-12 text-cyan-600" />
        </div>
        <h1 class="text-4xl font-black tracking-tight text-slate-800 uppercase">Mon Palmarès</h1>
        <p class="text-slate-500 font-bold max-w-xl mx-auto">
          Relevez les défis du mode Challenge pour débloquer des trophées exclusifs et marquer l'histoire de CityPlay.
        </p>
      </header>

      <!-- Global Stats Card -->
      <div class="bg-white/40 backdrop-blur-md border border-white/60 rounded-[3rem] p-8 shadow-2xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:scale-110 transition-transform duration-700">
          <TrophyIcon class="h-32 w-32 text-cyan-600" />
        </div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="space-y-2 text-center md:text-left">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-600">Palmarès Total</span>
            <div class="flex items-center gap-3 justify-center md:justify-start">
              <span class="text-5xl font-black text-slate-800">{{ earnedTrophies.length }}</span>
              <span class="text-xl font-bold text-slate-400 uppercase">Trophées gagnés</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Trophies Sections by City -->
      <div v-for="(trophies, city) in groupedTrophies" :key="city" class="space-y-6">
        <div class="flex items-center gap-4 px-4">
          <h2 class="text-xl font-black text-slate-700 uppercase tracking-widest">{{ city }}</h2>
          <div class="h-px flex-1 bg-gradient-to-r from-slate-200 to-transparent"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div 
            v-for="trophy in trophies" 
            :key="trophy.id"
            :class="[
              'relative group rounded-[3rem] p-8 border-2 transition-all duration-500 overflow-hidden',
              isEarned(trophy.id) 
                ? 'bg-white/60 border-white shadow-xl scale-100 hover:-translate-y-2' 
                : 'bg-slate-100/40 border-dashed border-slate-300 opacity-80 grayscale'
            ]"
          >
            <!-- Background Decoration -->
            <div 
              v-if="isEarned(trophy.id)"
              class="absolute -bottom-10 -right-10 w-40 h-40 opacity-5 group-hover:scale-150 transition-transform duration-1000"
              :class="getTrophyColor(trophy.min_points).replace('from-', 'bg-')"
            ></div>

            <!-- Trophy Icon/Image -->
            <div class="relative z-10 flex flex-col items-center text-center space-y-6">
              <div 
                :class="[
                  'h-32 w-32 rounded-[2.5rem] flex items-center justify-center shadow-[0_20px_50px_rgba(0,0,0,0.1)] border-4 border-white transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 relative overflow-hidden',
                  isEarned(trophy.id) ? 'bg-gradient-to-br ' + getTrophyColor(trophy.min_points) : 'bg-slate-200'
                ]"
              >
                <!-- Image du trophée -->
                <template v-if="trophy.image_path">
                  <img 
                    :src="'/storage/' + trophy.image_path" 
                    class="h-full w-full object-cover transition-all duration-700"
                    :class="{ 'opacity-60 grayscale-[0.5] blur-[1px]': !isEarned(trophy.id) }"
                  />
                </template>
                <TrophyIcon v-else class="h-16 w-16 text-white drop-shadow-lg" />

                <!-- Icône de cadenas si non débloqué -->
                <div v-if="!isEarned(trophy.id)" class="absolute inset-0 flex items-center justify-center bg-slate-900/10 backdrop-blur-[0.5px]">
                  <div class="bg-white/90 p-2.5 rounded-full shadow-lg">
                    <Lock class="h-6 w-6 text-slate-600" />
                  </div>
                </div>
              </div>

              <div class="space-y-2">
                <h3 class="text-xl font-black text-slate-800 leading-tight">{{ trophy.title }}</h3>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ trophy.min_points }} Points requis</p>
              </div>

              <p class="text-sm font-medium text-slate-600 line-clamp-3">
                {{ trophy.description }}
              </p>

              <div v-if="isEarned(trophy.id)" class="pt-4">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-200 animate-pulse">
                  <CheckCircle2 class="h-3 w-3" />
                  Débloqué
                </span>
              </div>
              <div v-else class="pt-4 text-xs font-bold text-slate-400 uppercase tracking-tighter italic">
                Relevez le défi à {{ city }} !
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Info -->
      <footer class="text-center py-10">
        <div class="inline-flex items-center gap-2 px-6 py-3 bg-white/30 backdrop-blur-sm border border-white/50 rounded-2xl shadow-sm">
          <TrendingUp class="h-4 w-4 text-cyan-600" />
          <span class="text-xs font-bold text-slate-600">Continuez à jouer pour débloquer plus de récompenses !</span>
        </div>
      </footer>
    </div>
  </PlayerLayout>
</template>

<style scoped>
.grayscale {
  filter: grayscale(1);
}
</style>
