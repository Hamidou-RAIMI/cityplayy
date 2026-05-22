<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PlayerLayout from '@/Layouts/PlayerLayout.vue'
import axios from 'axios';

// 1. Récupération des données transmises par Inertia depuis GameController@joinGame
const props = defineProps({
  token: {
    type: String,
    default: null
  },
  environment: {
    type: Object,
    default: null
  },
  centerCoords: {
    type: Object,
    default: null
  }
});

// États globaux de la partie (Dynamiques)
const sessionId = ref(null);
const currentCity = ref('Chargement...');
const currentCityId = ref(null);
const gameMode = ref('challenge'); // Mode par défaut
const timer = ref(3600); // Temps restant en secondes

// États de l'énigme active
const currentEnigmaId = ref(null);
const enigmaTitle = ref('Chargement de l\'objectif...');
const enigmaDescription = ref('Veuillez patienter pendant le chargement de votre étape.');

// Liste des étapes (parcours généré)
const steps = ref([]);
const currentStepIndex = ref(0);
const solvedSteps = ref([]);
const inviteToken = ref('');

// États du composant (Chargement & Erreurs)
const isLoading = ref(true);
const errorMessage = ref('');
const actionHint = ref('Appuie pour valider ta position et recevoir le prochain objectif.');

// État du jeu démarré
const isGameStarted = ref(false);

// Proximité et popup de configuration
const isCheckingGPS = ref(false);
const showProximityError = ref(false);
const computedDistance = ref(null);
const simulateGPS = ref(false);
const isConfigModalOpen = ref(false);
const isAbandonModalOpen = ref(false);
const showAbandonConfirmModal = ref(false);
const abandonEnigmaData = ref(null);
const isSuccessModalOpen = ref(false);
const successEnigmaData = ref(null);
const challengeWinData = ref(false);
const isFinalSummaryModalOpen = ref(false);
const finalSummaryData = ref(null);
const isFailureOptionConfirmModalOpen = ref(false);
const pendingFailureOption = ref(null);
const pendingFailureOptionPoints = ref(0);
const isPointsBreakdownModalOpen = ref(false);
const pointsHistory = ref([]);

const localSessionScore = ref(0);
const sessionScore = computed(() => {
  if (gameMode.value === 'challenge') {
    const me = challengePlayers.value.find(p => p.id === currentUserId.value);
    return me ? me.total_points : 0;
  }
  return localSessionScore.value;
});

// Liste des villes disponibles pour le jeu sans invitation
const cities = ref([]);
const selectedCityId = ref(null);

async function fetchCities() {
  try {
    const res = await axios.get('/api/villes');
    if (res.data.success) {
      cities.value = res.data.environments || [];
      if (cities.value.length > 0) {
        selectedCityId.value = cities.value[0].id;
      }
    }
  } catch (err) {
    console.error("Erreur de récupération des villes:", err);
  }
}

function getSelectedCityName() {
  if (props.environment) return props.environment.name;
  const selectedCity = cities.value.find(c => c.id === selectedCityId.value);
  return selectedCity ? selectedCity.name : 'votre ville';
}

// Formulaire de configuration
const configForm = ref({
  mode: 'solo',
  difficulty: '1',
  locomotion: 'pieds',
  time_in_minutes: 60
});

// États pour le mode équipe
const activeTeam = ref(null);
const newTeamName = ref('');
const isCopied = ref(false);

// États pour le mode Défi (Challenge)
const challengePlayers = ref([]);
const isRefreshingChallenge = ref(false);
const solvedRecords = ref([]);

let challengeInterval = null;
let teamInterval = null;

const startChallengePolling = () => {
  if (challengeInterval) clearInterval(challengeInterval);
  challengeInterval = setInterval(() => {
    if (gameMode.value === 'challenge' && sessionId.value) {
      fetchChallengeStatus(true);
    }
  }, 10000);
};

const stopChallengePolling = () => {
  if (challengeInterval) {
    clearInterval(challengeInterval);
    challengeInterval = null;
  }
};

const startTeamPolling = () => {
  if (teamInterval) clearInterval(teamInterval);
  teamInterval = setInterval(() => {
    if (gameMode.value === 'equipe') {
      fetchActiveTeam();
    }
  }, 10000);
};

const stopTeamPolling = () => {
  if (teamInterval) {
    clearInterval(teamInterval);
    teamInterval = null;
  }
};

async function fetchChallengeStatus(silent = false) {
  if (!sessionId.value || gameMode.value !== 'challenge') return;
  if (!silent) isRefreshingChallenge.value = true;
  try {
    const res = await axios.get(`/api/game/session/${sessionId.value}/status`);
    if (res.data.success) {
      challengePlayers.value = res.data.players || [];
      solvedRecords.value = res.data.solved_records || [];
      if (res.data.session && res.data.session.time_remaining !== undefined) {
        timer.value = res.data.session.time_remaining;
      }
      
      // Fin de la partie détectée
      if (res.data.session && res.data.session.status === 'termine' && isGameStarted.value) {
        stopChallengePolling();
        stopTeamPolling();
        if (timerInterval) clearInterval(timerInterval);

        if (res.data.session.winner_id === currentUserId.value && res.data.session.abandoned_by) {
          showNotification("🏆 Victoire ! L'adversaire a abandonné le défi.", "success");
          challengeWinData.value = true;
        } else {
          showNotification("La session de défi est terminée.", "error");
        }

        const step = steps.value[currentStepIndex.value];
        if (step) {
          abandonEnigmaData.value = {
            title: step.location_name || step.enigma?.question_text || 'Énigme active',
            description: step.description || step.enigma?.description || 'Pas de description supplémentaire.',
            history: step.history || 'Aucun historique renseigné pour ce lieu.',
            image: step.image_path || step.enigma?.question_image || '/images/enigmas/default.jpg',
            latitude: step.coordinates?.latitude,
            longitude: step.coordinates?.longitude,
            distanceTraveled: getPathDistanceInMeters(0, currentStepIndex.value),
            distanceRemaining: getPathDistanceInMeters(currentStepIndex.value, steps.value.length - 1),
          };
        }
        isAbandonModalOpen.value = true;
      }
    }
  } catch (err) {
    console.error("Erreur de synchronisation du défi:", err);
  } finally {
    if (!silent) isRefreshingChallenge.value = false;
  }
}

const page = usePage();
const currentUserId = computed(() => page.props.auth?.user?.id);

async function fetchActiveTeam() {
  try {
    const res = await axios.get('/api/team/active');
    if (res.data.success) {
      activeTeam.value = res.data.team;
    } else {
      activeTeam.value = null;
    }
  } catch (err) {
    console.error("Erreur de récupération d'équipe:", err);
  }
}

const getEnigmaChallengeStatus = (enigmaId) => {
  if (gameMode.value !== 'challenge' || !enigmaId) return null;
  
  const myRecord = solvedRecords.value.find(r => r.enigma_id === enigmaId && r.user_id === currentUserId.value);
  const oppRecord = solvedRecords.value.find(r => r.enigma_id === enigmaId && r.user_id !== currentUserId.value);
  
  if (myRecord && oppRecord) {
    if (new Date(myRecord.solved_at) < new Date(oppRecord.solved_at)) {
      return { status: 'solved_first', text: 'Résolue en premier par vous ! 🏆 (+100 pts)', color: 'text-emerald-600 bg-emerald-500/10 border-emerald-200/50' };
    } else {
      return { status: 'solved_second', text: 'Résolue en deuxième par vous ! (+50 pts)', color: 'text-cyan-600 bg-cyan-500/10 border-cyan-200/50' };
    }
  } else if (myRecord) {
    return { status: 'solved_first', text: 'Résolue en premier par vous ! 🏆 (+100 pts)', color: 'text-emerald-600 bg-emerald-500/10 border-emerald-200/50' };
  } else if (oppRecord) {
    return { status: 'opp_solved_first', text: '⚠️ Résolue par votre adversaire en premier ! (Dépêchez-vous pour marquer 50 pts)', color: 'text-amber-700 bg-amber-500/10 border-amber-200/50' };
  } else {
    return { status: 'unsolved', text: '⚔️ Non résolue. Soyez le premier sur place pour marquer 100 points !', color: 'text-slate-500 bg-slate-500/5 border-slate-200/50' };
  }
};

async function handleCreateTeam() {
  if (!newTeamName.value.trim()) return;
  try {
    const res = await axios.post('/api/team/create', { name: newTeamName.value });
    if (res.data.success) {
      activeTeam.value = res.data.team;
      newTeamName.value = '';
      await fetchActiveTeam();
    }
  } catch (err) {
    console.error("Erreur de création d'équipe:", err);
  }
}

function copyInviteLink() {
  if (!activeTeam.value) return;
  const currentInviteUrl = window.location.origin + window.location.pathname + '?team_token=' + activeTeam.value.invite_token;
  navigator.clipboard.writeText(currentInviteUrl);
  isCopied.value = true;
  setTimeout(() => {
    isCopied.value = false;
  }, 2000);
}

const isChallengeCopied = ref(false);
function copyChallengeLink() {
  if (!inviteToken.value) return;
  const currentInviteUrl = window.location.origin + '/game?challenge_token=' + inviteToken.value;
  navigator.clipboard.writeText(currentInviteUrl);
  isChallengeCopied.value = true;
  showNotification('Lien de défi copié ! ⚔️ Envoyez-le à votre adversaire.', 'success');
  setTimeout(() => {
    isChallengeCopied.value = false;
  }, 2000);
}

// Difficulté de la partie
const gameDifficulty = ref('1');

// Système de notification Toast
const notifications = ref([]);
function showNotification(message, type = 'info') {
  const id = Date.now() + Math.random().toString(36).substring(2,11);
  notifications.value.push({ id, message, type });
  setTimeout(() => {
    notifications.value = notifications.value.filter(n => n.id !== id);
  }, 4500);
}

// Liste des indices
const unlockedHints = ref([]);
const unlockedCount = computed(() => unlockedHints.value.filter(hint => !hint.locked).length);

// États pour les options d'échec
const showSolution = ref(false);
const revealedSolution = ref('');

const maxAllowedHints = computed(() => {
  const diff = gameDifficulty.value;
  if (diff === 'enfant') return 5;
  if (diff === '1') return 3;
  if (diff === '2') return 2;
  if (diff === '3') return 1;
  return 3;
});

function getDifficultyLabel(diff) {
  switch(diff) {
    case 'enfant': return 'Enfant';
    case '1': return 'Facile';
    case '2': return 'Moyen';
    case '3': return 'Difficile';
    default: return diff;
  }
}

async function handleRequestHint() {
  const currentUnlocked = unlockedCount.value;

  if (currentUnlocked >= maxAllowedHints.value) {
    showNotification(
      `Vous avez déjà obtenu le maximum de ${maxAllowedHints.value} indices autorisés pour la difficulté ${getDifficultyLabel(gameDifficulty.value)}.`,
      'error'
    );
    return;
  }

  const nextLockedHint = unlockedHints.value.find(h => h.locked);

  if (!nextLockedHint) {
    showNotification(
      "Il n'y a plus d'indice disponible pour cette énigme.",
      "error"
    );
    return;
  }

  handleFailureOption('demander_indice');
}

function getPointsPenalty(option) {
  switch(option) {
    case 'demander_indice':
      return -10;
    case 'voir_solution':
      return -30;
    case 'sauter':
      return -20;
    default:
      return 0;
  }
}

function getOptionLabel(option) {
  switch(option) {
    case 'demander_indice':
      return 'Demander un indice';
    case 'voir_solution':
      return 'Révéler la solution';
    case 'sauter':
      return 'Sauter cette énigme';
    default:
      return option;
  }
}

function addPointsToHistory(action, enigmaTitle, points, description) {
  pointsHistory.value.push({
    id: Date.now(),
    timestamp: new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }),
    action,
    enigmaTitle,
    points,
    description
  });
}

function clearPointsHistory() {
  pointsHistory.value = [];
}

function handleFailureOption(option) {
  const points = getPointsPenalty(option);
  const requiredPoints = Math.abs(points);
  const currentScore = sessionScore.value || localSessionScore.value;

  if (currentScore < requiredPoints) {
    showNotification(
      `Vous n'avez pas suffisamment de points (${currentScore} pts) pour cette option ! Vous avez besoin d'au moins ${requiredPoints} pts.`,
      'error'
    );
    return;
  }

  pendingFailureOption.value = option;
  pendingFailureOptionPoints.value = points;
  isFailureOptionConfirmModalOpen.value = true;
}

async function confirmFailureOption() {
  const option = pendingFailureOption.value;
  isFailureOptionConfirmModalOpen.value = false;
  const currentEnigma = currentEnigma.value;
  const enigmaTitle = currentEnigma ? currentEnigma.title : 'Énigme inconnue';
  const points = getPointsPenalty(option);

  try {
    const response = await axios.post('/api/game/action', {
      session_id: sessionId.value,
      enigma_id: currentEnigmaId.value,
      option: option
    });

    if (response.data.success) {

      if (response.data.session_score !== undefined) {
        localSessionScore.value = response.data.session_score;
      }

      let description = '';
      if (option === 'voir_solution') {
        revealedSolution.value = response.data.solution;
        showSolution.value = true;
        description = 'Solution révélée';
        showNotification('Solution révélée ! Passons à la suivante.', 'success');
        closeSuccessModalAndContinue();
      } else if (option === 'sauter') {
        description = 'Énigme sautée';
        showNotification('Énigme sautée ! Passons à la suivante.', 'success');
        closeSuccessModalAndContinue();
      } else if (option === 'demander_indice') {
        description = 'Indice demandé';
        const nextLockedHint = unlockedHints.value.find(h => h.locked);
        if (nextLockedHint) {
          nextLockedHint.locked = false;
          showNotification(`Indice ${nextLockedHint.number} débloqué ! 💡 (-10 pts)`, 'success');
        } else {
          showNotification('Indice demandé !', 'success');
        }
        if (gameMode.value === 'challenge') {
          await fetchChallengeStatus();
        }
      }

      addPointsToHistory(getOptionLabel(option), enigmaTitle, points, description);
    }
  } catch (error) {
    showNotification(
      error.response?.data?.message || 'Impossible de traiter cette action.',
      'error'
    );
  }
}
const formattedTimer = computed(() => {
  const t = Math.max(0, Math.floor(timer.value));
  const minutes = Math.floor(t / 60).toString().padStart(2, '0');
  const seconds = (t % 60).toString().padStart(2, '0');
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

// Formule de Haversine pour calculer la distance entre deux points GPS en mètres
function getDistanceInMeters(lat1, lon1, lat2, lon2) {
  const R = 6371e3; // Rayon de la terre en mètres
  const phi1 = lat1 * Math.PI / 180;
  const phi2 = lat2 * Math.PI / 180;
  const deltaPhi = (lat2 - lat1) * Math.PI / 180;
  const deltaLambda = (lon2 - lon1) * Math.PI / 180;

  const a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2) +
            Math.cos(phi1) * Math.cos(phi2) *
            Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

  return R * c; // en mètres
}

// Résoudre l'URL de l'image (prise en compte du dossier storage/ public)
function getImageUrl(path) {
  if (!path) return '/images/enigmas/default.jpg';

  if (path.startsWith('http')) {
    return path;
  }

  if (path.startsWith('storage/')) {
    return '/' + path;
  }

  if (path.startsWith('/storage/')) {
    return path;
  }

  if (path.startsWith('/')) {
    return path;
  }

  return `/storage/${path}`;
}

// Charger l'énigme courante
const loadEnigmaData = () => {
  const step = steps.value[currentStepIndex.value];
  if (!step || !step.enigma) return;

  currentCity.value = getSelectedCityName();
  enigmaTitle.value = step.enigma.question_text || 'Énigme';
  enigmaDescription.value = step.description || step.enigma.description || 'Trouvez ce lieu pour résoudre l\'énigme !';
  currentEnigmaId.value = step.enigma.id;

  // Hydrater dynamiquement les indices
  const list = [];
  if (step.enigma.hint_text) {
    list.push({ id: 'base', number: 1, locked: true, text: step.enigma.hint_text });
  }

  let additionalHints = [];
  if (typeof step.enigma.hints === 'string') {
    try {
      additionalHints = JSON.parse(step.enigma.hints);
    } catch (e) {}
  } else if (Array.isArray(step.enigma.hints)) {
    additionalHints = step.enigma.hints;
  }

  if (additionalHints && additionalHints.length > 0) {
    additionalHints.forEach((h, idx) => {
      if (h) {
        list.push({
          id: `add-${idx}`,
          number: list.length + 1,
          locked: true,
          text: h
        });
      }
    });
  }

  if (list.length === 0) {
    list.push({ id: 'default', number: 1, locked: true, text: 'Pas d\'indice disponible pour cette énigme.' });
  }

  unlockedHints.value = list;
};

// 🚀 Initialisation de la partie au chargement de l'écran
onMounted(async () => {
  // Charger l'équipe active si elle existe
  await fetchActiveTeam();

  if (!props.token) {
    await fetchCities();
  }

  // Détecter la jointure d'équipe
  const urlParams = new URLSearchParams(window.location.search);
  const teamToken = urlParams.get('team_token');
  if (teamToken) {
    try {
      const res = await axios.post('/api/team/join', { invite_token: teamToken });
      if (res.data.success) {
        configForm.value.mode = 'equipe';
        await fetchActiveTeam();
        actionHint.value = `Équipe "${res.data.team_name}" rejointe !`;
      }
    } catch (err) {
      console.error("Erreur de jonction équipe:", err);
    }
  }

  if (!props.token) {
    try {
      const payload = {};
      const challengeToken = urlParams.get('challenge_token');
      if (challengeToken) {
        payload.challenge_token = challengeToken;
      }
      const response = await axios.post('/api/game/start', payload);
      if (response.data.success && response.data.has_active_session) {
        sessionId.value = response.data.session_id;
        currentCityId.value = response.data.environment_id;
        gameMode.value = response.data.mode;
        gameDifficulty.value = response.data.difficulty || '1';
        timer.value = response.data.time_remaining;
        steps.value = response.data.steps || [];
        currentStepIndex.value = response.data.current_step_index || 0;
        solvedSteps.value = response.data.solved_steps || [];
        inviteToken.value = response.data.invite_token || '';
        localSessionScore.value = response.data.session_score || 0;
        clearPointsHistory();
        isGameStarted.value = true;
        
        loadEnigmaData();
        startCountdown();
        if (gameMode.value === 'challenge') {
          startChallengePolling();
          fetchChallengeStatus();
        }
        if (gameMode.value === 'equipe') {
          startTeamPolling();
          fetchActiveTeam();
        } }else {
        // Pas de session active en cours : on reste sur la page de config
      }}
     catch (error) {
      console.error("Erreur lors de l'initialisation sans jeton :", error);
      errorMessage.value = "Erreur lors du chargement de la session active.";
    } finally {
      isLoading.value = false;
    }
    return;
  }

  try {
    // Vérifier si une session est déjà active pour ce token
    const response = await axios.post('/api/game/start', {
      token: props.token
    });

    if (response.data.success && response.data.has_active_session) {
      sessionId.value = response.data.session_id;
      currentCityId.value = response.data.environment_id;
      gameMode.value = response.data.mode;
      gameDifficulty.value = response.data.difficulty || '1';
      timer.value = response.data.time_remaining;
      steps.value = response.data.steps || [];
      currentStepIndex.value = response.data.current_step_index || 0;
      solvedSteps.value = response.data.solved_steps || [];
      inviteToken.value = response.data.invite_token || '';
      localSessionScore.value = response.data.session_score || 0;
      clearPointsHistory();
      isGameStarted.value = true;
      
      loadEnigmaData();
      startCountdown();
      if (gameMode.value === 'challenge') {
  startChallengePolling();
  fetchChallengeStatus();
}
    } else {
      // Pas de session active en cours : on reste sur la page d'accueil de l'aventure
      currentCity.value = props.environment ? props.environment.name : 'Aventure';
    }
  } catch (error) {
    console.error("Erreur lors de l'initialisation :", error);
    isGameStarted.value = false;
  } finally {
    isLoading.value = false;
  }
});

// Étape de démarrage : Clic sur "Commencer l'aventure"
function checkProximityAndStart() {
  actionHint.value = 'Activation du GPS...';
  isCheckingGPS.value = true;
  showProximityError.value = false;

  let targetCoords = null;

  if (props.token && props.centerCoords && props.centerCoords.latitude && props.centerCoords.longitude) {
    targetCoords = props.centerCoords;
  } else if (!props.token && selectedCityId.value) {
    const selectedCity = cities.value.find(c => c.id === selectedCityId.value);
    if (selectedCity && selectedCity.center_coords) {
      targetCoords = selectedCity.center_coords;
    }
  }

  // Si l'environnement ou les coordonnées ne sont pas fournis, ou bypass actif
  if (!targetCoords || !targetCoords.latitude || !targetCoords.longitude || simulateGPS.value) {
    isCheckingGPS.value = false;
    isConfigModalOpen.value = true;
    return;
  }

  if (!navigator.geolocation) {
    isCheckingGPS.value = false;
    isConfigModalOpen.value = true; // Bypass si pas de GPS disponible
    return;
  }

  navigator.geolocation.getCurrentPosition(
    async position => {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      const dist = getDistanceInMeters(lat, lon, targetCoords.latitude, targetCoords.longitude);
      computedDistance.value = dist;

      // 15 km max = 15000 mètres
      if (dist <= 15000) {
        isCheckingGPS.value = false;
        isConfigModalOpen.value = true;
      } else {
        isCheckingGPS.value = false;
        showProximityError.value = true;
      }
    },
    error => {
      console.error('Erreur GPS :', error);
      isCheckingGPS.value = false;
      showProximityError.value = true;
      computedDistance.value = null;
    },
    {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 0,
    }
  );
}

// Lancer la partie après configuration du popup
async function handleLaunchGame() {
  isLoading.value = true;
  errorMessage.value = '';
  isConfigModalOpen.value = false;
  
  try {
    const payload = {
      mode: configForm.value.mode,
      difficulty: configForm.value.difficulty,
      locomotion: configForm.value.locomotion,
      time_in_minutes: configForm.value.time_in_minutes
    };

    if (props.token) {
      payload.token = props.token;
    } else {
      payload.city_id = selectedCityId.value;
    }

    const response = await axios.post('/api/game/start', payload);

    if (response.data.success) {
      sessionId.value = response.data.session_id;
      currentCityId.value = response.data.environment_id;
      gameMode.value = response.data.mode;
      gameDifficulty.value = response.data.difficulty || '1';
      timer.value = response.data.time_remaining;
      steps.value = response.data.steps || [];
      currentStepIndex.value = 0;
      solvedSteps.value = [];
      inviteToken.value = response.data.invite_token || '';
      localSessionScore.value = response.data.session_score || 0;
      clearPointsHistory();
      isGameStarted.value = true;

      loadEnigmaData();
      startCountdown();
      if (gameMode.value === 'challenge') {
  startChallengePolling();
  fetchChallengeStatus();
}
    }
  } catch (error) {
    errorMessage.value = error.response?.data?.message || "Impossible de démarrer la partie avec cette configuration.";
  } finally {
    isLoading.value = false;
  }
}

function getPathDistanceInMeters(startIndex, endIndex) {
  if (steps.value.length < 2 || startIndex >= endIndex) return 0;
  
  let totalDist = 0;
  for (let i = startIndex; i < endIndex; i++) {
    const stepA = steps.value[i];
    const stepB = steps.value[i + 1];
    if (stepA && stepB && stepA.coordinates && stepB.coordinates) {
      totalDist += getDistanceInMeters(
        stepA.coordinates.latitude,
        stepA.coordinates.longitude,
        stepB.coordinates.latitude,
        stepB.coordinates.longitude
      );
    }
  }
  return totalDist;
}

function formatDistance(meters) {
  if (meters === 0) return '0 m';
  if (meters < 1000) {
    return `${Math.round(meters)} m`;
  }
  return `${(meters / 1000).toFixed(2)} km`;
}

function handleAbandonGame() {
  showAbandonConfirmModal.value = true;
}

async function confirmAbandonGame() {
  showAbandonConfirmModal.value = false;
  
  // Si l'utilisateur a résolu au moins une énigme, afficher le résumé final
  if (solvedSteps.value.length > 0) {
    await showFinalSummary('abandon');
  } else {
    // Sinon, afficher juste le modal d'abandon classique
    stopChallengePolling();
    stopTeamPolling();
    try {
      actionHint.value = 'Arrêt de la partie...';
      await axios.post('/api/game/end', {
        session_id: sessionId.value,
        action: 'terminate'
      });
      
      const step = steps.value[currentStepIndex.value];
      if (step) {
        abandonEnigmaData.value = {
          title: step.location_name || step.enigma?.question_text || 'Énigme active',
          description: step.description || step.enigma?.description || 'Pas de description supplémentaire.',
          history: step.history || 'Aucun historique renseigné pour ce lieu.',
          image: step.image_path || step.enigma?.question_image || '/images/enigmas/default.jpg',
          latitude: step.coordinates?.latitude,
          longitude: step.coordinates?.longitude,
          distanceTraveled: getPathDistanceInMeters(0, currentStepIndex.value),
          distanceRemaining: getPathDistanceInMeters(currentStepIndex.value, steps.value.length - 1),
        };
      }
      
      isAbandonModalOpen.value = true;
      
    } catch (error) {
      console.error("Erreur lors de l'abandon :", error);
      actionHint.value = 'Erreur lors de la fermeture de la session.';
      
      const step = steps.value[currentStepIndex.value];
      if (step) {
        abandonEnigmaData.value = {
          title: step.location_name || step.enigma?.question_text || 'Énigme active',
          description: step.description || step.enigma?.description || 'Pas de description supplémentaire.',
          history: step.history || 'Aucun historique renseigné pour ce lieu.',
          image: step.image_path || step.enigma?.question_image || '/images/enigmas/default.jpg',
          latitude: step.coordinates?.latitude,
          longitude: step.coordinates?.longitude,
          distanceTraveled: getPathDistanceInMeters(0, currentStepIndex.value),
          distanceRemaining: getPathDistanceInMeters(currentStepIndex.value, steps.value.length - 1),
        };
        isAbandonModalOpen.value = true;
      }
    }
  }
}

function redirectTo(url) {
  try {
    window.location.href = url;
  } catch (e) {
    console.error('Erreur de redirection:', e);
  }
}

function handleGoToAllEnigmas() {
  const cityId = currentCityId.value || (props.environment ? props.environment.id : null);
  if (cityId) {
    redirectTo('/enigmes?city_id=' + cityId);
  } else {
    redirectTo('/enigmes');
  }
}

async function showFinalSummary(reason) {
  stopChallengePolling();
  stopTeamPolling();
  if (timerInterval) clearInterval(timerInterval);
  
  try {
    actionHint.value = 'Préparation du résumé final...';
    const response = await axios.post('/api/game/end', {
      session_id: sessionId.value,
      action: 'terminate'
    });

    if (response.data.success) {
      finalSummaryData.value = response.data;
      isFinalSummaryModalOpen.value = true;
    }
  } catch (error) {
    console.error("Erreur lors de la récupération du résumé :", error);
    showNotification('Impossible de charger le résumé final.', 'error');
  }
}

async function closeSuccessModalAndContinue() {
  isSuccessModalOpen.value = false;
  successEnigmaData.value = null;

  if (currentStepIndex.value < steps.value.length - 1) {
    currentStepIndex.value++;
    solvedSteps.value.push(currentEnigmaId.value);
    loadEnigmaData();
    actionHint.value = 'En route pour l\'étape suivante.';
    if (gameMode.value === 'challenge') {
      fetchChallengeStatus();
    }
  } else {
    await showFinalSummary('complete');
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
      const payload = {
        session_id: sessionId.value,
        enigma_id: currentEnigmaId.value,
        latitude: position.coords.latitude,
        longitude: position.coords.longitude,
      };

      try {
        const response = await axios.post('/api/game/verify', payload);

        if (response.data.success) {
          actionHint.value = 'Position validée ! Étape réussie.';
          
          const previousScore = localSessionScore.value;
          if (response.data.session_score !== undefined) {
            localSessionScore.value = response.data.session_score;
          }
          const pointsEarned = localSessionScore.value - previousScore;

          if (gameMode.value === 'challenge') {
            await fetchChallengeStatus();
          }

          const step = steps.value[currentStepIndex.value];
          const enigmaTitle = step ? (step.location_name || step.enigma?.question_text || 'Étape Réussie !') : 'Énigme inconnue';
          
          if (pointsEarned > 0) {
            addPointsToHistory('Énigme résolue', enigmaTitle, pointsEarned, 'Validation GPS réussie');
          }

          if (step) {
            successEnigmaData.value = {
              title: step.location_name || step.enigma?.question_text || 'Étape Réussie !',
              description: step.description || step.enigma?.description || 'Félicitations ! Vous êtes bien arrivé à destination.',
              history: step.history || 'Aucun historique renseigné pour ce lieu.',
              image: step.image_path || step.enigma?.question_image || '/images/enigmas/default.jpg',
              latitude: step.coordinates?.latitude,
              longitude: step.coordinates?.longitude,
              distanceTraveled: getPathDistanceInMeters(0, currentStepIndex.value),
              distanceRemaining: getPathDistanceInMeters(currentStepIndex.value, steps.value.length - 1),
            };
            isSuccessModalOpen.value = true;
          } else {
            closeSuccessModalAndContinue();
          }
        }
      } catch (error) {
        actionHint.value = error.response?.data?.message || 'Impossible de valider la position. Réessaie.';
        console.warn('Échec de validation GPS :', error.response?.data);
      }
    },
    error => {
      actionHint.value = 'La géolocalisation a été bloquée ou est indisponible.';
      console.error('Erreur matériel GPS :', error);
    },
    {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 0,
    }
  );
}

function unlockHint(index) {
  if (index >= 0 && index < unlockedHints.value.length) {
    unlockedHints.value[index].locked = false;
  }
}

onUnmounted(() => {
  if (timerInterval) clearInterval(timerInterval);
  stopChallengePolling();
  stopTeamPolling();
});

</script>

<template>
  <PlayerLayout>
  <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 px-4 py-5 font-sans relative overflow-hidden">
    <!-- Arrière-plan stylisé pour la profondeur de champ -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-300/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-300/10 rounded-full blur-[120px] pointer-events-none"></div>
    
    <!-- Filigrane logo en arrière-plan -->
    <div class="fixed inset-0 flex items-center justify-center pointer-events-none overflow-hidden select-none z-0">
      <img src="/images/logo.png" alt="" class="w-[150vw] sm:w-[50vw] max-w-none h-auto object-contain opacity-20 filter grayscale" />
    </div>

    <div class="mx-auto max-w-3xl space-y-6 pb-10 relative z-10">
      
      <!-- Chargement initial -->
      <div v-if="isLoading" class="flex flex-col items-center justify-center min-h-[60vh] space-y-4">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-cyan-500"></div>
        <p class="text-sm text-slate-500 font-bold">Initialisation et synchronisation de votre partie...</p>
      </div>

      <!-- Message d'erreur -->
      <div v-else-if="errorMessage" class="bg-red-500/10 border border-red-200 bg-white/40 p-6 rounded-[2rem] text-center space-y-4 shadow-sm">
        <p class="text-lg font-black text-red-600">Oups ! Une erreur est survenue</p>
        <p class="text-sm text-slate-500 font-medium">{{ errorMessage }}</p>
        <a href="/home" class="inline-block rounded-2xl bg-white/60 border border-white/50 px-5 py-2 text-sm text-slate-700 shadow-sm hover:shadow-inner transition">
          Retour à l'accueil
        </a>
      </div>

      <!-- ÉCRAN D'ACCUEIL AVANT LE DÉMARRAGE DE L'AVENTURE -->
      <template v-else-if="!isGameStarted">
        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-8 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md text-center space-y-6">
          <div class="space-y-2">
            <span class="rounded-xl bg-cyan-500/10 border border-cyan-200/20 px-4 py-1.5 text-xs font-black tracking-wider text-cyan-600 uppercase">
              Nouvelle Aventure
            </span>
            <h1 class="text-4xl font-black tracking-tight text-slate-800 mt-4 leading-tight">
              Explorez {{ getSelectedCityName() }} !
            </h1>
            <p class="text-slate-500 max-w-md mx-auto text-sm leading-relaxed mt-2 font-medium">
              Une série d'énigmes et de secrets passionnants vous attend. Pour pouvoir jouer, vous devez être présent physiquement dans la ville.
            </p>
            
            <!-- Sélection de la ville si accès direct sans token -->
            <div v-if="!token && cities.length > 0" class="max-w-md mx-auto space-y-2 text-left pt-4">
              <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sélectionnez votre ville de jeu</label>
              <div class="relative">
                <select
                  v-model="selectedCityId"
                  class="w-full bg-white/50 border border-white/50 rounded-2xl px-4 py-3 text-sm text-slate-700 font-bold focus:outline-none focus:border-cyan-500/50 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] appearance-none"
                >
                  <option v-for="city in cities" :key="city.id" :value="city.id">
                    📍 {{ city.name }}
                  </option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                  ▼
                </div>
              </div>
            </div>
          </div>

          <!-- Carte interactive d'information -->
          <div class="rounded-3xl border border-white/50 bg-white/20 p-5 text-left space-y-4 max-w-md mx-auto shadow-sm">
            <h2 class="text-sm font-black text-slate-855 uppercase tracking-wider">Comment jouer ?</h2>
            <ul class="space-y-3 text-xs text-slate-500 font-bold">
              <li class="flex items-start gap-2.5">
                <span>Présence requise : Vous devez vous situer dans la ville de la mairie d'invitation.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <span>Choix du parcours : Configurez votre difficulté, mode de déplacement et temps disponible.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <span>Résolution d'énigmes : Déplacez-vous sur les lieux indiqués et validez votre position par GPS.</span>
              </li>
            </ul>
          </div>

          <!-- Bouton d'action principal -->
          <div class="pt-4 max-w-md mx-auto space-y-3">
            <button
              @click="checkProximityAndStart"
              :disabled="isCheckingGPS"
              class="w-full rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-5 text-base font-extrabold text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 transition duration-300 ease-out active:scale-95 disabled:opacity-50"
            >
              <span v-if="isCheckingGPS">Vérification de votre présence...</span>
              <span v-else>Commencer l'aventure </span>
            </button>
            <p class="text-[11px] text-slate-400 font-bold">{{ actionHint }}</p>
          </div>

          <!-- Option bypass de développement (GPS Simulation) -->
          <div class="pt-4 border-t border-white/30 max-w-xs mx-auto flex items-center justify-center gap-2">
            <input type="checkbox" id="bypass" v-model="simulateGPS" class="rounded border-slate-300 bg-white/50 text-cyan-500 focus:ring-cyan-500" />
            <label for="bypass" class="text-[10px] text-slate-400 cursor-pointer font-bold uppercase tracking-wider">Simuler ma présence (Dev)</label>
          </div>
        </section>

        <!-- AFFICHER L'ERREUR DE PROXIMITÉ SI LE JOUEUR EST TROP LOIN -->
        <div v-if="showProximityError" class="rounded-[2rem] border border-red-200 bg-white/40 p-6 text-center space-y-4 max-w-md mx-auto animate-in fade-in slide-in-from-bottom-5 duration-200 shadow-sm text-slate-700">
          <div class="h-12 w-12 bg-red-100 text-red-500 rounded-2xl flex items-center justify-center mx-auto text-xl font-bold border border-red-200/55 shadow-sm">
            📍
          </div>
          <h3 class="text-md font-black text-red-600">Vous n'êtes pas sur place !</h3>
          <p class="text-xs text-slate-500 font-bold leading-relaxed">
            Pour pouvoir jouer aux énigmes de {{ getSelectedCityName() }}, vous devez obligatoirement être situé dans la commune de jeu.
            <span v-if="computedDistance !== null" class="block mt-2 text-cyan-600 font-extrabold">
              Distance estimée : {{ (computedDistance / 1000).toFixed(1) }} km (Maximum requis : 15.0 km)
            </span>
          </p>
          <button @click="simulateGPS = true; checkProximityAndStart();" class="text-xs font-bold text-cyan-600 hover:text-cyan-500 underline">
            [Mode Dev] Forcer et simuler ma présence
          </button>
        </div>
      </template>

      <!-- ÉCRAN PRINCIPAL DU JEU EN COURS -->
      <template v-else>
        <!-- Ville et Abandon -->
        <section class="rounded-[2rem] border border-white/50 bg-white/35 p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
          <div class="flex items-center justify-between gap-4">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-slate-400 font-bold">Ville active</p>
              <h1 class="mt-2 text-2xl font-black text-slate-800">{{ currentCity }}</h1>
            </div>
            <button @click="handleAbandonGame" class="rounded-2xl border border-red-200/35 bg-red-500/10 px-5 py-2.5 text-xs font-black uppercase tracking-wider text-red-600 hover:bg-red-500/20 active:scale-95 transition-all shadow-sm">
              Abandonner
            </button>
          </div>

          <!-- Chronomètre -->
          <div class="mt-5 rounded-2xl bg-white/20 p-4 border border-white/45 flex items-center justify-between shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1)]">
            <div>
              <p class="text-[10px] uppercase tracking-[0.3em] text-slate-400 font-bold">Temps restant</p>
              <p class="mt-1 text-3xl font-black text-cyan-600">{{ formattedTimer }}</p>
            </div>
            <div class="text-center">
              <p class="text-[10px] uppercase tracking-[0.3em] text-slate-400 font-bold">Score</p>
              <div class="mt-1 flex items-center justify-center gap-2">
                <p class="text-3xl font-black text-amber-500">{{ sessionScore }} <span class="text-xs font-bold text-amber-600">pts</span></p>
                <button
                  @click="isPointsBreakdownModalOpen = true"
                  class="p-1.5 rounded-lg bg-white/40 border border-white/50 text-slate-500 hover:bg-white/60 active:scale-90 transition-all text-xs"
                  title="Détail des points"
                >
                  📊
                </button>
              </div>
            </div>
            <div class="text-right">
              <p class="text-[10px] uppercase tracking-[0.3em] text-slate-400 font-bold">Progression</p>
              <p class="mt-1 text-sm font-bold text-slate-700">Étape {{ currentStepIndex + 1 }} sur {{ steps.length }}</p>
            </div>
          </div>
        </section>


        <!-- Invitation au Défi (Mode Challenge uniquement) -->
         <h2></h2>
        <section v-if="gameMode === 'challenge' && inviteToken" class="rounded-[2rem] border border-white/50 bg-white/35 p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md space-y-4">
           <div class="flex flex-col gap-1">
    <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
      <span>🏆 Scoreboard Défi</span>

      <button
        type="button"
        @click="fetchChallengeStatus(false)"
        :disabled="isRefreshingChallenge"
        class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-white/40 active:scale-90 transition-all"
      >
        <svg
          class="h-3.5 w-3.5"
          :class="{ 'animate-spin text-cyan-600': isRefreshingChallenge }"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="3"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.228 9H18.06"
          />
        </svg>
      </button>
    </h3>

    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
      Mode Duel en Direct
    </span>
</div>

          <div class="grid grid-cols-2 gap-4">
            <!-- Joueur (Nous et Adversaire) -->
            <div 
              v-for="p in challengePlayers" 
              :key="p.id"
              class="rounded-2xl border p-4 shadow-sm flex flex-col items-center justify-center relative overflow-hidden"
              :class="p.id === currentUserId ? 'border-cyan-200 bg-cyan-50/20' : 'border-white/50 bg-white/20'"
            >
              <div 
                v-if="challengePlayers.length > 1 && p.total_points === Math.max(...challengePlayers.map(o => o.total_points)) && p.total_points > 0"
                class="absolute -top-1 -right-1 bg-amber-400 text-amber-950 text-[8px] font-black uppercase px-1.5 py-0.5 rounded-bl-lg shadow-sm"
              >
                👑 leader
              </div>
              <span class="text-xs font-black text-slate-700 truncate max-w-full mb-1">
                {{ p.id === currentUserId ? '👤 Vous (' + p.name + ')' : '⚔️ ' + p.name }}
              </span>
              <span class="text-2xl font-black" :class="p.id === currentUserId ? 'text-cyan-600' : 'text-slate-700'">
                {{ p.total_points }} <span class="text-xs font-mono font-bold text-slate-400">pts</span>
              </span>
              <span class="text-[9px] text-slate-400 font-bold mt-1">
                {{ p.solved_count }} / {{ steps.length }} résolus
              </span>
            </div>
            
            <!-- Si pas d'adversaire -->
            <div 
              v-if="challengePlayers.length < 2"
              class="col-span-2 rounded-2xl border border-dashed border-slate-300 p-4 text-center text-xs text-slate-400 font-bold bg-white/10"
            >
              ⏳ En attente de l'adversaire... Envoyez-lui le lien ci-dessous !
            </div>
          </div>
        </section>

        <!-- Invitation au Défi (Mode Challenge uniquement) -->
        <section v-if="gameMode === 'challenge' && inviteToken" class="rounded-[2rem] border border-white/50 bg-white/35 p-5 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md space-y-4">
          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
              <span class="text-xl bg-white/50 p-2 rounded-xl border border-white/40 shadow-sm">⚔️</span>
              <div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider">Défier un ami</h3>
                <p class="text-[10px] text-slate-400 font-bold font-medium">Invitez un autre joueur à vous affronter sur ce parcours !</p>
              </div>
            </div>
            <button
              @click="copyChallengeLink"
              class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition-all active:scale-95 flex items-center gap-1.5"
            >
              <span>{{ isChallengeCopied ? 'Copié !' : 'Inviter ⚔️' }}</span>
            </button>
          </div>
        </section>

        <!-- Énigme Active -->
        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
          <div class="space-y-4">
            <div class="flex items-center justify-between gap-4">
              <div>
                <p class="text-[10px] uppercase tracking-[0.25em] text-slate-400 font-bold">Énigme courante</p>
                <h2 class="mt-2 text-xl font-black text-slate-800 leading-tight">{{ enigmaTitle }}</h2>
              </div>
              <span class="rounded-xl bg-slate-200/50 border border-white/40 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-cyan-600 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] capitalize">{{ gameMode }}</span>
            </div>

            <p class="rounded-2xl border border-white/50 bg-white/20 p-5 text-sm leading-relaxed text-slate-600 font-medium">
              {{ enigmaDescription }}
            </p>

            <!-- Statut Défi de l'énigme courante -->
            <div 
              v-if="gameMode === 'challenge' && getEnigmaChallengeStatus(currentEnigmaId)"
              class="rounded-xl border p-3.5 text-xs font-bold flex items-center gap-2"
              :class="getEnigmaChallengeStatus(currentEnigmaId).color"
            >
              <span>{{ getEnigmaChallengeStatus(currentEnigmaId).text }}</span>
            </div>
          </div>
        </section>

        <!-- Indices Section -->
        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] space-y-4">
          <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3">
            <div>
              <p class="text-xs uppercase tracking-[0.3em] text-slate-400 font-bold">Indices</p>
              <p class="text-[10px] text-slate-400 mt-1 font-bold">
                Difficulté : <span class="text-cyan-600 font-black">{{ getDifficultyLabel(gameDifficulty) }}</span> 
                (Max : {{ maxAllowedHints }} indices)
              </p>
            </div>
            <span class="text-xs font-black uppercase tracking-[0.28em] text-cyan-600">
              {{ unlockedCount }} / {{ Math.min(unlockedHints.length, maxAllowedHints) }} obtenu(s)
            </span>
          </div>

          <!-- Main Button "Demander un indice" -->
          <div class="flex flex-col gap-2">
            <button
              @click="handleRequestHint"
              :disabled="unlockedCount >= maxAllowedHints || !unlockedHints.some(h => h.locked)"
              class="w-full rounded-2xl py-4 text-xs font-black uppercase tracking-wider text-white bg-gradient-to-br from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 transition-all duration-300 active:scale-95 disabled:opacity-40 disabled:pointer-events-none flex items-center justify-center gap-2 shadow-md"
            >
              <span>💡 Demander un indice</span>
            </button>
            <p v-if="unlockedCount >= maxAllowedHints" class="text-[10px] text-red-500 text-center font-bold">
              Vous avez atteint la limite d'indices pour le mode {{ getDifficultyLabel(gameDifficulty) }}.
            </p>
          </div>


          <!-- List of Unlocked Hints -->
        <div v-if="unlockedCount > 0" class="space-y-3 pt-3">

  <div
    v-for="hint in unlockedHints.filter(h => !h.locked)"
    :key="hint.id"
    class="rounded-2xl border border-white/50 bg-white/20 p-4 text-xs leading-relaxed text-slate-600 animate-in fade-in slide-in-from-bottom-2 duration-200"
  >
      <div class="flex items-center gap-2 border-b border-slate-200 pb-2 mb-2">
          <span class="text-cyan-500">💡</span>

          <span class="font-bold text-slate-700 text-[11px]">
              Indice {{ hint.number }}
          </span>
      </div>

      <p class="leading-relaxed font-medium text-slate-500">
          {{ hint.text }}
      </p>

  </div>

</div>
          <div v-else class="text-center py-6 px-4 bg-white/10 rounded-2xl border border-white/40 border-dashed text-slate-400 text-xs font-bold">
            Aucun indice demandé pour le moment. Cliquez sur le bouton ci-dessus pour révéler un indice.
          </div>
        </section>

        <!-- Options d'échec -->
        <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] space-y-4">
          <div class="flex items-center justify-between gap-4 border-b border-slate-200 pb-3">
            <div>
              <p class="text-xs uppercase tracking-[0.3em] text-slate-400 font-bold">Options d'échec</p>
              <p class="text-[10px] text-slate-400 mt-1 font-bold">
                Si vous bloquez, utilisez ces options (peut affecter votre score final)
              </p>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button
              @click="handleFailureOption('voir_solution')"
              class="w-full rounded-2xl py-4 text-xs font-black uppercase tracking-wider text-white bg-gradient-to-br from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 transition-all duration-300 active:scale-95 flex items-center justify-center gap-2 shadow-md"
            >
              🔓 Révéler la solution
            </button>
            <button
              @click="handleFailureOption('sauter')"
              class="w-full rounded-2xl py-4 text-xs font-black uppercase tracking-wider text-white bg-gradient-to-br from-slate-400 to-slate-600 hover:from-slate-300 hover:to-slate-500 transition-all duration-300 active:scale-95 flex items-center justify-center gap-2 shadow-md"
            >
              ⏭️ Sauter cette énigme
            </button>
          </div>

          <!-- Affichage de la solution -->
          <div v-if="showSolution && revealedSolution" class="rounded-2xl border border-amber-200 bg-amber-500/10 p-5 text-sm leading-relaxed text-amber-800 font-medium animate-in fade-in slide-in-from-bottom-2 duration-200">
            <div class="flex items-center gap-2 border-b border-amber-200 pb-2 mb-3">
              <span class="text-amber-600">🔓</span>
              <span class="font-black text-amber-700 text-[11px] uppercase tracking-wider">Solution</span>
            </div>
            <p class="leading-relaxed">{{ revealedSolution }}</p>
          </div>
        </section>

        <!-- Validation GPS -->
        <section class="rounded-[2.5rem] border border-white/55 bg-gradient-to-b from-white/40 to-white/25 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.15)]">
          <div class="space-y-4">
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 text-xs font-bold text-slate-500">
              <p class="font-black text-slate-700">Validation d'étape</p>
              <p class="mt-1 leading-relaxed text-slate-400">Une fois arrivé précisément sur les lieux de l'énigme, cliquez ci-dessous pour valider votre position par GPS.</p>
            </div>

            <button
              @click="verifyLocation"
              class="w-full rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-5 text-base font-extrabold text-white shadow-[2px_2px_8px_rgba(163,177,198,0.25)] hover:from-cyan-300 hover:to-blue-400 transition duration-300 ease-out active:scale-[0.98]"
            >
              Je suis sur place
              <span class="block text-xs font-medium text-cyan-200/90">(Validation GPS)</span>
            </button>

            <p class="text-xs text-cyan-600 text-center font-bold mt-2">{{ actionHint }}</p>
          </div>
        </section>
      </template>

      <!-- MODAL DE CONFIGURATION DYNAMIQUE DU PARCOURS (SLEEK GLASSMORPHISM) -->
      <div v-if="isConfigModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
        <div class="w-full max-w-md rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/95 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 animate-in fade-in zoom-in-95 duration-200 text-slate-700">
          
          <div class="text-center space-y-1">
            <h3 class="text-2xl font-black tracking-tight text-slate-800">Configuration du Jeu</h3>
            <p class="text-xs text-slate-400 font-bold">Personnalisez votre parcours avant de commencer</p>
          </div>

          <form @submit.prevent="handleLaunchGame" class="space-y-5">
            <!-- Mode de jeu -->
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mode de jeu</label>
              <div class="grid grid-cols-3 gap-2">
                <button
                  type="button"
                  v-for="m in ['solo', 'equipe', 'challenge']"
                  :key="m"
                  @click="configForm.mode = m"
                  :class="configForm.mode === m ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                  class="py-2.5 rounded-xl text-xs transition uppercase tracking-wider text-center capitalize shadow-sm"
                >
                  {{ m }}
                </button>
              </div>
            </div>

            <!-- Gestion de l'équipe (s'affiche uniquement si le mode est Équipe) -->
            <div v-if="configForm.mode === 'equipe'" class="p-4 rounded-3xl border border-white/40 bg-white/20 space-y-4 animate-in fade-in slide-in-from-top-4 duration-200">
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
                    class="bg-cyan-500 hover:bg-cyan-600 text-slate-950 font-extrabold px-4 py-2 rounded-xl text-xs transition"
                  >
                    Créer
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
            <div v-if="configForm.mode === 'challenge'" class="p-5 rounded-3xl border border-cyan-200/50 bg-cyan-50/30 space-y-3 animate-in fade-in slide-in-from-top-4 duration-200 text-center">
              <h4 class="text-sm font-black uppercase tracking-wider text-cyan-700">
                ⚔️ Mode Duel
              </h4>
              <p class="text-xs text-slate-600 font-bold leading-relaxed max-w-[250px] mx-auto">
                Affrontez un autre joueur en temps réel !<br/>
                <span class="text-slate-500 font-medium text-[10px]">Configurez et démarrez la partie pour obtenir votre lien d'invitation à partager.</span>
              </p>
            </div>

            <!-- Niveau de difficulté -->
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Niveau de difficulté</label>
              <div class="grid grid-cols-4 gap-2">
                <button
                  type="button"
                  v-for="d in [{val: 'enfant', label: 'Enfant'}, {val: '1', label: 'F.1'}, {val: '2', label: 'F.2'}, {val: '3', label: 'F.3'}]"
                  :key="d.val"
                  @click="configForm.difficulty = d.val"
                  :class="configForm.difficulty === d.val ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                  class="py-2.5 rounded-xl text-xs transition uppercase tracking-wider text-center shadow-sm font-bold"
                >
                  {{ d.label }}
                </button>
              </div>
            </div>

            <!-- Locomotion -->
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Moyen de déplacement</label>
              <div class="grid grid-cols-3 gap-2">
                <button
                  type="button"
                  v-for="l in [{val: 'pieds', label: ' Pieds'}, {val: 'velo', label: ' Vélo'}, {val: 'voiture', label: ' Voiture'}]"
                  :key="l.val"
                  @click="configForm.locomotion = l.val"
                  :class="configForm.locomotion === l.val ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                  class="py-2.5 rounded-xl text-[10px] transition uppercase tracking-wider text-center font-bold shadow-sm"
                >
                  {{ l.label }}
                </button>
              </div>
            </div>

            <!-- Temps à consacrer -->
            <div class="space-y-2">
              <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Temps à y consacrer</label>
              <div class="grid grid-cols-4 gap-2">
                <button
                  type="button"
                  v-for="t in [{val: 30, label: '30m'}, {val: 60, label: '1h'}, {val: 120, label: '2h'}, {val: 180, label: '3h'}]"
                  :key="t.val"
                  @click="configForm.time_in_minutes = t.val"
                  :class="configForm.time_in_minutes === t.val ? 'bg-gradient-to-br from-cyan-400 to-blue-500 text-white font-bold' : 'bg-white/40 text-slate-500 border border-white/50'"
                  class="py-2.5 rounded-xl text-xs transition uppercase tracking-wider text-center shadow-sm font-bold"
                >
                  {{ t.label }}
                </button>
              </div>
            </div>

            <!-- Soumission -->
            <div class="pt-4 flex gap-3">
              <button
                type="button"
                @click="isConfigModalOpen = false"
                class="flex-1 py-4 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 shadow-sm transition active:scale-95"
              >
                Annuler
              </button>
              <button
                type="submit"
                class="flex-1 py-4 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-xs font-extrabold uppercase tracking-wider text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition active:scale-95"
              >
                Lancer la partie 
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- POPUP DE CONFIRMATION D'ABANDON (PREMIUM GLASSMORPHISM) -->
      <div v-if="showAbandonConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
        <div class="w-full max-w-sm rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 animate-in fade-in zoom-in-95 duration-200 text-center text-slate-700">
          <div class="space-y-2">
            <span class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-red-100 border border-red-200 text-red-500 text-3xl mb-2 shadow-sm">
              
            </span>
            <h3 class="text-xl font-black tracking-tight text-slate-800">Abandonner la Partie ?</h3>
            <p class="text-xs text-slate-500 font-bold leading-relaxed px-2">
              Êtes-vous sûr de vouloir abandonner ? Votre progression dans ce parcours sera perdue définitivement.
            </p>
          </div>

          <div class="grid grid-cols-2 gap-3 pt-2">
            <button
              @click="showAbandonConfirmModal = false"
              class="py-3.5 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 transition shadow-sm active:scale-95"
            >
              Non, continuer
            </button>
            <button
              @click="confirmAbandonGame"
              class="py-3.5 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 hover:from-red-400 hover:to-rose-550 text-xs font-black uppercase tracking-wider text-white transition active:scale-95 shadow-[0_4px_12px_rgba(239,68,68,0.15)]"
            >
              Oui, abandonner
            </button>
          </div>
        </div>
      </div>

      <!-- MODAL DE CONFIRMATION OPTIONS D'ÉCHEC (PREMIUM GLASSMORPHISM) -->
      <div v-if="isFailureOptionConfirmModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
        <div class="w-full max-w-sm rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 animate-in fade-in zoom-in-95 duration-200 text-center text-slate-700">
          <div class="space-y-2">
            <span class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-amber-100 border border-amber-200 text-amber-500 text-3xl mb-2 shadow-sm">
              ⚠️
            </span>
            <h3 class="text-xl font-black tracking-tight text-slate-800">{{ getOptionLabel(pendingFailureOption) }} ?</h3>
            <p class="text-xs text-slate-500 font-bold leading-relaxed px-2">
              Êtes-vous sûr de vouloir continuer ?<br/>
              <span class="text-red-500 font-black">
                ({{ pendingFailureOptionPoints }} points)
              </span>
            </p>
          </div>

          <div class="grid grid-cols-2 gap-3 pt-2">
            <button
              @click="isFailureOptionConfirmModalOpen = false"
              class="py-3.5 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 transition shadow-sm active:scale-95"
            >
              Annuler
            </button>
            <button
              @click="confirmFailureOption"
              class="py-3.5 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-xs font-black uppercase tracking-wider text-white transition active:scale-95 shadow-[0_4px_12px_rgba(245,158,11,0.15)]"
            >
              Confirmer
            </button>
          </div>
        </div>
      </div>

      <!-- MODAL D'ABANDON ET D'AFFICHAGE DU RÉSULTAT (PREMIUM GLASSMORPHISM) -->
      <div v-if="isAbandonModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
        <div class="w-full max-w-lg rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 overflow-y-auto max-h-[90vh] animate-in fade-in zoom-in-95 duration-200 text-slate-700">
          
          <div class="text-center space-y-2">
            <span v-if="challengeWinData" class="rounded-xl bg-emerald-500/10 border border-emerald-200/20 px-4 py-1 text-xs font-black tracking-wider text-emerald-600 uppercase">
              🏆 Victoire par Forfait !
            </span>
            <span v-else class="rounded-xl bg-red-500/10 border border-red-200/20 px-4 py-1 text-xs font-black tracking-wider text-red-600 uppercase">
              Aventure Abandonnée
            </span>
            <h3 class="text-2xl font-black tracking-tight text-slate-800 mt-2">Détails & Histoire du Lieu</h3>
            <p v-if="challengeWinData" class="text-xs text-slate-400 font-bold">Votre adversaire a quitté. Voici la solution pour ce lieu :</p>
            <p v-else class="text-xs text-slate-400 font-bold">Voici la solution de l'énigme et la localisation exacte</p>
          </div>

          <div v-if="abandonEnigmaData" class="space-y-4">
            <!-- Photo du lieu -->
            <div class="relative rounded-3xl overflow-hidden border border-white/50 bg-white/20 h-48 flex items-center justify-center shadow-sm">
              <img
                v-if="abandonEnigmaData.image && abandonEnigmaData.image !== '/images/enigmas/default.jpg'"
                :src="getImageUrl(abandonEnigmaData.image)"
                alt="Photo du lieu"
                class="w-full h-full object-cover"
              />
              <div v-else class="text-center p-4">
                <span class="text-4xl block mb-2">📸</span>
                <span class="text-xs text-slate-400 font-bold">Pas de photo spécifique enregistrée par la mairie.</span>
              </div>
            </div>

            <!-- Description / Solution -->
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-2 shadow-sm">
              <h4 class="text-xs font-black uppercase tracking-wider text-red-600 font-bold">Enigme</h4>
              <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ abandonEnigmaData.description }}</p>
            </div>

            <!-- Histoire du Lieu -->
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-2 shadow-sm">
              <h4 class="text-xs font-black uppercase tracking-wider text-cyan-600 font-bold">Histoire du Lieu</h4>
              <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ abandonEnigmaData.history }}</p>
            </div>

            <!-- Statistiques de Distance -->
            <div class="grid grid-cols-2 gap-4">
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Distance parcourue</h4>
                <p class="text-lg font-black text-slate-700">{{ formatDistance(abandonEnigmaData.distanceTraveled) }}</p>
              </div>
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Distance restante</h4>
                <p class="text-lg font-black text-slate-700">{{ formatDistance(abandonEnigmaData.distanceRemaining) }}</p>
              </div>
            </div>

            <!-- Géolocalisation -->
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 flex items-center justify-between shadow-sm">
              <div>
                <h4 class="text-xs font-black uppercase tracking-wider text-cyan-600 font-bold">Géolocalisation GPS</h4>
                <p class="text-xs text-slate-500 mt-1 font-bold">
                  Latitude : <span class="text-slate-800 font-mono">{{ abandonEnigmaData.latitude?.toFixed(6) || 'N/A' }}</span><br/>
                  Longitude : <span class="text-slate-800 font-mono">{{ abandonEnigmaData.longitude?.toFixed(6) || 'N/A' }}</span>
                </p>
              </div>
              <a
                v-if="abandonEnigmaData.latitude && abandonEnigmaData.longitude"
                :href="`https://www.google.com/maps/search/?api=1&query=${abandonEnigmaData.latitude},${abandonEnigmaData.longitude}`"
                target="_blank"
                class="rounded-xl bg-cyan-500/10 hover:bg-cyan-500/20 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-cyan-600 border border-cyan-200/20 transition shadow-sm"
              >
                🗺️ Maps
              </a>
            </div>
          </div>

          <!-- Bouton de redirection -->
          <div class="pt-2 grid grid-cols-2 gap-3">
            <button
              @click="redirectTo('/home')"
              class="py-3.5 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 shadow-sm transition active:scale-95"
            >
              Retour à l'accueil
            </button>
            <button
              @click="handleGoToAllEnigmas"
              class="py-3.5 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-xs font-extrabold uppercase tracking-wider text-white shadow-md active:scale-95"
            >
              Voir la liste des énigmes
            </button>
          </div>
        </div>
      </div>

      <!-- MODAL DE SUCCÈS ET D'AFFICHAGE DU RÉSULTAT (PREMIUM GLASSMORPHISM) -->
      <div v-if="isSuccessModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
        <div class="w-full max-w-lg rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 overflow-y-auto max-h-[90vh] animate-in fade-in zoom-in-95 duration-200 text-slate-700">
          
          <div class="text-center space-y-2">
            <span class="rounded-xl bg-emerald-500/10 border border-emerald-200/20 px-4 py-1 text-xs font-black tracking-wider text-emerald-600 uppercase">
              ✔️ Étape Validée !
            </span>
            <h3 class="text-2xl font-black tracking-tight text-slate-800 mt-2">{{ successEnigmaData?.title }}</h3>
            <p class="text-xs text-slate-400 font-bold">Bravo, vous avez résolu cette étape avec succès !</p>
          </div>

          <div v-if="successEnigmaData" class="space-y-4">
            <!-- Photo du lieu -->
            <div class="relative rounded-3xl overflow-hidden border border-white/50 bg-white/20 h-48 flex items-center justify-center shadow-sm">
              <img
                v-if="successEnigmaData.image && successEnigmaData.image !== '/images/enigmas/default.jpg'"
                :src="getImageUrl(successEnigmaData.image)"
                alt="Photo du lieu"
                class="w-full h-full object-cover"
              />
              <div v-else class="text-center p-4">
                <span class="text-4xl block mb-2">📸</span>
                <span class="text-xs text-slate-400 font-bold">Pas de photo spécifique enregistrée par la mairie.</span>
              </div>
            </div>

            <!-- Description / Solution -->
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-2 shadow-sm">
              <h4 class="text-xs font-black uppercase tracking-wider text-emerald-600 font-bold">Solution de l'énigme</h4>
              <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ successEnigmaData.description }}</p>
            </div>

            <!-- Histoire du Lieu -->
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-2 shadow-sm">
              <h4 class="text-xs font-black uppercase tracking-wider text-teal-600 font-bold">Histoire du Lieu</h4>
              <p class="text-sm text-slate-600 leading-relaxed font-medium">{{ successEnigmaData.history }}</p>
            </div>

            <!-- Statistiques de Distance -->
            <div class="grid grid-cols-2 gap-4">
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Distance parcourue</h4>
                <p class="text-lg font-black text-slate-700">{{ formatDistance(successEnigmaData.distanceTraveled) }}</p>
              </div>
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Distance restante</h4>
                <p class="text-lg font-black text-slate-700">{{ formatDistance(successEnigmaData.distanceRemaining) }}</p>
              </div>
            </div>

            <!-- Géolocalisation -->
            <div class="rounded-2xl border border-white/50 bg-white/20 p-4 flex items-center justify-between shadow-sm">
              <div>
                <h4 class="text-xs font-black uppercase tracking-wider text-emerald-600 font-bold">Géolocalisation GPS</h4>
                <p class="text-xs text-slate-500 mt-1 font-bold">
                  Latitude : <span class="text-slate-800 font-mono">{{ successEnigmaData.latitude?.toFixed(6) || 'N/A' }}</span><br/>
                  Longitude : <span class="text-slate-800 font-mono">{{ successEnigmaData.longitude?.toFixed(6) || 'N/A' }}</span>
                </p>
              </div>
              <a
                v-if="successEnigmaData.latitude && successEnigmaData.longitude"
                :href="`https://www.google.com/maps/search/?api=1&query=${successEnigmaData.latitude},${successEnigmaData.longitude}`"
                target="_blank"
                class="rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-emerald-600 border border-emerald-200/20 transition shadow-sm"
              >
                🗺️ Maps
              </a>
            </div>
          </div>

          <!-- Bouton de redirection -->
          <div class="pt-2">
            <button
              @click="closeSuccessModalAndContinue"
              class="w-full py-4 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-xs font-extrabold uppercase tracking-wider text-white shadow-md hover:scale-[1.02] active:scale-[0.98]"
            >
              Continuer l'aventure 🚀
            </button>
          </div>
        </div>
      </div>

      <!-- MODAL DE RÉSUMÉ FINAL DE L'AVENTURE (PREMIUM GLASSMORPHISM) -->
      <div v-if="isFinalSummaryModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
        <div class="w-full max-w-lg rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 overflow-y-auto max-h-[90vh] animate-in fade-in zoom-in-95 duration-200 text-slate-700">
          
          <div class="text-center space-y-2">
            <span class="rounded-xl bg-emerald-500/10 border border-emerald-200/20 px-4 py-1 text-xs font-black tracking-wider text-emerald-600 uppercase">
              🏁 Aventure Terminée !
            </span>
            <h3 class="text-2xl font-black tracking-tight text-slate-800 mt-2">Résumé de votre parcours</h3>
            <p v-if="finalSummaryData?.summary" class="text-xs text-slate-400 font-bold">{{ finalSummaryData.summary }}</p>
          </div>

          <div v-if="finalSummaryData" class="space-y-5">
            <!-- Statistiques générales -->
            <div class="grid grid-cols-2 gap-4">
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Énigmes résolues</h4>
                <p class="text-lg font-black text-emerald-600">
                  {{ finalSummaryData.solved_count || 0 }} / {{ finalSummaryData.total_steps || 0 }}
                </p>
              </div>
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Taux de réussite</h4>
                <p class="text-lg font-black text-cyan-600">
                  {{ finalSummaryData.success_ratio ? Math.round(finalSummaryData.success_ratio) : 0 }}%
                </p>
              </div>
            </div>

            <!-- Points et temps -->
            <div class="grid grid-cols-2 gap-4">
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Points totaux</h4>
                <p class="text-lg font-black text-slate-700">
                  {{ finalSummaryData.session_score || 0 }} pts
                </p>
              </div>
              <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-1 shadow-sm">
                <h4 class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Temps joué</h4>
                <p class="text-lg font-black text-slate-700">
                  {{ finalSummaryData.time_played || '0m' }}
                </p>
              </div>
            </div>

            <!-- Lieux manqués -->
            <div v-if="finalSummaryData.missed_locations && finalSummaryData.missed_locations.length > 0" class="space-y-3">
              <h4 class="text-xs font-black uppercase tracking-wider text-red-500">
                📍 Lieux que vous n'avez pas explorés
              </h4>
              <div class="space-y-2">
                <div 
                  v-for="loc in finalSummaryData.missed_locations" 
                  :key="loc.id"
                  class="rounded-2xl border border-white/50 bg-white/20 p-3 text-xs"
                >
                  <p class="font-black text-slate-700">{{ loc.name }}</p>
                  <p class="text-slate-400">Distance : {{ formatDistance(loc.distance) }}</p>
                </div>
              </div>
            </div>

            <!-- Message final -->
            <div class="rounded-2xl border border-emerald-200 bg-emerald-500/10 p-4 text-xs text-center">
              <p class="font-black text-emerald-700">
                Félicitations pour cette aventure ! 🎉
              </p>
              <p class="text-emerald-600 mt-1">
                Revenez bientôt pour de nouvelles énigmes !
              </p>
            </div>
          </div>

          <!-- Boutons de redirection -->
          <div class="pt-2 grid grid-cols-2 gap-3">
            <button
              @click="redirectTo('/home')"
              class="py-3.5 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 shadow-sm transition active:scale-95"
            >
              Retour à l'accueil
            </button>
            <button
              @click="handleGoToAllEnigmas"
              class="py-3.5 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 text-xs font-extrabold uppercase tracking-wider text-white shadow-md active:scale-95"
            >
              Voir tous les lieux
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL DE DÉTAIL DES POINTS (PREMIUM GLASSMORPHISM) -->
    <div v-if="isPointsBreakdownModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/30 backdrop-blur-md">
      <div class="w-full max-w-lg rounded-[2.5rem] border border-white/50 bg-[#e8ecf1]/90 backdrop-blur-md p-6 shadow-[0_25px_70px_rgba(163,177,198,0.35)] space-y-6 overflow-y-auto max-h-[90vh] animate-in fade-in zoom-in-95 duration-200 text-slate-700">
        
        <div class="text-center space-y-2">
          <span class="inline-flex items-center justify-center h-16 w-16 rounded-2xl bg-amber-100 border border-amber-200 text-amber-500 text-3xl mb-2 shadow-sm">
            📊
          </span>
          <h3 class="text-xl font-black tracking-tight text-slate-800">Historique des Points</h3>
          <p class="text-xs text-slate-500 font-bold leading-relaxed px-2">
            Suivi détaillé des points gagnés et perdus au cours de la partie.
          </p>
        </div>

        <!-- Résumé général -->
        <div class="rounded-2xl border border-white/50 bg-white/20 p-4 space-y-3">
          <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Résumé</p>
          <div class="grid grid-cols-2 gap-3">
            <div class="rounded-xl bg-white/30 p-3 text-center">
              <p class="text-[10px] font-bold text-slate-400 uppercase">Total actuel</p>
              <p class="text-xl font-black text-amber-600">{{ sessionScore }} <span class="text-xs">pts</span></p>
            </div>
            <div class="rounded-xl bg-white/30 p-3 text-center">
              <p class="text-[10px] font-bold text-slate-400 uppercase">Actions</p>
              <p class="text-xl font-black text-slate-700">{{ pointsHistory.length }}</p>
            </div>
          </div>
        </div>

        <!-- Historique détaillé -->
        <div class="space-y-3">
          <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">Historique détaillé</p>
          
          <div v-if="pointsHistory.length === 0" class="rounded-2xl border border-dashed border-white/50 bg-white/10 p-5 text-center">
            <p class="text-xs text-slate-400 font-bold">Aucune action enregistrée pour le moment.</p>
          </div>

          <div v-else class="space-y-2">
            <div
              v-for="item in pointsHistory"
              :key="item.id"
              class="rounded-2xl border border-white/50 bg-white/20 p-4 flex items-center justify-between gap-3 animate-in fade-in slide-in-from-left-2 duration-200"
            >
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                  <span class="text-xs font-black" :class="item.points >= 0 ? 'text-emerald-600' : 'text-red-600'">
                    {{ item.points >= 0 ? '+' : '' }}{{ item.points }} pts
                  </span>
                  <span class="text-[10px] text-slate-400 font-bold">{{ item.timestamp }}</span>
                </div>
                <p class="text-sm font-black text-slate-700 truncate">{{ item.action }}</p>
                <p class="text-xs text-slate-500 truncate">{{ item.enigmaTitle }}</p>
                <p v-if="item.description" class="text-[10px] text-slate-400 mt-0.5">{{ item.description }}</p>
              </div>
              <div class="flex-shrink-0">
                <span :class="item.points >= 0 ? 'text-emerald-400' : 'text-red-400'" class="text-lg">
                  {{ item.points >= 0 ? '✔️' : '➖' }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Bouton de fermeture -->
        <div class="pt-2">
          <button
            @click="isPointsBreakdownModalOpen = false"
            class="w-full py-4 rounded-xl bg-white/40 border border-white/50 text-xs font-black uppercase tracking-wider text-slate-600 transition shadow-sm active:scale-95"
          >
            Fermer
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
  </div>
  </PlayerLayout>
</template>

<style>
/* Masquer la scrollbar pour une navigation fluide d'indices */
.scrollbar-none::-webkit-scrollbar {
  display: none;
}
.scrollbar-none {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>