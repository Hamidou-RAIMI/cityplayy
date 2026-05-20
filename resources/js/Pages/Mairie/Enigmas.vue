<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Link, router } from '@inertiajs/vue3';

function deleteEnigma(id) {
  if (confirm('Êtes-vous sûr de vouloir supprimer cette énigme ?')) {
    router.delete(route('mairie.enigmas.destroy', id));
  }
}

const props = defineProps(['enigmas', 'locations']);

function getDifficultyColor(difficulty) {
  switch(difficulty) {
    case 'enfant': return 'bg-emerald-100 text-emerald-600 border border-emerald-200 font-bold';
    case '1': return 'bg-cyan-100 text-cyan-600 border border-cyan-200 font-bold';
    case '2': return 'bg-amber-100 text-amber-600 border border-amber-200 font-bold';
    case '3': return 'bg-red-100 text-red-600 border border-red-200 font-bold';
    default: return 'bg-slate-100 text-slate-600 border border-slate-200 font-bold';
  }
}

function getDifficultyLabel(difficulty) {
  switch(difficulty) {
    case 'enfant': return 'Enfant';
    case '1': return 'Niveau 1';
    case '2': return 'Niveau 2';
    case '3': return 'Niveau 3';
    default: return difficulty;
  }
}
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header class="flex items-end justify-between flex-wrap gap-4">
        <div>
          <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600 mb-1">Gestion</p>
          <h1 class="text-2xl font-black text-slate-800">🧩 Énigmes</h1>
        </div>
        <Link
          :href="route('mairie.enigmas.create')"
          class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all"
        >
          + Créer une énigme
        </Link>
      </header>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-6">
        <h2 class="text-lg font-black text-slate-800 mb-4">Liste des énigmes ({{ enigmas?.length || 0 }})</h2>
        
        <div v-if="enigmas && enigmas.length > 0" class="space-y-4">
          <div v-for="enigma in enigmas" :key="enigma.id" class="border-b border-white/40 pb-6 mb-2 last:border-0 last:pb-0">
            <div class="flex items-start justify-between gap-4 flex-wrap mb-3">
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-lg font-black text-slate-800">{{ enigma.question_text }}</h3>
                  <span :class="['inline-flex items-center rounded-xl px-3 py-1 text-xs', getDifficultyColor(enigma.difficulty)]">
                    {{ getDifficultyLabel(enigma.difficulty) }}
                  </span>
                </div>
                <p class="text-slate-500 font-bold text-sm mt-1">
                  Lieu : <span class="text-slate-700">{{ enigma.location?.name || 'Non affecté' }}</span>
                </p>
              </div>
              <span class="text-slate-400 font-bold text-xs whitespace-nowrap">
                {{ new Date(enigma.created_at).toLocaleDateString('fr-FR') }}
              </span>
            </div>
            
            <p v-if="enigma.description" class="text-slate-600 font-medium text-sm mb-4 bg-white/30 rounded-xl p-3 border border-white/40">
              {{ enigma.description }}
            </p>
            
            <div v-if="enigma.hint_text || (enigma.hints && enigma.hints.length > 0)" class="bg-white/50 border border-white/50 shadow-sm rounded-2xl p-4 mb-4">
              <h4 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Indices</h4>
              <ul class="space-y-2 text-sm text-slate-700 font-medium">
                <li v-if="enigma.hint_text" class="flex items-start gap-2">
                  <span class="text-cyan-500 mt-0.5">•</span> 
                  <span>{{ enigma.hint_text }}</span>
                </li>
                <li v-for="(hint, index) in enigma.hints" :key="index" v-if="hint" class="flex items-start gap-2">
                  <span class="text-cyan-500 mt-0.5">•</span> 
                  <span>{{ hint }}</span>
                </li>
              </ul>
            </div>

            <!-- Actions d'édition et de suppression -->
            <div class="flex items-center justify-end gap-3 mt-4">
              <Link
                :href="route('mairie.enigmas.edit', enigma.id)"
                class="rounded-xl bg-white/50 border border-white/50 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-cyan-600 hover:bg-white/80 shadow-sm active:scale-95 transition-all flex items-center gap-2"
              >
                ✏️ Modifier
              </Link>
              <button
                @click="deleteEnigma(enigma.id)"
                class="rounded-xl bg-red-50/50 border border-red-200/50 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-red-500 hover:bg-red-100 hover:border-red-300 shadow-sm active:scale-95 transition-all flex items-center gap-2"
              >
                🗑️ Supprimer
              </button>
            </div>
          </div>
        </div>
        
        <p v-else class="text-center text-slate-500 font-bold py-8">Aucune énigme pour le moment. Commencez par en créer une !</p>
      </section>
    </div>
  </MairieLayout>
</template>
