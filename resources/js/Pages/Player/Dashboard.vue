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
  
  <div class="min-h-screen bg-[#e8ecf1] text-slate-800 px-4 py-8 relative overflow-hidden font-sans">
    <!-- Arrière-plan stylisé pour la profondeur de champ -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-5xl mx-auto space-y-6 relative z-10">
      <div class="flex justify-between items-center">
        <div class="flex items-center gap-2.5">
          <img src="/images/logo.png" alt="CityPlayy Logo" class="h-9 w-auto rounded-xl shadow-[4px_4px_10px_rgba(163,177,198,0.25),-4px_-4px_10px_#ffffff] border border-white/50" />
          <span class="text-lg font-black tracking-wider bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">CityPlayy</span>
        </div>
        <button 
          @click="logout" 
          class="rounded-xl bg-white/40 border border-white/50 px-4 py-2 text-xs font-black uppercase tracking-wider text-red-600 hover:bg-red-500/10 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff] transition active:scale-95"
        >
          Déconnexion 🚪
        </button>
      </div>

      <header class="flex items-end justify-between">
        <div>
          <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Parcours joueur</span>
          <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-800">Choisissez une ville</h1>
        </div>
      </header>

      <section class="grid gap-6 md:grid-cols-2">
        <button
          v-for="city in cities"
          :key="city.id"
          @click="selectCity(city.id)"
          :class="[
            'group rounded-[2.5rem] border border-white/50 p-6 text-left transition relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] active:scale-98',
            selectedCity === city.id ? 'bg-white/60 border-cyan-300' : 'bg-white/35 hover:bg-white/50'
          ]"
        >
          <div class="flex items-start justify-between gap-4">
            <div>
              <span class="text-[9px] font-black uppercase tracking-[0.25em] text-slate-400">Ville</span>
              <h2 class="mt-2 text-xl font-black text-slate-800">{{ city.name }}</h2>
            </div>
            <span class="rounded-xl border border-white/50 bg-white/50 px-3 py-1.5 text-xs font-bold text-slate-600 shadow-sm">{{ city.region }}</span>
          </div>
          <p class="mt-4 text-xs font-medium leading-relaxed text-slate-500">{{ city.description }}</p>
        </button>
      </section>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] text-slate-700">
        <div class="flex items-center justify-between">
          <div>
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 font-bold">Quêtes proches</span>
            <h2 class="mt-2 text-xl font-black text-slate-800">À portée de main</h2>
          </div>
          <button @click="refresh" class="text-xs font-black uppercase tracking-wider text-cyan-600 hover:text-cyan-500">Rafraîchir 🔄</button>
        </div>

        <div class="mt-5 space-y-4">
          <div
            v-for="quest in nearbyQuests"
            :key="quest.id"
            class="rounded-3xl border border-white/50 bg-white/20 p-5 flex flex-col gap-4 shadow-sm"
          >
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="text-base font-black text-slate-800 leading-snug">{{ quest.title }}</p>
                <p class="mt-1 text-xs text-slate-400 font-bold">{{ quest.distance }} m • {{ quest.steps }} étapes</p>
              </div>
              <span class="text-[9px] font-black uppercase tracking-wider text-slate-500 bg-white/55 px-3 py-1.5 rounded-xl border border-white/50 shadow-sm">{{ quest.type }}</span>
            </div>
            <div class="flex gap-3">
              <button @click="startQuest(quest.city_id)" class="flex-1 py-3 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-xs font-black uppercase tracking-wider text-white shadow-md transition active:scale-95">Lancer 🚀</button>
              <button @click="viewDetails(quest.id)" class="flex-1 py-3 rounded-xl bg-white/50 border border-white/55 text-xs font-black uppercase tracking-wider text-slate-600 shadow-sm transition active:scale-95">Voir 👁️</button>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</template>

