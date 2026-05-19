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
    case 'enfant': return 'bg-emerald-600/20 text-emerald-400';
    case '1': return 'bg-cyan-600/20 text-cyan-400';
    case '2': return 'bg-yellow-600/20 text-yellow-400';
    case '3': return 'bg-red-600/20 text-red-400';
    default: return 'bg-neutral-700 text-neutral-300';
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
        <h1 class="text-2xl font-semibold">🧩 Énigmes</h1>
        <Link
          :href="route('mairie.enigmas.create')"
          class="rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition"
        >
          + Créer une énigme
        </Link>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Liste des énigmes ({{ enigmas?.length || 0 }})</h2>
        
        <div v-if="enigmas && enigmas.length > 0" class="space-y-4">
          <div v-for="enigma in enigmas" :key="enigma.id" class="border-b border-neutral-800 pb-4 last:border-0 last:pb-0">
            <div class="flex items-start justify-between gap-4 flex-wrap mb-3">
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-lg font-semibold text-white">{{ enigma.question_text }}</h3>
                  <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs', getDifficultyColor(enigma.difficulty)]">
                    {{ getDifficultyLabel(enigma.difficulty) }}
                  </span>
                </div>
                <p class="text-neutral-400 text-sm mt-1">
                  Lieu : {{ enigma.location?.name || 'Non affecté' }}
                </p>
              </div>
              <span class="text-neutral-500 text-sm whitespace-nowrap">
                {{ new Date(enigma.created_at).toLocaleDateString('fr-FR') }}
              </span>
            </div>
            
            <p v-if="enigma.description" class="text-neutral-500 text-sm mb-3">
              {{ enigma.description }}
            </p>
            
            <div v-if="enigma.hint_text || (enigma.hints && enigma.hints.length > 0)" class="bg-neutral-800/30 rounded-lg p-4">
              <h4 class="text-sm font-semibold text-neutral-400 mb-2">Indices</h4>
              <ul class="space-y-2 text-sm text-neutral-500">
                <li v-if="enigma.hint_text">• {{ enigma.hint_text }}</li>
                <li v-for="(hint, index) in enigma.hints" :key="index" v-if="hint">
                  • {{ hint }}
                </li>
              </ul>
            </div>

            <!-- Actions d'édition et de suppression -->
            <div class="flex items-center gap-3 mt-4">
              <Link
                :href="route('mairie.enigmas.edit', enigma.id)"
                class="rounded-full bg-cyan-600/20 px-4 py-2 text-xs font-semibold text-cyan-400 hover:bg-cyan-600/30 transition"
              >
                ✏️ Modifier
              </Link>
              <button
                @click="deleteEnigma(enigma.id)"
                class="rounded-full bg-red-600/20 px-4 py-2 text-xs font-semibold text-red-400 hover:bg-red-600/30 transition"
              >
                🗑️ Supprimer
              </button>
            </div>
          </div>
        </div>
        
        <p v-else class="text-neutral-500">Aucune énigme pour le moment. Commencez par en créer une !</p>
      </section>
    </div>
  </MairieLayout>
</template>
