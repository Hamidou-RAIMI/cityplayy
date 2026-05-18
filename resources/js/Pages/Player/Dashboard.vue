<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const cities = ref([
  { id: 1, name: 'Cotonou', region: 'Littoral', description: 'Découverte urbaine entre lagune et marchés colorés.' },
  { id: 2, name: 'Ouidah', region: 'Atlantique', description: 'Chemin historique, monuments et énigmes culturelles.' },
]);

const selectedCity = ref(cities.value[0]?.id || null);

const nearbyQuests = ref([
  { id: 11, title: 'La place des ancêtres', city_id: 1, distance: 180, steps: 5, type: 'Histoire' },
  { id: 12, title: 'Secret du village de pêcheurs', city_id: 1, distance: 420, steps: 6, type: 'Aventure' },
]);

function selectCity(id) {
  selectedCity.value = id;
}

function refresh() {
  // placeholder : charger de nouvelles quêtes depuis l'API
}

function startQuest(cityId) {
  router.get('/home', { city_id: cityId });
}

function viewDetails(id) {
  router.get(`/quests/${id}`);
}
function logout() {
  router.post(route('logout'));
}
</script>
<template>
  
  <div class="min-h-screen bg-slate-950 text-white px-4 py-6">
    
    <div class="max-w-5xl mx-auto space-y-6">
      <button 
  @click="logout" 
  class="text-xs bg-red-500/10 text-red-400 border border-red-500/20 px-4 py-2 rounded-xl hover:bg-red-500 hover:text-white transition"
>
  Déconnexion
</button>
      <header class="flex items-end justify-between">
        <div>
          <p class="text-xs uppercase tracking-[0.35em] text-neutral-500">Parcours joueur</p>
          <h1 class="mt-2 text-3xl font-semibold">Choisissez une ville</h1>
        </div>
      </header>

      <section class="grid gap-4 md:grid-cols-2">
        <button
          v-for="city in cities"
          :key="city.id"
          @click="selectCity(city.id)"
          :class="[
            'group rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-5 text-left transition',
            selectedCity === city.id ? 'ring-2 ring-cyan-500/30' : 'hover:border-cyan-500/20'
          ]"
        >
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">Ville</p>
              <h2 class="mt-3 text-xl font-semibold">{{ city.name }}</h2>
            </div>
            <span class="rounded-full border border-neutral-800 bg-slate-800/80 px-3 py-1 text-xs text-neutral-300">{{ city.region }}</span>
          </div>
          <p class="mt-4 text-sm leading-6 text-neutral-300">{{ city.description }}</p>
        </button>
      </section>

      <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/60 p-5">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs uppercase tracking-[0.25em] text-neutral-400">Quêtes proches</p>
            <h2 class="mt-2 text-xl font-semibold">À portée de main</h2>
          </div>
          <button @click="refresh" class="text-sm text-cyan-300">Rafraîchir</button>
        </div>

        <div class="mt-5 space-y-3">
          <div
            v-for="quest in nearbyQuests"
            :key="quest.id"
            class="rounded-3xl border border-neutral-800 bg-slate-900/60 p-4 flex flex-col gap-4"
          >
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="text-sm font-semibold">{{ quest.title }}</p>
                <p class="mt-1 text-xs text-neutral-400">{{ quest.distance }} m • {{ quest.steps }} étapes</p>
              </div>
              <span class="text-xs uppercase text-neutral-400 bg-slate-800/80 px-3 py-1 rounded-full">{{ quest.type }}</span>
            </div>
            <div class="flex gap-3">
              <button @click="startQuest(quest.city_id)" class="flex-1 rounded-3xl border border-cyan-500/20 bg-cyan-500/10 px-4 py-3 text-sm text-cyan-300">Lancer</button>
              <button @click="viewDetails(quest.id)" class="flex-1 rounded-3xl border border-neutral-800 bg-slate-950/50 px-4 py-3 text-sm text-neutral-300">Voir</button>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

