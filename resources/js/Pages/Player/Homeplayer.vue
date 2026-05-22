<script setup>

import { computed, onMounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import axios from 'axios';

const props = defineProps({
  userPseudo: { type: String, default: 'Aventurier' },
  levelBadge: { type: Number, default: 7 },
  citiesExplored: { type: Number, default: 0 },
  puzzlesSolved: { type: Number, default: 0 },
  abandonedCount: { type: Number, default: 0 },
  activeChallenges: { type: Number, default: 2 },
  totalPoints: { type: Number, default: 0 }
});

const userPseudo = ref(props.userPseudo);
const levelBadge = ref(props.levelBadge);
const citiesExplored = ref(props.citiesExplored);
const puzzlesSolved = ref(props.puzzlesSolved);
const abandonedCount = ref(props.abandonedCount);
const activeChallenges = ref(props.activeChallenges);
const totalPoints = ref(props.totalPoints);
const notifications = ref([]);

function showNotification(message, type = 'info') {
  const id = Date.now() + Math.random().toString(36).substr(2, 9);
  notifications.value.push({ id, message, type });
  setTimeout(() => {
    notifications.value = notifications.value.filter(n => n.id !== id);
  }, 4500);
}

const inviteCode = ref('');
const selectedMode = ref('solo');
const selectedLocomotion = ref('pieds');
const selectedTime = ref(20);
const isModalOpen = ref(false);
const cities = ref([]);
const selectedCity = ref(null);
const selectedDifficulty = ref('1');

// États pour la gestion d'équipe
const activeTeam = ref(null);
const newTeamName = ref('');
const isCreatingTeam = ref(false);
const isCopied = ref(false);

const isCheckingLocation = ref(false);
const showProximityConfirmModal = ref(false);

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
    const sessionCheck = await axios.post('/api/game/start', {});
    if (sessionCheck.data.success && sessionCheck.data.has_active_session) {
      router.visit('/game');
      return;
    }
  } catch (e) {
    console.log('Pas de session active');
  }
  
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
    const list = data.environments || data;
    cities.value = list;
    if (!selectedCity.value && list.length > 0) {
      selectedCity.value = list[0].id;
    }
  } catch (error) {
    console.error('Impossible de charger les villes :', error);
  }
});

function handleLogout() {
  router.post(route('logout'));
}

function handleStartGame() {
  isModalOpen.value = true;
}

// Créer une équipe
async function handleCreateTeam() {
  if (!newTeamName.value.trim()) return;
  
  isCreatingTeam.value = true;
  try {
    const response = await axios.post('/api/team/create', { 
      name: newTeamName.value 
    });
    
    if (response.data.success) {
      activeTeam.value = response.data.team;
      newTeamName.value = '';
      showNotification('Équipe créée avec succès ! 🎉', 'success');
    }
  } catch (error) {
    showNotification(error.response?.data?.message || 'Erreur lors de la création de l\'équipe.', 'error');
  } finally {
    isCreatingTeam.value = false;
  }
}

// Copier le lien d'invitation
function copyInviteLink() {
  if (!activeTeam.value) return;
  navigator.clipboard.writeText(activeTeam.value.invite_url);
  isCopied.value = true;
  showNotification('Lien d\'invitation copié !', 'success');
  setTimeout(() => {
    isCopied.value = false;
  }, 2000);
}

// Rafraîchir l'équipe
async function fetchActiveTeam() {
  try {
    const response = await axios.get('/api/team/active');
    if (response.data.success) {
      activeTeam.value = response.data.team;
    }
  } catch (error) {
    console.error('Erreur lors du chargement de l\'équipe:', error);
  }
}

function getDistanceInMeters(lat1, lon1, lat2, lon2) {
  const R = 6371000; // Rayon de la terre en mètres
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}

function confirmAndStart(bypassProximity = false) {
  if (!selectedCity.value) return;

  const city = cities.value.find(c => c.id === selectedCity.value);
  if (!city) return;

  // Si la ville n'a pas de coordonnées configurées ou si le joueur bypass, on commence directement
  if (!city.center_coords || bypassProximity) {
    proceedToStartGame();
    return;
  }

  if (!navigator.geolocation) {
    proceedToStartGame();
    return;
  }

  isCheckingLocation.value = true;
  navigator.geolocation.getCurrentPosition(
    (position) => {
      isCheckingLocation.value = false;
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;
      const distance = getDistanceInMeters(lat, lon, city.center_coords.latitude, city.center_coords.longitude);

      if (distance > 15000) { // 15 km de seuil
        // Hors de la ville choisie ! On affiche le popup de confirmation/avertissement
        showProximityConfirmModal.value = true;
      } else {
        proceedToStartGame();
      }
    },
    (error) => {
      console.error('Erreur GPS :', error);
      isCheckingLocation.value = false;
      // Par sécurité, on propose le popup en cas d'erreur de récupération GPS
      showProximityConfirmModal.value = true;
    },
    { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
  );
}

async function proceedToStartGame() {
  try {
    const response = await axios.post('/api/game/start', {
      mode: selectedMode.value,
      locomotion: selectedLocomotion.value,
      time_in_minutes: selectedTime.value,
      city_id: selectedCity.value,
      difficulty: selectedDifficulty.value,
    });

    if (response.data.success) {
      isModalOpen.value = false;
      showProximityConfirmModal.value = false;
      router.visit('/game');
    } else {
      showNotification(response.data.message || 'Erreur lors du démarrage', 'error');
    }
  } catch (error) {
    console.error('Erreur lors du démarrage :', error);
    showNotification(error.response?.data?.message || 'Erreur lors du démarrage de l\'aventure.', 'error');
  }
}

function handleJoinTeam() {
  if (!inviteCode.value) return;
  router.post('/api/team/join', {
    token: inviteCode.value
  }, {
    onSuccess: () => {
      router.visit('/game');
    }
  });
}

function handleViewChallenges() {
  router.visit('/game');
}
</script>
<template>
  <PlayerLayout>
    <div class="max-w-6xl mx-auto grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 text-slate-700">
      <!-- Welcome Card -->
      <section class="lg:col-span-2 bg-white/40 border border-white/50 backdrop-blur-md rounded-[2.5rem] p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400 font-bold">Bienvenue</p>
            <h1 class="mt-3 text-3xl font-black leading-tight bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">{{ userPseudo }}</h1>
          </div>
          <button @click="handleLogout" class="inline-flex items-center gap-2 rounded-2xl border border-white/50 bg-white/40 px-4 py-2 text-xs font-bold text-slate-600 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff] hover:shadow-inner active:scale-95 transition-all">
            Déconnexion
          </button>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
          <span class="rounded-xl bg-green-500/10 border border-green-200/20 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-green-600 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)]">Level {{ levelBadge }}</span>
          <span class="rounded-xl bg-slate-200/50 border border-white/40 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-slate-500 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)]">Mobile Player</span>
        </div>
      </section>

      <!-- Stats Cards -->
      <section class="bg-gradient-to-br from-amber-400/20 to-amber-500/10 border border-amber-300/30 backdrop-blur-md rounded-[2rem] p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wider text-amber-600 font-bold">Points cumulés</p>
        <p class="mt-4 text-4xl font-extrabold text-amber-500 flex items-baseline gap-1">
          {{ totalPoints }}
          <span class="text-sm font-black uppercase text-amber-600">pts</span>
        </p>
      </section>

      <section class="bg-white/40 border border-white/50 backdrop-blur-md rounded-[2rem] p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Villes explorées</p>
        <p class="mt-4 text-4xl font-extrabold text-slate-700">{{ citiesExplored }}</p>
      </section>

      <section class="bg-white/40 border border-white/50 backdrop-blur-md rounded-[2rem] p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wider text-cyan-600 font-bold">Énigmes résolues</p>
        <p class="mt-4 text-4xl font-extrabold text-cyan-600">{{ puzzlesSolved }}</p>
      </section>

      <section class="bg-white/40 border border-white/50 backdrop-blur-md rounded-[2rem] p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wider text-red-500 font-bold">Énigmes abandonnées</p>
        <p class="mt-4 text-4xl font-extrabold text-red-500">{{ abandonedCount }}</p>
      </section>

      <!-- Launch Game Card -->
      <section class="md:col-span-2 bg-gradient-to-br from-white/60 to-white/30 border border-white/60 backdrop-blur-md rounded-[2.5rem] p-6 shadow-[16px_16px_32px_rgba(163,177,198,0.25),-16px_-16px_32px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <div class="flex items-center justify-between gap-4">
          <div>
            <p class="text-xs uppercase tracking-[0.28em] text-slate-400 font-bold">Prêt pour l’aventure ?</p>
            <h2 class="mt-3 text-3xl font-black leading-tight text-slate-800">Lancer une Partie</h2>
          </div>
          <span class="rounded-xl bg-slate-200/50 border border-white/40 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.25em] text-cyan-600 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)]">Mode Jeu</span>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
          <button
            @click="handleStartGame"
            class="inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-4 text-base font-extrabold text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all duration-300"
          >
            Démarrer le jeu
          </button>
          <Link
            href="/enigmes"
            class="inline-flex w-full items-center justify-center rounded-2xl bg-white/60 border border-white/50 px-6 py-4 text-base font-extrabold text-slate-700 shadow-[2px_2px_8px_rgba(163,177,198,0.2)] hover:bg-white/70 active:scale-95 transition-all duration-300"
          >
            Voir mes énigmes
          </Link>
          <Link
            href="/historique"
            class="inline-flex w-full items-center justify-center rounded-2xl bg-white/60 border border-white/50 px-6 py-4 text-base font-extrabold text-slate-700 shadow-[2px_2px_8px_rgba(163,177,198,0.2)] hover:bg-white/70 active:scale-95 transition-all duration-300"
          >
            Voir mon historique
          </Link>
        </div>
      </section>

      <!-- Active Challenges Card -->
      <section class="bg-white/40 border border-white/50 backdrop-blur-md rounded-[2rem] p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] transition-all duration-300 hover:-translate-y-0.5">
        <p class="text-xs uppercase tracking-wider text-slate-400 font-bold">Défis en cours</p>
        <div class="mt-5 space-y-3">
          <div class="rounded-xl bg-white/30 p-3 border border-white/40 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1)]">
            <p class="text-[10px] uppercase font-bold text-slate-400">Challenges actifs</p>
            <p class="mt-2 text-2xl font-black text-slate-700">{{ activeChallenges }}</p>
          </div>
          <button @click="handleViewChallenges" class="w-full rounded-xl bg-white/60 border border-white/60 px-4 py-3 text-xs font-bold uppercase tracking-wider text-cyan-600 shadow-[2px_2px_5px_rgba(163,177,198,0.15),-2px_-2px_5px_#ffffff] hover:shadow-inner active:scale-95 transition-all">
            Voir les défis
          </button>
        </div>
      </section>
    </div>

    <!-- Start Adventure Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/30 backdrop-blur-sm px-4 py-6" @click.self="isModalOpen = false">
      <div class="w-full max-w-3xl rounded-[2.5rem] bg-[#e8ecf1]/90 backdrop-blur-md border border-white/50 p-6 shadow-[0_-24px_80px_rgba(163,177,198,0.25)] max-h-[85vh] overflow-y-auto transition-all duration-300 ease-out text-slate-700">
        <div class="mx-auto mb-6 h-1.5 w-12 rounded-full bg-slate-300"></div>

        <div class="space-y-6">
          <div>
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400 font-bold">Choix de la ville</p>
            <div class="mt-4 space-y-3">
              <button
                v-for="city in cities"
                :key="city.id"
                type="button"
                @click="selectedCity = city.id"
                :class="selectedCity === city.id ? 'border-cyan-400 bg-white shadow-[inset_2px_2px_5px_rgba(163,177,198,0.15)] text-cyan-600 font-bold' : 'border-white/50 bg-white/30 text-slate-600'"
                class="w-full rounded-2xl border px-4 py-4 text-left transition hover:border-cyan-400 active:scale-95 font-medium shadow-sm flex items-center justify-between"
              >
                <span>{{ city.name }}</span>
                <span v-if="selectedCity === city.id" class="text-cyan-500">📍</span>
              </button>
              <div v-if="cities.length === 0" class="rounded-2xl border border-white/50 bg-white/20 px-4 py-4 text-xs text-slate-400 text-center font-bold">
                Chargement des villes...
              </div>
            </div>
          </div>

          <!-- Mode de jeu -->
          <div class="space-y-2">
            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mode de jeu</label>
            <div class="grid grid-cols-3 gap-2">
              <button
                type="button"
                v-for="m in ['solo', 'equipe', 'challenge']"
                :key="m"
                @click="selectedMode = m"
                :class="selectedMode === m ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                class="py-2.5 rounded-xl text-xs transition uppercase tracking-wider text-center capitalize shadow-sm"
              >
                {{ m }}
              </button>
            </div>
          </div>

          <!-- Gestion de l'équipe (s'affiche uniquement si le mode est Équipe) -->
          <div v-if="selectedMode === 'equipe'" class="p-4 rounded-3xl border border-white/40 bg-white/20 space-y-4 animate-in fade-in slide-in-from-top-4 duration-200">
            <h4 class="text-[10px] font-black uppercase tracking-wider text-cyan-600 font-bold">
              👥 Gestion de votre Équipe (Max 10 joueurs)
            </h4>

            <!-- Si l'utilisateur n'a pas encore d'équipe -->
            <div v-if="!activeTeam" class="space-y-3">
              <p class="text-xs text-slate-400 font-bold">Vous n'avez pas encore d'équipe pour cette partie. Créez-en une pour inviter vos amis !</p>
              <div class="flex gap-2">
                <input
                  type="text"
                  v-model="newTeamName"
                  placeholder="Nom de l'équipe..."
                  class="flex-1 bg-white/50 border border-white/50 rounded-xl px-4 py-2 text-xs text-slate-700 outline-none focus:border-cyan-500 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] font-bold"
                />
                <button
                  type="button"
                  @click="handleCreateTeam"
                  :disabled="!newTeamName.trim() || isCreatingTeam"
                  class="bg-cyan-500 hover:bg-cyan-600 text-slate-950 font-extrabold px-4 py-2 rounded-xl text-xs transition disabled:opacity-50"
                >
                  {{ isCreatingTeam ? 'Création...' : 'Créer' }}
                </button>
              </div>
            </div>

            <!-- Si l'utilisateur a créé ou rejoint une équipe -->
            <div v-else class="space-y-4">
              <div class="flex items-center justify-between">
                <div>
                  <span class="text-xs text-slate-400 block font-bold">Équipe active :</span>
                  <strong class="text-sm text-slate-800 font-extrabold">{{ activeTeam.name }}</strong>
                </div>
                <button
                  type="button"
                  @click="copyInviteLink"
                  class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5"
                  :class="isCopied ? 'bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 shadow-inner' : 'bg-white/60 text-cyan-600 border border-white/50 hover:bg-white/70 shadow-sm'"
                >
                  {{ isCopied ? 'Lien copié ! ✔️' : '🔗 Inviter des amis' }}
                </button>
              </div>

              <!-- Liste des membres de l'équipe (Max 10) -->
              <div class="space-y-2">
                <div class="flex justify-between items-center text-[9px] text-slate-400 uppercase font-black">
                  <span>Membres ({{ activeTeam.members?.length || 0 }} / 10)</span>
                  <span class="text-cyan-600 cursor-pointer hover:underline" @click="fetchActiveTeam">🔄 Rafraîchir</span>
                </div>
                <div class="grid grid-cols-2 gap-1.5">
                  <div
                    v-for="member in activeTeam.members"
                    :key="member.id"
                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/40 border border-white/50 text-xs text-slate-600 font-bold"
                  >
                    <span class="text-slate-400 text-[10px]">👤</span>
                    <span class="truncate">{{ member.name }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Gestion du Défi (s'affiche uniquement si le mode est Challenge) -->
          <div v-if="selectedMode === 'challenge'" class="p-5 rounded-3xl border border-cyan-200/50 bg-cyan-50/30 space-y-3 animate-in fade-in slide-in-from-top-4 duration-200 text-center">
            <h4 class="text-sm font-black uppercase tracking-wider text-cyan-700">
              ⚔️ Mode Duel
            </h4>
            <p class="text-xs text-slate-600 font-bold leading-relaxed max-w-[250px] mx-auto">
              Affrontez un autre joueur en temps réel !<br/>
              <span class="text-slate-500 font-medium text-[10px]">Configurez et démarrez la partie pour obtenir votre lien d'invitation à partager.</span>
            </p>
          </div>

          <!-- Moyen de déplacement -->
          <div class="space-y-2">
            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moyen de déplacement</label>
            <div class="grid grid-cols-3 gap-2">
              <button
                type="button"
                v-for="l in [{val: 'pieds', label: '🚶 Pieds'}, {val: 'velo', label: '🚲 Vélo'}, {val: 'voiture', label: '🚗 Voiture'}]"
                :key="l.val"
                @click="selectedLocomotion = l.val"
                :class="selectedLocomotion === l.val ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                class="py-2.5 rounded-xl text-xs transition uppercase tracking-wider text-center shadow-sm"
              >
                {{ l.label }}
              </button>
            </div>
          </div>

          <!-- Durée de jeu -->
          <div class="space-y-2">
            <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Durée de jeu</label>
            <div class="grid grid-cols-4 gap-2">
              <button
                type="button"
                v-for="t in [{val: 30, label: '30m'}, {val: 60, label: '1h'}, {val: 120, label: '2h'}, {val: 180, label: '3h'}]"
                :key="t.val"
                @click="selectedTime = t.val"
                :class="selectedTime === t.val ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                class="py-2.5 rounded-xl text-xs transition uppercase tracking-wider text-center shadow-sm"
              >
                {{ t.label }}
              </button>
            </div>
          </div>

          <div>
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400 font-bold">Difficulté</p>
            <div class="mt-4 flex flex-wrap gap-2">
              <button
                v-for="level in difficulties"
                :key="level.value"
                type="button"
                @click="selectedDifficulty = level.value"
                :class="selectedDifficulty === level.value ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-600 border border-white/50'"
                class="rounded-xl px-4 py-3 text-xs font-semibold uppercase tracking-wider transition hover:bg-cyan-500/10 active:scale-95 shadow-sm"
              >
                {{ level.label }}
              </button>
            </div>
          </div>

          <div class="rounded-2xl bg-white/30 border border-white/40 p-4 text-xs font-bold text-slate-500 space-y-1 shadow-[inset_1px_1px_4px_rgba(0,0,0,0.02)] capitalize">
            <p>Mode : <span class="text-slate-800 font-extrabold">{{ selectedMode }}</span></p>
            <p>Locomotion : <span class="text-slate-800 font-extrabold">{{ selectedLocomotion }}</span></p>
            <p>Temps : <span class="text-slate-800 font-extrabold">{{ selectedTime }} min</span></p>
            <p>Ville : <span class="text-slate-800 font-extrabold">{{ selectedCityName }}</span></p>
            <p>Difficulté : <span class="text-slate-800 font-extrabold">{{ difficultyLabel }}</span></p>
          </div>

          <div class="grid gap-3">
            <button
              @click="confirmAndStart(false)"
              :disabled="isCheckingLocation"
              class="w-full rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-5 py-4 text-base font-extrabold text-white transition hover:from-cyan-300 hover:to-blue-400 active:scale-95 flex items-center justify-center gap-2 disabled:opacity-50 shadow-md"
            >
              <span v-if="isCheckingLocation" class="animate-spin text-lg">⏳</span>
              <span>{{ isCheckingLocation ? 'Localisation GPS...' : "Confirmer et lancer l'aventure" }}</span>
            </button>
            <button @click="isModalOpen = false" class="w-full rounded-2xl bg-white/40 border border-white/50 px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-600 transition hover:bg-white/60 active:scale-95">
              Annuler
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Proximity Confirm Modal -->
    <div v-if="showProximityConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
      <div class="w-full max-w-md rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 text-slate-700">
        <div class="text-center space-y-2">
          <span class="rounded-xl bg-cyan-500/10 border border-cyan-200/20 px-4 py-1.5 text-xs font-black tracking-wider text-cyan-600 uppercase">
            📍 Sélectionner votre ville
          </span>
          <h3 class="text-xl font-black tracking-tight text-slate-800 mt-2">Ville non détectée</h3>
          <p class="text-xs text-slate-500">
            Vous ne semblez pas vous trouver dans la ville sélectionnée (<span class="text-cyan-600 font-bold">{{ selectedCityName }}</span>).
          </p>
        </div>

        <div class="rounded-2xl border border-white/50 bg-white/30 p-4 text-center text-xs font-bold leading-relaxed text-slate-500 shadow-sm">
          <p>
            Veuillez sélectionner la ville dans laquelle vous vous trouvez pour jouer aux énigmes correspondantes.<br/><br/>
            Souhaitez-vous quand même lancer le jeu pour la ville de <span class="text-slate-800 font-black">{{ selectedCityName }}</span> ?
          </p>
        </div>

        <div class="grid gap-3">
          <button
            @click="confirmAndStart(true)"
            class="w-full py-4 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 text-xs font-extrabold uppercase tracking-wider text-white shadow-md transition active:scale-95"
          >
            Confirmer et démarrer quand même
          </button>
          <button
            @click="showProximityConfirmModal = false"
            class="w-full py-4 rounded-2xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 shadow-sm transition active:scale-95"
          >
            Choisir une autre ville 
          </button>
        </div>
      </div>
    </div>

    <!-- Notification Toasts (Centré en haut de l'écran) -->
    <div class="fixed top-5 left-1/2 -translate-x-1/2 z-50 space-y-3 max-w-md w-[90%] pointer-events-none">
      <div
        v-for="notif in notifications"
        :key="notif.id"
        class="pointer-events-auto w-full overflow-hidden rounded-2xl border border-white/50 bg-white/80 p-4 shadow-[0_15px_45px_rgba(163,177,198,0.25)] backdrop-blur-md flex items-center gap-3 animate-in slide-in-from-top-4 duration-300 text-slate-700"
      >
        <span v-if="notif.type === 'success'" class="text-emerald-500 text-lg">✔️</span>
        <span v-else-if="notif.type === 'error'" class="text-red-500 text-lg">⚠️</span>
        <span v-else class="text-cyan-500 text-lg">💡</span>
        <p class="text-xs font-bold leading-relaxed">{{ notif.message }}</p>
      </div>
    </div>
  </PlayerLayout>
</template>
