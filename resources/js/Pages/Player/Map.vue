<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';

const props = defineProps(['environments', 'locations']);
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6 text-slate-700">
      <header>
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Géolocalisation</span>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-800">🗺️ Carte de jeu</h1>
      </header>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Carte interactive</h2>
        <div class="rounded-2xl border border-white/50 bg-white/20 p-8 text-center shadow-sm mb-6">
          <span class="text-4xl block mb-2">🗺️</span>
          <p class="text-slate-400 text-xs font-bold">
            Intégration de la carte interactive Leaflet / Google Maps en cours...
          </p>
        </div>

        <div class="space-y-4">
          <h3 class="text-sm font-black uppercase tracking-wider text-slate-450">Lieux découverts ({{ locations?.length || 0 }})</h3>
          <div v-if="locations && locations.length > 0" class="grid gap-4 md:grid-cols-2">
            <div v-for="loc in locations" :key="loc.id" class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm">
              <h4 class="text-base font-black text-slate-800">{{ loc.name }}</h4>
              <p class="text-slate-400 text-xs font-bold">
                Ville : <span class="text-cyan-600 font-extrabold">{{ loc.environment?.name || 'Non affectée' }}</span>
              </p>
              <p v-if="loc.description" class="text-slate-500 text-xs mt-2 font-medium leading-relaxed">
                {{ loc.description }}
              </p>
            </div>
          </div>
          <p v-else class="text-slate-400 text-sm font-bold italic text-center py-4">
            Aucun lieu pour le moment.
          </p>
        </div>
      </section>
    </div>
  </PlayerLayout>
</template>
