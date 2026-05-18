<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['enigmas', 'locations']);

function getDifficultyColor(difficulty) {
  switch(difficulty) {
    case 0: return 'bg-emerald-600/20 text-emerald-400';
    case 1: return 'bg-cyan-600/20 text-cyan-400';
    case 2: return 'bg-yellow-600/20 text-yellow-400';
    case 3: return 'bg-red-600/20 text-red-400';
    default: return 'bg-neutral-700 text-neutral-300';
  }
}

function getDifficultyLabel(difficulty) {
  switch(difficulty) {
    case 0: return 'Enfant';
    case 1: return 'Niveau 1';
    case 2: return 'Niveau 2';
    case 3: return 'Niveau 3';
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
        <h2 class="text-lg font-semibold mb-4">Liste des énigmes ({{ enigmas?.length }})</h2>

        <div v-if="enigmas.length > 0" class="space-y-4">
          <div v-for="enigma in enigmas" :key="enigma.id" class="flex items-center justify-between gap-4 border-b border-neutral-800 pb-4 last:border-0 last:pb-0 flex-wrap">
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-3 flex-wrap">
                <h3 class="text-lg font-semibold text-white">{{ enigma.question }}</h3>
                <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs', getDifficultyColor(enigma.difficulty_level)]">
                  {{ getDifficultyLabel(enigma.difficulty_level) }}
                </span>
              </div>
              <p class="text-neutral-400 text-sm mt-1">
                Lieu : {{ enigma.location?.name || 'Non affecté' }}
              </p>
              <p v-if="enigma.points" class="text-neutral-500 text-sm mt-1">
                Points : {{ enigma.points }}
              </p>
            </div>
            <div class="text-right">
              <span class="text-neutral-500 text-sm">
                {{ new Date(enigma.created_at).toLocaleDateString('fr-FR') }}
              </span>
            </div>
          </div>
        </div>

        <p v-else class="text-neutral-500">Aucune énigme pour le moment. Commencez par en créer une !</p>
      </section>
    </div>
  </MairieLayout>
</template>
