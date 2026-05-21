<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import axios from 'axios';
import { Users, Sword, Copy, Check, Plus } from 'lucide-vue-next';

const props = defineProps(['environments', 'playerTeams']);

// États pour le mode équipe
const showCreateTeamModal = ref(false);
const newTeamName = ref('');
const isCreatingTeam = ref(false);
const createdTeam = ref(null);
const isTeamLinkCopied = ref(false);

// États pour le mode challenge
const showChallengeModal = ref(false);
const selectedEnvironment = ref(null);
const createdChallenge = ref(null);
const isChallengeLinkCopied = ref(false);

// Notification toast
const notifications = ref([]);
function showNotification(message, type = 'success') {
  const id = Date.now() + Math.random().toString(36).substr(2, 9);
  notifications.value.push({ id, message, type });
  setTimeout(() => {
    notifications.value = notifications.value.filter(n => n.id !== id);
  }, 4500);
}

// Créer une équipe
async function createTeam() {
  if (!newTeamName.value.trim()) return;
  
  isCreatingTeam.value = true;
  try {
    const response = await axios.post('/api/team/create', { 
      name: newTeamName.value 
    });
    
    if (response.data.success) {
      createdTeam.value = response.data.team;
      newTeamName.value = '';
      showNotification('Équipe créée avec succès ! 🎉', 'success');
    }
  } catch (error) {
    showNotification(error.response?.data?.message || 'Erreur lors de la création de l\'équipe.', 'error');
  } finally {
    isCreatingTeam.value = false;
  }
}

// Copier le lien d'équipe
function copyTeamLink() {
  if (!createdTeam.value) return;
  navigator.clipboard.writeText(createdTeam.value.invite_url);
  isTeamLinkCopied.value = true;
  showNotification('Lien d\'invitation copié !', 'success');
  setTimeout(() => {
    isTeamLinkCopied.value = false;
  }, 2000);
}

// Copier le lien de défi
function copyChallengeLink() {
  if (!createdChallenge.value) return;
  navigator.clipboard.writeText(createdChallenge.value.invite_url);
  isChallengeLinkCopied.value = true;
  showNotification('Lien de défi copié !', 'success');
  setTimeout(() => {
    isChallengeLinkCopied.value = false;
  }, 2000);
}

// Ouvrir la page de jeu pour un environnement
function goToGame(env) {
  // On stocke l'environnement sélectionné dans la session ou on redirige
  router.get(route('player.game'), { environment: env });
}
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6 text-slate-700 relative">
      <!-- Notifications -->
      <div class="fixed top-4 right-4 z-50 space-y-3">
        <transition-group name="fade">
          <div
            v-for="notification in notifications"
            :key="notification.id"
            :class="[
              'px-6 py-4 rounded-2xl shadow-lg border backdrop-blur-md',
              notification.type === 'success' 
                ? 'bg-emerald-500/10 border-emerald-200/50 text-emerald-700' 
                : 'bg-red-500/10 border-red-200/50 text-red-700'
            ]"
          >
            <p class="text-sm font-bold">{{ notification.message }}</p>
          </div>
        </transition-group>
      </div>

      <header>
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Bienvenue</span>
        <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-800">🏠 Accueil</h1>
      </header>

      <!-- Actions rapides -->
      <section class="grid gap-4 md:grid-cols-2">
        <!-- Créer une équipe -->
        <button
          @click="showCreateTeamModal = true"
          class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] text-left hover:bg-white/45 transition-all active:scale-[0.98]"
        >
          <div class="w-14 h-14 bg-cyan-500/20 rounded-2xl flex items-center justify-center mb-4">
            <Users class="h-7 w-7 text-cyan-600" />
          </div>
          <h2 class="text-lg font-black text-slate-800">Créer une équipe</h2>
          <p class="text-slate-500 text-sm font-medium mt-2">
            Jouez avec vos amis ! Créez une équipe et envoyez-leur le lien d'invitation.
          </p>
        </button>

        <!-- Lancer un défi -->
        <button
          @click="showChallengeModal = true"
          class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] text-left hover:bg-white/45 transition-all active:scale-[0.98]"
        >
          <div class="w-14 h-14 bg-amber-500/20 rounded-2xl flex items-center justify-center mb-4">
            <Sword class="h-7 w-7 text-amber-600" />
          </div>
          <h2 class="text-lg font-black text-slate-800">Lancer un défi</h2>
          <p class="text-slate-500 text-sm font-medium mt-2">
            Affrontez un adversaire ! Générez un lien de défi unique à partager.
          </p>
        </button>
      </section>

      <!-- Mes équipes -->
      <section v-if="playerTeams && playerTeams.length > 0" class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Mes équipes ({{ playerTeams.length }})</h2>
        <div class="space-y-3">
          <div v-for="team in playerTeams" :key="team.id" class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm">
            <h3 class="text-base font-black text-slate-850">{{ team.name }}</h3>
            <p class="text-slate-400 text-xs font-bold">
              Ville : <span class="text-cyan-600 font-extrabold">{{ team.environment?.name || 'Non affectée' }}</span>
            </p>
          </div>
        </div>
      </section>

      <!-- Villes disponibles -->
      <section class="rounded-[2.5rem] border border-white/50 bg-white/35 p-6 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff]">
        <h2 class="text-base font-black text-slate-800 uppercase tracking-wider mb-4">Villes disponibles ({{ environments?.length || 0 }})</h2>
        <div v-if="environments && environments.length > 0" class="grid gap-4 md:grid-cols-2">
          <div v-for="env in environments" :key="env.id" class="rounded-2xl border border-white/50 bg-white/20 p-5 shadow-sm flex flex-col justify-between">
            <div>
              <div v-if="env.image_path" class="mb-3">
                <img
                  :src="env.image_path.startsWith('http') || env.image_path.startsWith('/storage/') ? env.image_path : '/storage/' + env.image_path"
                  :alt="env.name"
                  class="w-full h-32 object-cover rounded-xl border border-white/50 shadow-sm"
                />
              </div>
              <h3 class="text-lg font-black text-slate-800"> {{ env.name }}</h3>
              <p class="text-slate-400 text-xs font-bold mt-1">
                Mairie : <span class="text-slate-600 font-extrabold">{{ env.mairie?.name || 'Non renseigné' }}</span>
              </p>
              <p class="text-slate-400 text-xs mt-2 font-bold">
                {{ env.locations?.length || 0 }} lieux disponibles
              </p>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-200">
              <Link
                :href="route('player.map')"
                class="inline-flex rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition active:scale-95"
              >
                Explorer la carte 🗺️
              </Link>
            </div>
          </div>
        </div>
        <p v-else class="text-slate-400 text-sm font-bold italic text-center py-6">
          Aucune ville disponible pour le moment.
        </p>
      </section>

      <!-- Modal Créer une équipe -->
      <div v-if="showCreateTeamModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full shadow-2xl">
          <h2 class="text-2xl font-black text-slate-800 mb-6">
            {{ createdTeam ? 'Invitez vos amis !' : 'Créer une équipe' }}
          </h2>

          <!-- Étape 1: Nom de l'équipe -->
          <div v-if="!createdTeam">
            <label class="block text-xs font-black uppercase tracking-wider text-slate-500 mb-2">
              Nom de l'équipe
            </label>
            <input
              v-model="newTeamName"
              type="text"
              placeholder="Ex: Les Aventuriers"
              class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400"
              @keyup.enter="createTeam"
            />
            <div class="flex gap-3 mt-6">
              <button
                @click="showCreateTeamModal = false"
                class="flex-1 rounded-xl bg-white/50 border border-white/50 px-5 py-3 text-sm font-bold text-slate-600 hover:bg-white/70 transition"
              >
                Annuler
              </button>
              <button
                @click="createTeam"
                :disabled="!newTeamName.trim() || isCreatingTeam"
                class="flex-1 rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-5 py-3 text-sm font-black text-white shadow-md hover:from-cyan-300 hover:to-blue-400 transition disabled:opacity-50"
              >
                {{ isCreatingTeam ? 'Création...' : 'Créer l\'équipe' }}
              </button>
            </div>
          </div>

          <!-- Étape 2: Lien d'invitation -->
          <div v-else>
            <div class="bg-emerald-500/10 border border-emerald-200/50 rounded-2xl p-6 text-center mb-6">
              <div class="w-16 h-16 bg-emerald-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <Check class="h-8 w-8 text-emerald-600" />
              </div>
              <p class="text-lg font-black text-emerald-700">Équipe créée ! 🎉</p>
            </div>

            <label class="block text-xs font-black uppercase tracking-wider text-slate-500 mb-2">
              Lien d'invitation
            </label>
            <div class="flex gap-2">
              <input
                :value="createdTeam.invite_url"
                readonly
                class="flex-1 bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-600 font-mono"
              />
              <button
                @click="copyTeamLink"
                class="rounded-xl bg-cyan-500 px-4 py-3 text-white font-bold hover:bg-cyan-400 transition"
              >
                {{ isTeamLinkCopied ? 'Copié !' : 'Copier' }}
              </button>
            </div>

            <button
              @click="showCreateTeamModal = false; createdTeam = null"
              class="w-full mt-6 rounded-xl bg-white/50 border border-white/50 px-5 py-3 text-sm font-bold text-slate-600 hover:bg-white/70 transition"
            >
              Fermer
            </button>
          </div>
        </div>
      </div>

      <!-- Modal Lancer un défi -->
      <div v-if="showChallengeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full shadow-2xl max-h-[90vh] overflow-y-auto">
          <h2 class="text-2xl font-black text-slate-800 mb-6">
            Lancer un défi
          </h2>

          <p class="text-sm text-slate-600 font-medium mb-6">
            Sélectionnez une ville pour générer un lien de défi unique à envoyer à votre adversaire !
          </p>

          <!-- Liste des villes -->
          <div v-if="environments && environments.length > 0" class="space-y-3">
            <button
              v-for="env in environments"
              :key="env.id"
              @click="selectedEnvironment = env"
              :class="[
                'w-full text-left p-4 rounded-2xl border transition-all',
                selectedEnvironment?.id === env.id
                  ? 'bg-cyan-500/10 border-cyan-300'
                  : 'bg-white/50 border-white/50 hover:bg-white/70'
              ]"
            >
              <h3 class="font-black text-slate-800">{{ env.name }}</h3>
              <p class="text-xs text-slate-500 mt-1">{{ env.locations?.length || 0 }} lieux</p>
            </button>
          </div>

          <div class="flex gap-3 mt-6">
            <button
              @click="showChallengeModal = false; selectedEnvironment = null"
              class="flex-1 rounded-xl bg-white/50 border border-white/50 px-5 py-3 text-sm font-bold text-slate-600 hover:bg-white/70 transition"
            >
              Annuler
            </button>
            <button
              v-if="selectedEnvironment"
              @click="goToGame(selectedEnvironment)"
              class="flex-1 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 px-5 py-3 text-sm font-black text-white shadow-md hover:from-amber-300 hover:to-orange-400 transition"
            >
              Configurer le défi
            </button>
          </div>
        </div>
      </div>
    </div>
  </PlayerLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
