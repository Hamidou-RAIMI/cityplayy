<script setup>
import { ref, watch } from 'vue';
import Modal from '@/Components/Modal.vue';
import { Award, Star, Trophy as TrophyIcon, Sparkles } from 'lucide-vue-next';

const props = defineProps({
  trophies: {
    type: Array,
    default: () => []
  }
});

const emit = defineEmits(['close']);

const show = ref(false);
const currentTrophyIndex = ref(0);

watch(() => props.trophies, (newTrophies) => {
  if (newTrophies && newTrophies.length > 0) {
    currentTrophyIndex.value = 0;
    show.value = true;
  }
}, { immediate: true });

const nextTrophy = () => {
  if (currentTrophyIndex.value < props.trophies.length - 1) {
    currentTrophyIndex.value++;
  } else {
    show.value = false;
    emit('close');
  }
};

const getTrophyColor = (points) => {
  if (points <= 1000) return 'from-amber-600 to-amber-800'; // Bronze
  if (points <= 3000) return 'from-slate-300 to-slate-500'; // Silver
  if (points <= 5000) return 'from-yellow-400 to-yellow-600'; // Gold
  if (points <= 8000) return 'from-cyan-400 to-blue-500'; // Platinum
  return 'from-purple-500 to-indigo-700'; // Legend
};
</script>

<template>
  <Modal :show="show" @close="show = false" max-width="sm">
    <div class="relative p-8 bg-white/90 backdrop-blur-2xl rounded-[3rem] border border-white/50 shadow-2xl overflow-hidden text-center space-y-6">
      <!-- Background Sparks -->
      <div class="absolute inset-0 pointer-events-none">
        <Sparkles class="absolute top-10 left-10 h-8 w-8 text-yellow-400 opacity-20 animate-pulse" />
        <Sparkles class="absolute bottom-10 right-10 h-12 w-12 text-cyan-400 opacity-20 animate-pulse" />
        <Star class="absolute top-20 right-20 h-6 w-6 text-purple-400 opacity-20 animate-bounce" />
      </div>

      <div class="relative z-10 space-y-6">
        <div class="inline-flex p-4 bg-yellow-100 rounded-[2rem] shadow-xl border border-yellow-200 animate-bounce">
          <Award class="h-12 w-12 text-yellow-600" />
        </div>

        <div class="space-y-2">
          <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-600">Nouveau Trophée !</span>
          <h2 class="text-3xl font-black text-slate-800 leading-tight">
            {{ trophies[currentTrophyIndex]?.title }}
          </h2>
        </div>

        <div 
          :class="[
            'mx-auto h-32 w-32 rounded-[2.5rem] flex items-center justify-center shadow-2xl border-4 border-white transform transition-transform duration-700 hover:rotate-12 bg-gradient-to-br',
            getTrophyColor(trophies[currentTrophyIndex]?.min_points)
          ]"
        >
          <TrophyIcon class="h-16 w-16 text-white drop-shadow-lg" />
        </div>

        <p class="text-slate-600 font-medium italic">
          "{{ trophies[currentTrophyIndex]?.description }}"
        </p>

        <button 
          @click="nextTrophy"
          class="w-full py-4 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-3xl font-black text-sm uppercase tracking-widest shadow-lg shadow-cyan-500/20 hover:scale-105 active:scale-95 transition-all"
        >
          {{ currentTrophyIndex < trophies.length - 1 ? 'Suivant' : 'Génial !' }}
        </button>
      </div>
    </div>
  </Modal>
</template>
