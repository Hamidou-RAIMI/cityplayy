<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps(['environments']);

const selectedEnv = ref(null);
const isCheckingLocation = ref(false);
const showProximityConfirmModal = ref(false);
const pendingStartData = ref(null);

// Système de notification Toast
const notifications = ref([]);
function showNotification(message, type = 'info') {
  const id = Date.now() + Math.random().toString(36).substr(2, 9);
  notifications.value.push({ id, message, type });
  setTimeout(() => {
    notifications.value = notifications.value.filter(n => n.id !== id);
  }, 4500);
}

onMounted(() => {
  const params = new URLSearchParams(window.location.search);
  const cityId = params.get('city_id');
  if (cityId) {
    selectedEnv.value = parseInt(cityId);
  }
});

function getDifficultyColor(difficulty) {
  switch(difficulty) {
    case 'enfant': return 'bg-emerald-50 text-emerald-600 border border-emerald-200';
    case '1': return 'bg-cyan-50 text-cyan-600 border border-cyan-200';
    case '2': return 'bg-amber-50 text-amber-600 border border-amber-200';
    case '3': return 'bg-red-50 text-red-600 border border-red-200';
    default: return 'bg-slate-100 text-slate-600 border border-slate-200';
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

function getEnigmaStatusConfig(status) {
  switch(status) {
    case 'validee':
      return {
        label: 'Validée',
        icon: '✅',
        class: 'bg-emerald-50 text-emerald-600 border border-emerald-200',
        buttonText: 'Déjà résolue',
        buttonDisabled: true
      };
    case 'abandonnée':
      return {
        label: 'Abandonnée',
        icon: '❌',
        class: 'bg-red-50 text-red-600 border border-red-200',
        buttonText: 'Énigme abandonnée',
        buttonDisabled: true
      };
    case 'sautée':
      return {
        label: 'Sautée',
        icon: '⏭️',
        class: 'bg-amber-50 text-amber-600 border border-amber-200',
        buttonText: 'Rejouer',
        buttonDisabled: false
      };
    case 'en_cours':
      return {
        label: 'En cours',
        icon: '⏳',
        class: 'bg-cyan-50 text-cyan-600 border border-cyan-200',
        buttonText: 'Continuer',
        buttonDisabled: false
      };
    default:
      return {
        label: null,
        icon: null,
        class: null,
        buttonText: 'Jouer',
        buttonDisabled: false
      };
  }
}

function getDistanceInMeters(lat1, lon1, lat2, lon2) {
  const R = 6371000;
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLon / 2) * Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
}

function handlePlayEnigma(env, enigma, bypassProximity = false) {
  pendingStartData.value = { env, enigma };

  if (!env.center_coords || bypassProximity) {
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
      const distance = getDistanceInMeters(lat, lon, env.center_coords.latitude, env.center_coords.longitude);

      if (distance > 15000) {
        showProximityConfirmModal.value = true;
      } else {
        proceedToStartGame();
      }
    },
    (error) => {
      console.error('Erreur GPS :', error);
      isCheckingLocation.value = false;
      showProximityConfirmModal.value = true;
    },
    { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
  );
}

async function proceedToStartGame() {
  if (!pendingStartData.value) return;
  const { env, enigma } = pendingStartData.value;

  try {
    const response = await axios.post('/api/game/start', {
      mode: 'solo',
      locomotion: 'pieds',
      time_in_minutes: 60,
      city_id: env.id,
      difficulty: enigma.difficulty,
      start_enigma_id: enigma.id
    });

    if (response.data.success) {
      showProximityConfirmModal.value = false;
      router.visit('/game');
    } else {
      showNotification(response.data.message || 'Erreur lors du démarrage de l\'énigme', 'error');
    }
  } catch (error) {
    console.error('Erreur de démarrage :', error);
    showNotification(error.response?.data?.message || 'Erreur réseau lors du démarrage de l\'énigme.', 'error');
  }
}
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6">
      <header class="flex items-center justify-between gap-4 flex-wrap">
        <div>
          <h1 class="text-3xl font-black tracking-tight text-slate-800">🧩 Énigmes</h1>
          <p class="text-sm text-slate-400 mt-1 font-bold">Découvrez et lancez les énigmes disponibles par ville</p>
        </div>
        <Link
          href="/historique"
          class="rounded-xl bg-white/40 border border-white/50 px-5 py-2.5 text-xs font-black uppercase tracking-wider text-slate-500 hover:bg-white/60 shadow-sm transition-all"
        >
          📜 Voir mon historique
        </Link>
      </header>

      <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] text-slate-700">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Sélectionner une ville</h2>
        <div class="flex flex-wrap gap-2.5 mb-6">
          <button
            v-for="env in environments"
            :key="env.id"
            @click="selectedEnv = selectedEnv === env.id ? null : env.id"
            :class="[
              'rounded-xl px-5 py-2.5 text-xs font-black uppercase tracking-wider transition-all duration-200 active:scale-95 border',
              selectedEnv === env.id
                ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white border-white/50 shadow-md'
                : 'bg-white/40 border-white/50 text-slate-500 hover:bg-white/60 shadow-sm'
            ]"
          >
            📍 {{ env.name }}
          </button>
        </div>

        <div v-if="selectedEnv && environments" class="space-y-4">
          <div v-for="env in environments" :key="env.id">
            <template v-if="env.id === selectedEnv">
              <div v-if="env.locations && env.locations.length > 0" class="space-y-6">
                <div v-for="loc in env.locations" :key="loc.id" class="border-b border-slate-200 pb-6 last:border-0 last:pb-0">
                  <div class="flex items-center gap-3 mb-4">
                    <span class="text-xl bg-white/50 p-2 rounded-xl border border-white/40 shadow-sm">🏢</span>
                    <h3 class="text-lg font-black text-slate-850">{{ loc.name }}</h3>
                  </div>
                  
                  <div v-if="loc.enigmas && loc.enigmas.length > 0" class="grid gap-4 sm:grid-cols-2">
                    <div v-for="enigma in loc.enigmas" :key="enigma.id" class="rounded-3xl border border-white/50 bg-white/20 p-5 flex flex-col justify-between hover:bg-white/30 transition duration-200 shadow-sm">
                      <div>
                        <div class="flex items-center justify-between gap-3 mb-3 flex-wrap">
                          <span :class="['inline-flex items-center rounded-xl px-3 py-1 text-xs font-bold uppercase tracking-wider', getDifficultyColor(enigma.difficulty)]">
                            {{ getDifficultyLabel(enigma.difficulty) }}
                          </span>
                          <span v-if="getEnigmaStatusConfig(enigma.status).label" :class="['inline-flex items-center gap-1 rounded-xl px-3 py-1 text-xs font-bold uppercase tracking-wider', getEnigmaStatusConfig(enigma.status).class]">
                            {{ getEnigmaStatusConfig(enigma.status).icon }} {{ getEnigmaStatusConfig(enigma.status).label }}
                          </span>
                        </div>
                        <h4 class="text-base font-black text-slate-800 leading-snug mb-2">{{ enigma.question_text }}</h4>
                        <p v-if="enigma.description" class="text-slate-500 text-xs mb-4 leading-relaxed font-medium">
                          {{ enigma.description }}
                        </p>
                      </div>

                      <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between gap-2.5">
                        <details class="text-xs">
                          <summary class="cursor-pointer text-cyan-600 hover:text-cyan-500 font-black outline-none">
                            Indices 💡
                          </summary>
                          <div class="mt-2 pl-3 border-l border-slate-200 text-slate-400 space-y-1 font-bold">
                            <p v-if="enigma.hint_text">• {{ enigma.hint_text }}</p>
                            <p v-for="(hint, index) in enigma.hints" :key="index" v-if="hint">
                              • {{ hint }}
                            </p>
                          </div>
                        </details>

                        <button
                          @click="handlePlayEnigma(env, enigma)"
                          :disabled="isCheckingLocation || getEnigmaStatusConfig(enigma.status).buttonDisabled"
                          :class="[
                            'rounded-xl px-4 py-2.5 text-xs font-black uppercase tracking-wider transition-all duration-200 flex items-center gap-1.5 shadow-sm',
                            getEnigmaStatusConfig(enigma.status).buttonDisabled
                              ? 'bg-slate-200 text-slate-400 cursor-not-allowed'
                              : 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white hover:from-cyan-300 hover:to-blue-400 active:scale-95'
                          ]"
                        >
                          <span v-if="isCheckingLocation && pendingStartData?.enigma?.id === enigma.id">⏳</span>
                          <span>{{ getEnigmaStatusConfig(enigma.status).buttonText }}</span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <p v-else class="text-slate-400 text-sm italic font-bold pl-7">
                    Aucune énigme répertoriée pour ce lieu.
                  </p>
                </div>
              </div>
              <p v-else class="text-slate-400 text-sm italic font-bold pl-4">
                Aucun lieu répertorié pour cette ville.
              </p>
            </template>
          </div>
        </div>
        <p v-else class="text-slate-400 text-sm text-center py-10 bg-white/10 rounded-2xl border border-white/40 border-dashed font-bold">
          Sélectionnez une ville ci-dessus pour afficher et explorer ses énigmes.
        </p>
      </section>
    </div>

    <!-- MODAL DE CONFIRMATION DE PROXIMITÉ (PREMIUM GLASSMORPHISM) -->
    <div v-if="showProximityConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
      <div class="w-full max-w-md rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 text-slate-700">
        
        <div class="text-center space-y-2">
          <span class="rounded-xl bg-cyan-500/10 border border-cyan-200/20 px-4 py-1 text-xs font-black tracking-wider text-cyan-600 uppercase">
            📍 Sélectionner votre ville
          </span>
          <h3 class="text-xl font-black tracking-tight text-slate-800 mt-2">Ville non détectée</h3>
          <p class="text-xs text-slate-400 font-bold">
            Vous ne semblez pas vous trouver dans la ville sélectionnée (<span class="text-cyan-600 font-extrabold">{{ pendingStartData?.env?.name }}</span>).
          </p>
        </div>

        <div class="rounded-2xl border border-white/50 bg-white/20 p-4 text-center shadow-sm">
          <p class="text-sm text-slate-600 leading-relaxed font-medium">
            Veuillez sélectionner la ville dans laquelle vous vous trouvez pour jouer aux énigmes correspondantes.<br/>
            Souhaitez-vous quand même lancer le jeu pour la ville de <span class="text-slate-800 font-extrabold">{{ pendingStartData?.env?.name }}</span> ?
          </p>
        </div>

        <div class="grid gap-3">
          <button
            @click="handlePlayEnigma(pendingStartData.env, pendingStartData.enigma, true)"
            class="w-full py-4 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-xs font-extrabold uppercase tracking-wider text-white shadow-md active:scale-95"
          >
            Confirmer et démarrer quand même 🚀
          </button>
          <button
            @click="showProximityConfirmModal = false"
            class="w-full py-4 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-650 transition active:scale-95 shadow-sm"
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
