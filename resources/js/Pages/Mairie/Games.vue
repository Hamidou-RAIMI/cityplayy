<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['environments']);
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header class="flex items-end justify-between flex-wrap gap-4">
        <h1 class="text-2xl font-semibold">🎮 Parcours / Jeux</h1>
        <Link
          :href="route('mairie.games.create')"
          class="rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition"
        >
          + Créer un parcours
        </Link>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Liste des parcours</h2>
        <p class="text-neutral-500">Contenu à venir...</p>
      </section>
    </div>
  </MairieLayout>
</template>
