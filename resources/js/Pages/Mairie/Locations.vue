<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps(['locations', 'environments']);
</script>

<template>
  <MairieLayout>
    <div class="space-y-6">
      <header class="flex items-end justify-between flex-wrap gap-4">
        <h1 class="text-2xl font-semibold">🗺️ Lieux</h1>
        <Link
          :href="route('mairie.locations.create')"
          class="rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-500 transition"
        >
          + Ajouter un lieu
        </Link>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Liste des lieux ({{ locations.length }})</h2>
        
        <div v-if="locations.length > 0" class="space-y-4">
          <div v-for="loc in locations" :key="loc.id" class="flex items-center justify-between gap-4 border-b border-neutral-800 pb-4 last:border-0 last:pb-0 flex-wrap">
            <div class="flex-1 min-w-0">
              <h3 class="text-lg font-semibold text-white">{{ loc.name }}</h3>
              <p class="text-neutral-400 text-sm">
                Environnement : {{ loc.environment?.name || 'Non affecté' }}
              </p>
              <p v-if="loc.description" class="text-neutral-500 text-sm mt-1">
                {{ loc.description }}
              </p>
            </div>
            <div class="text-right">
              <span class="text-neutral-500 text-sm">
                {{ new Date(loc.created_at).toLocaleDateString('fr-FR') }}
              </span>
            </div>
          </div>
        </div>
        
        <p v-else class="text-neutral-500">Aucun lieu pour le moment. Commencez par en créer un !</p>
      </section>
    </div>
  </MairieLayout>
</template>
