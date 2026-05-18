<script setup>
import { computed, ref, onMounted } from 'vue';
import axios from 'axios';

// 1. Récupération du token transmis par Inertia depuis le lien de la mairie
const props = defineProps({
  token: {
    type: String,
    default: null
  }
});

// États globaux de la partie (Dynamiques)
const sessionId = ref(null);
const currentCity = ref('Chargement...');
const gameMode = ref('challenge'); // Mode par défaut (solo, equipe, challenge)
const timer = ref(3600); // Remplacé dynamiquement par la BDD (ex: 3600s = 1h)

// États de l'énigme active
const currentEnigmaId = ref(1); // À lier plus tard à ton système de progression d'énigmes
const enigmaTitle = ref('Chargement de l\'objectif...');
const enigmaDescription = ref('Veuillez patienter pendant le chargement de votre étape.');

// États du composant (Chargement & Erreurs)
const isLoading = ref(true);
const errorMessage = ref('');
const actionHint = ref('Appuie pour valider ta position et recevoir le prochain objectif.');

// Liste des indices
const unlockedHints = ref([
  { id: 1, number: 1, locked: false, text: 'Cherche le monument près de la rivière.' },
  { id: 2, number: 2, locked: false, text: 'Le lieu est proche d’un grand escalier en pierre.' },
  { id: 3, number: 3, locked: true, text: 'Cette zone cache une inscription ancienne.' },
  { id: 4, number: 4, locked: true, text: 'Regarde sous le porche principal pour plus de détails.' },
]);

const unlockedCount = computed(() => unlockedHints.value.filter(hint => !hint.locked).length);

const formattedTimer = computed(() => {
  const minutes = Math.floor(timer.value / 60).toString().padStart(2, '0');
  const seconds = (timer.value % 60).toString().padStart(2, '0');
  return `${minutes}:${seconds}`;
});

// Chronomètre actif en arrière-plan
let timerInterval = null;
const startCountdown = () => {
  if (timerInterval) clearInterval(timerInterval);
  timerInterval = setInterval(() => {
    if (timer.value > 0) {
      timer.value--;
    } else {
      clearInterval(timerInterval);
      actionHint.value = "Temps écoulé !";
    }
  }, 1000);
};

// 🚀 Initialisation de la partie au chargement de l'écran
onMounted(async () => {
  if (!props.token) {
    errorMessage.value = "Aucun jeton de jeu détecté. Veuillez utiliser le lien fourni par la mairie.";
    isLoading.value = false;
    return;
  }

  try {
    // Appel à ta nouvelle méthode startGame du contrôleur API
    const response = await axios.post('/api/game/start', {
      token: props.token,
      mode: gameMode.value
    });

    if (response.data.success) {
      sessionId.value = response.data.session_id;
      gameMode.value = response.data.mode;
      
      // Simulation d'hydratation (À remplacer par tes données réelles d'environnement/énigmes si nécessaire)
      currentCity.value = "Zone Active"; 
      enigmaTitle.value = "Trouve le monument historique aux trois arches édifié en 1848...";
      enigmaDescription.value = "Repère un lieu dans le quartier historique, observe les trois arches et vérifie les inscriptions gravées sur la pierre.";
      
      // Lancement du compte à rebours
      startCountdown();
    }
  } catch (error) {
    console.error("Erreur lors de l'initialisation :", error);
    errorMessage.value = error.response?.data?.message || "Impossible de démarrer ou rejoindre la partie.";
  } finally {
    isLoading.value = false;
  }
});

async function handleAbandonGame() {
  if (!confirm("Es-tu sûr de vouloir abandonner la partie ?")) return;

  try {
    actionHint.value = 'Arrêt de la partie...';
    await axios.post('/api/game/pause-terminate', {
      session_id: sessionId.value,
      action: 'terminate'
    });
    
    window.location.href = '/home'; // Redirection vers l'accueil joueur
  } catch (error) {
    console.error("Erreur lors de l'abandon :", error);
    actionHint.value = 'Erreur lors de la fermeture de la session.';
  }
}

function verifyLocation() {
  actionHint.value = 'Activation du GPS...';

  if (!navigator.geolocation) {
    actionHint.value = 'Géolocalisation non supportée par ton navigateur.';
    return;
  }

  navigator.geolocation.getCurrentPosition(
    async position => {
      // Configuration du payload dynamique avec ton sessionId réel
      const payload = {
        session_id: sessionId.value,
        enigma_id: currentEnigmaId.value,
        latitude: position.coords.latitude,
        longitude: position.coords.longitude,
      };

      try {
        // Redirection vers ta route nettoyée /api/game/verify
        const response = await axios.post('/api/game/verify', payload);

        if (response.data.success) {
          actionHint.value = 'Position validée ! Étape réussie.';
          console.log('GPS validé avec succès :', response.data);
          
          // Exemple de redirection ou chargement de la suite :
          // window.location.href = '/game/success';
        }
      } catch (error) {
        // Récupère le message d'erreur de ton anti-cheat (ex: "Vous êtes trop loin du lieu attendu.")
        actionHint.value = error.response?.data?.message || 'Impossible de valider la position. Réessaie.';
        console.warn('Échec de validation GPS :', error.response?.data);
      }
    },
    error => {
      actionHint.value = 'La géolocalisation a été bloquée ou est indisponible.';
      console.error('Erreur matérielle GPS :', error);
    },
    {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 0,
    }
  );
}
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-white px-4 py-5">
    <div class="mx-auto max-w-3xl space-y-6 pb-10">
      
      <div v-if="isLoading" class="flex flex-col items-center justify-center min-h-[60vh] space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-cyan-500"></div>
        <p class="text-sm text-neutral-400">Initialisation et synchronisation de votre partie...</p>
      </div>

      <div v-else-if="errorMessage" class="bg-red-500/10 border border-red-500/30 text-red-200 p-6 rounded-[2rem] text-center space-y-4">
        <p class="text-lg font-semibold">Oups ! Une erreur est survenue</p>
        <p class="text-sm text-neutral-400">{{ errorMessage }}</p>
        <a href="/home" class="inline-block rounded-3xl bg-neutral-800 px-5 py-2 text-sm text-white hover:bg-neutral-700 transition">
          Retour à l'accueil
        </a>
      </div>

      <template v-else>
        <section class="rounded-[2rem] border border-neutral-800 bg-slate-900/90 p-5 shadow-[0_18px_60px_rgba(0,0,0,0.35)] backdrop-blur-md">
          <div class="flex items-center justify-between gap-4">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-neutral-500">Ville actuelle</p>
              <h1 class="mt-3 text-2xl font-semibold tracking-tight text-white">{{ currentCity }}</h1>
            </div>
            <button @click="handleAbandonGame" class="rounded-3xl border border-neutral-700 bg-slate-950/80 px-4 py-2 text-sm text-neutral-300 transition hover:bg-slate-900">
              Abandonner
            </button>
          </div>

          <div class="mt-5 rounded-3xl bg-slate-950/80 p-4 border border-neutral-800">
            <p class="text-xs uppercase tracking-[0.3em] text-neutral-500">Temps restant</p>
            <p class="mt-2 text-3xl font-semibold text-cyan-300">{{ formattedTimer }}</p>
          </div>
        </section>

        <section class="rounded-[2.5rem] border border-neutral-800 bg-slate-900/90 p-6 shadow-[0_18px_60px_rgba(0,0,0,0.35)]">
          <div class="space-y-4">
            <div class="flex items-center justify-between gap-4">
              <div>
                <p class="text-xs uppercase tracking-[0.25em] text-neutral-500">Énigme active</p>
                <h2 class="mt-3 text-xl font-semibold leading-tight text-white">{{ enigmaTitle }}</h2>
              </div>
              <span class="rounded-3xl bg-slate-950/70 px-3 py-2 text-xs uppercase tracking-[0.2em] text-cyan-300 capitalize">{{ gameMode }}</span>
            </div>

            <p class="rounded-3xl border border-neutral-800 bg-slate-950/80 p-5 text-sm leading-7 text-neutral-300">
              {{ enigmaDescription }}
            </p>
          </div>
        </section>

        <section>
          <div class="flex items-center justify-between gap-4">
            <div>
              <p class="text-xs uppercase tracking-[0.3em] text-neutral-500">Indices</p>
              <p class="mt-2 text-sm text-neutral-400">Faites glisser pour explorer</p>
            </div>
            <span class="text-xs uppercase tracking-[0.28em] text-neutral-500">{{ unlockedCount }}/{{ unlockedHints.length }}</span>
          </div>

          <div class="mt-4 flex space-x-3 overflow-x-auto pb-2">
            <div
              v-for="hint in unlockedHints"
              :key="hint.id"
              class="min-w-[160px] rounded-[2rem] border border-neutral-800 bg-slate-900/90 p-4 text-sm shadow-[0_10px_40px_rgba(0,0,0,0.2)]"
            >
              <div class="flex items-center justify-between gap-2">
                <span class="font-semibold text-white">Indice {{ hint.number }}</span>
                <template v-if="hint.locked">
                  <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-neutral-800 text-xs text-neutral-400">🔒</span>
                </template>
              </div>

              <div class="mt-4 min-h-[72px] rounded-3xl bg-slate-950/80 p-3 text-sm leading-6 text-neutral-300">
                <template v-if="hint.locked">
                  Indice verrouillé
                </template>
                <template v-else>
                  {{ hint.text }}
                </template>
              </div>
            </div>
          </div>
        </section>

        <section class="rounded-[2.5rem] border border-cyan-500/20 bg-gradient-to-b from-slate-900 to-slate-950/95 p-6 shadow-[0_22px_80px_rgba(14,165,233,0.18)]">
          <div class="space-y-4">
            <div class="rounded-3xl border border-neutral-800 bg-slate-950/70 p-5 text-sm text-neutral-300">
              <p class="font-semibold text-white">Action GPS</p>
              <p class="mt-2 text-sm text-neutral-400">Vérifie ta position actuelle et confirme que tu es arrivé sur le bon lieu.</p>
            </div>

            <button
              @click="verifyLocation"
              class="w-full rounded-[2.25rem] bg-cyan-500 px-6 py-5 text-lg font-bold text-slate-950 shadow-[0_0_0_8px_rgba(14,165,233,0.08)] transition duration-300 ease-out hover:scale-[1.01] active:scale-[0.99]"
            >
              Je suis sur place
              <span class="block text-sm font-medium text-slate-950/80">(Vérification GPS)</span>
            </button>

            <p class="text-xs text-neutral-500 text-center">{{ actionHint }}</p>
          </div>
        </section>
      </template>

    </div>
  </div>
</template>