<script setup>
import { computed, onMounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
const userPseudo = ref('Aventurier');
const levelBadge = ref(7);
const citiesExplored = ref(4);
const puzzlesSolved = ref(28);
const activeChallenges = ref(2);
const inviteCode = ref('');
const selectedMode = ref('solo');
const selectedLocomotion = ref('pieds');
const selectedTime = ref(20);
const isModalOpen = ref(false);
const cities = ref([]);
const selectedCity = ref(null);
const selectedDifficulty = ref('1');

const difficulties = ref([
  { value: 'enfant', label: 'Enfant' },
  { value: '1', label: 'Force 1' },
  { value: '2', label: 'Force 2' },
  { value: '3', label: 'Force 3' },
]);

const selectedCityName = computed(() => cities.value.find(city => city.id === selectedCity.value)?.name || 'Aucune');
const difficultyLabel = computed(() => difficulties.value.find(level => level.value === selectedDifficulty.value)?.label || 'Enfant');

onMounted(async () => {
  try {
    const response = await fetch('/api/villes', {
      method: 'GET',
      headers: {
        Accept: 'application/json',
      },
      credentials: 'include',
    });

    if (!response.ok) {
      throw new Error('Erreur lors du chargement des villes');
    }

    const data = await response.json();
    cities.value = data;
    if (!selectedCity.value && data.length > 0) {
      selectedCity.value = data[0].id;
    }
  } catch (error) {
    console.error('Impossible de charger les villes :', error);
  }
});

function handleLogout() {
  console.log('Déconnexion demandée');
}

function handleStartGame() {
  isModalOpen.value = true;
}

function confirmAndStart() {
  if (!selectedCity.value) return;

  router.post('/api/game/start', {
    mode: selectedMode.value,
    locomotion: selectedLocomotion.value,
    time: selectedTime.value,
    city_id: selectedCity.value,
    difficulty: selectedDifficulty.value,
  }, {
    onSuccess: () => {
      isModalOpen.value = false;
    },
    onError: (errors) => {
      console.error('Erreur lors du lancement :', errors);
    },
  });
}

function handleJoinTeam() {
  console.log('Rejoindre une équipe avec', inviteCode.value);
}

function handleViewChallenges() {
  console.log('Voir les défis en cours');
}
</script>
<template>
    <PlayerLayout>
  <div class="min-h-screen bg-slate-950 text-white px-4 py-6 relative">
    <div class="max-w-6xl mx-auto grid gap-4 grid-cols-1 md:grid-cols-4">
      <section class="md:col-span-2 bg-slate-900/80 border border-neutral-800 backdrop-blur-md rounded-3xl p-6 shadow-[0_20px_60px_rgba(0,0,0,0.35)] transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-sm uppercase tracking-[0.3em] text-neutral-400">Bienvenue</p>
            <h1 class="mt-3 text-3xl font-semibold leading-tight">{{ userPseudo }}</h1>
          </div>
          <button @click="handleLogout" class="inline-flex items-center gap-2 rounded-2xl border border-neutral-800 bg-slate-900/70 px-4 py-2 text-sm text-neutral-200 transition hover:bg-slate-800 active:scale-95">
            Déconnexion
          </button>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
          <span class="rounded-2xl bg-neutral-800/90 px-4 py-2 text-xs uppercase tracking-[0.2em] text-green-300">Level {{ levelBadge }}</span>
          <span class="rounded-2xl bg-neutral-800/90 px-4 py-2 text-xs uppercase tracking-[0.2em] text-neutral-300">Mobile Player</span>
        </div>
      </section>

      <section class="bg-slate-900/80 border border-neutral-800 backdrop-blur-md rounded-3xl p-5 transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
        <p class="text-sm text-neutral-400">Villes explorées</p>
        <p class="mt-4 text-4xl font-semibold">{{ citiesExplored }}</p>
      </section>

      <section class="bg-slate-900/80 border border-neutral-800 backdrop-blur-md rounded-3xl p-5 transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
        <p class="text-sm text-neutral-400">Énigmes résolues</p>
        <p class="mt-4 text-4xl font-semibold">{{ puzzlesSolved }}</p>
      </section>

      <section class="md:col-span-2 bg-gradient-to-br from-slate-900/90 via-slate-800/90 to-slate-700/90 border border-neutral-800 backdrop-blur-md rounded-[2.5rem] p-6 shadow-[0_24px_80px_rgba(0,0,0,0.45)] transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
        <div class="flex items-center justify-between gap-4">
          <div>
            <p class="text-sm uppercase tracking-[0.28em] text-neutral-400">Prêt pour l’aventure ?</p>
            <h2 class="mt-3 text-3xl font-semibold leading-tight">Lancer une Partie</h2>
          </div>
          <span class="rounded-3xl bg-slate-950/70 px-4 py-2 text-xs uppercase tracking-[0.25em] text-cyan-300">Dark mode</span>
        </div>

        <div class="mt-8 grid gap-3 md:grid-cols-3">
          <label class="rounded-2xl bg-slate-900/80 p-4 border border-neutral-800">
            <span class="block text-xs text-neutral-400">Mode</span>
            <select v-model="selectedMode" class="mt-3 w-full rounded-2xl bg-slate-950/70 border border-neutral-800 px-3 py-3 text-white outline-none focus:border-cyan-400">
              <option value="solo">Solo</option>
              <option value="equipe">Équipe</option>
              <option value="challenge">Challenge</option>
            </select>
          </label>

          <label class="rounded-2xl bg-slate-900/80 p-4 border border-neutral-800">
            <span class="block text-xs text-neutral-400">Locomotion</span>
            <select v-model="selectedLocomotion" class="mt-3 w-full rounded-2xl bg-slate-950/70 border border-neutral-800 px-3 py-3 text-white outline-none focus:border-cyan-400">
              <option value="pieds">Pieds</option>
              <option value="velo">Vélo</option>
              <option value="voiture">Voiture</option>
            </select>
          </label>

          <label class="rounded-2xl bg-slate-900/80 p-4 border border-neutral-800">
            <span class="block text-xs text-neutral-400">Temps (min)</span>
            <input type="number" v-model.number="selectedTime" min="5" class="mt-3 w-full rounded-2xl bg-slate-950/70 border border-neutral-800 px-3 py-3 text-white outline-none focus:border-cyan-400" />
          </label>
        </div>

        <button @click="handleStartGame" class="mt-6 inline-flex w-full items-center justify-center rounded-3xl bg-cyan-500/15 px-6 py-4 text-lg font-semibold text-cyan-300 border border-cyan-500/20 transition hover:bg-cyan-500/20 active:scale-95">
          Choisir ma ville et démarrer
        </button>
      </section>

      <section class="bg-slate-900/80 border border-neutral-800 backdrop-blur-md rounded-3xl p-5 transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
        <div class="flex items-center justify-between gap-3">
          <div>
            <p class="text-sm text-neutral-400">Rejoindre une équipe</p>
            <p class="mt-2 text-2xl font-semibold">Code invité</p>
          </div>
        </div>
        <div class="mt-5 flex gap-3">
          <input v-model="inviteCode" placeholder="ABCD12" class="w-full rounded-2xl bg-slate-950/70 border border-neutral-800 px-4 py-3 text-white outline-none focus:border-cyan-400" />
          <button @click="handleJoinTeam" class="rounded-2xl bg-slate-800/90 px-4 py-3 text-sm font-semibold text-cyan-300 transition hover:bg-slate-700/90 active:scale-95">
            Rejoindre
          </button>
        </div>
      </section>

      <section class="bg-slate-900/80 border border-neutral-800 backdrop-blur-md rounded-3xl p-5 transition-all duration-200 hover:-translate-y-0.5 active:scale-95">
        <p class="text-sm text-neutral-400">Défis en cours</p>
        <div class="mt-5 space-y-3">
          <div class="rounded-3xl bg-slate-950/70 p-4 border border-neutral-800">
            <p class="text-sm text-neutral-400">Challenges actifs</p>
            <p class="mt-2 text-2xl font-semibold">{{ activeChallenges }}</p>
          </div>
          <button @click="handleViewChallenges" class="w-full rounded-2xl bg-slate-800/90 px-4 py-3 text-sm font-semibold text-cyan-300 transition hover:bg-slate-700/90 active:scale-95">
            Voir les défis
          </button>
        </div>
      </section>
    </div>

    <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-end justify-center bg-black/60 backdrop-blur-sm px-4 py-6" @click.self="isModalOpen = false">
      <div class="w-full max-w-3xl rounded-t-[2.5rem] bg-slate-900 border-t border-neutral-800 p-6 shadow-[0_-24px_80px_rgba(0,0,0,0.35)] max-h-[85vh] overflow-y-auto transition-all duration-300 ease-out">
        <div class="mx-auto mb-6 h-1.5 w-12 rounded-full bg-neutral-700"></div>

        <div class="space-y-6">
          <div>
            <p class="text-sm uppercase tracking-[0.3em] text-neutral-400">Choix de la ville</p>
            <div class="mt-4 space-y-3">
              <button
                v-for="city in cities"
                :key="city.id"
                type="button"
                @click="selectedCity = city.id"
                :class="selectedCity === city.id ? 'border-cyan-400 bg-slate-800 text-white' : 'border-neutral-800 bg-slate-950/60 text-neutral-300'"
                class="w-full rounded-3xl border px-4 py-4 text-left transition hover:border-cyan-400 active:scale-95"
              >
                <div class="text-base font-semibold">{{ city.name }}</div>
              </button>
              <div v-if="cities.length === 0" class="rounded-3xl border border-neutral-800 bg-slate-950/70 px-4 py-4 text-sm text-neutral-400">
                Chargement des villes...
              </div>
            </div>
          </div>

          <div>
            <p class="text-sm uppercase tracking-[0.3em] text-neutral-400">Difficulté</p>
            <div class="mt-4 flex flex-wrap gap-2">
              <button
                v-for="level in difficulties"
                :key="level.value"
                type="button"
                @click="selectedDifficulty = level.value"
                :class="selectedDifficulty === level.value ? 'bg-cyan-500 text-slate-950' : 'bg-slate-950/70 text-neutral-300'"
                class="rounded-3xl border border-neutral-800 px-4 py-3 text-sm font-medium transition hover:bg-cyan-500/10 active:scale-95"
              >
                {{ level.label }}
              </button>
            </div>
          </div>

          <div class="rounded-3xl bg-slate-950/70 border border-neutral-800 p-4 text-sm text-neutral-300">
            <p>Mode : <span class="text-white">{{ selectedMode }}</span></p>
            <p>Locomotion : <span class="text-white">{{ selectedLocomotion }}</span></p>
            <p>Temps : <span class="text-white">{{ selectedTime }} min</span></p>
            <p>Ville : <span class="text-white">{{ selectedCityName }}</span></p>
            <p>Difficulté : <span class="text-white">{{ difficultyLabel }}</span></p>
          </div>

          <div class="grid gap-3">
            <button @click="confirmAndStart" class="w-full rounded-3xl bg-cyan-500 px-5 py-4 text-lg font-bold text-slate-950 transition hover:bg-cyan-400 active:scale-95">
              Confirmer et lancer l'aventure
            </button>
            <button @click="isModalOpen = false" class="w-full rounded-3xl bg-slate-950/60 px-5 py-4 text-sm font-semibold text-neutral-300 transition hover:bg-slate-900 active:scale-95">
              Annuler
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
    </PlayerLayout>
</template>


