<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';

const props = defineProps(['environments', 'locations']);
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6">
      <header>
        <h1 class="text-2xl font-semibold">🗺️ Carte de jeu</h1>
      </header>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-6">
        <h2 class="text-lg font-semibold mb-4">Carte interactive</h2>
        <p class="text-neutral-500 mb-6">
          Carte à venir (intégration de Leaflet ou Google Maps)
        </p>

        <div class="space-y-4">
          <h3 class="text-md font-semibold text-neutral-400">Lieux disponibles ({{ locations?.length || 0 }})</h3>
          <div v-if="locations && locations.length > 0" class="grid gap-3 md:grid-cols-2">
            <div v-for="loc in locations" :key="loc.id" class="rounded-xl border border-neutral-800 bg-slate-950/70 p-4">
              <h4 class="font-semibold text-white">{{ loc.name }}</h4>
              <p class="text-neutral-400 text-sm">
                Ville : {{ loc.environment?.name || 'Non affectée' }}
              </p>
              <p v-if="loc.description" class="text-neutral-500 text-sm mt-2">
                {{ loc.description }}
              </p>
            </div>
          </div>
          <p v-else class="text-neutral-500">
            Aucun lieu pour le moment.
          </p>
        </div>
      </section>
    </div>
  </PlayerLayout>
</template>
