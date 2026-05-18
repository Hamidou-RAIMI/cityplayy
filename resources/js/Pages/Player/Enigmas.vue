<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { ref } from 'vue';

const props = defineProps(['environments']);

const selectedEnv = ref(null);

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
  <PlayerLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">🧩 Énigmes</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Sélectionner une ville</h2>
        <div class="flex flex-wrap gap-3 mb-6">
          <button
            v-for="env in environments"
            :key="env.id"
            @click="selectedEnv = selectedEnv === env.id ? null : env.id"
            :class="[
              'rounded-full px-4 py-2 text-sm font-semibold transition',
              selectedEnv === env.id
                ? 'bg-cyan-600 text-white'
                : 'bg-neutral-800 text-neutral-400 hover:bg-neutral-700'
            ]"
          >
            {{ env.name }}
          </button>
        </div>

        <div v-if="selectedEnv && environments" class="space-y-4">
          <div v-for="env in environments" :key="env?.id" v-if="env && env.id === selectedEnv">
            <div v-if="env.locations && env.locations.length > 0" class="space-y-6">
              <div v-for="loc in env.locations" :key="loc?.id" class="border-b border-neutral-800 pb-6 last:border-0 last:pb-0">
                <h3 class="text-lg font-semibold text-white mb-4">{{ loc?.name }}</h3>
                
                <div v-if="loc.enigmas && loc.enigmas.length > 0" class="space-y-3">
                  <div v-for="enigma in loc.enigmas" :key="enigma?.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-5">
                    <div class="flex items-center gap-3 flex-wrap mb-3">
                      <h4 class="text-lg font-semibold text-white">{{ enigma?.question_text }}</h4>
                      <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs', getDifficultyColor(enigma?.difficulty)]">
                        {{ getDifficultyLabel(enigma?.difficulty) }}
                      </span>
                    </div>
                    
                    <p v-if="enigma?.description" class="text-neutral-400 text-sm mb-4">
                      {{ enigma.description }}
                    </p>

                    <details class="text-sm">
                      <summary class="cursor-pointer text-cyan-400 hover:text-cyan-300 font-medium">
                        Voir les indices
                      </summary>
                      <div class="mt-3 pl-4 border-l-2 border-neutral-700 text-neutral-500 space-y-2">
                        <p v-if="enigma?.hint_text">• {{ enigma.hint_text }}</p>
                        <p v-for="(hint, index) in enigma?.hints" :key="index" v-if="hint">
                          • {{ hint }}
                        </p>
                      </div>
                    </details>
                  </div>
                </div>
                <p v-else class="text-neutral-500">
                  Aucune énigme pour ce lieu.
                </p>
              </div>
            </div>
            <p v-else class="text-neutral-500">
              Aucun lieu pour cette ville.
            </p>
          </div>
        </div>
        <p v-else class="text-neutral-500">
          Sélectionnez une ville pour voir les énigmes.
        </p>
      </section>
    </div>
  </PlayerLayout>
</template>
