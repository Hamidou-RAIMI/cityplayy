<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Link2, Clipboard, Check, Share2 } from 'lucide-vue-next';
import ShareModal from '@/Components/ShareModal.vue';

const props = defineProps({
  city: String,
  stats: Object,
  recentLocations: Array,
  invitations: Array,
  statsFromMairieController: Object,
  environments: Array
});

const copiedId = ref(null);
const showShareModal = ref(false);
const selectedInviteUrl = ref('');

function openShareModal(url) {
  selectedInviteUrl.value = url;
  showShareModal.value = true;
}

function copyToClipboard(url, id) {
  navigator.clipboard.writeText(url).then(() => {
    copiedId.value = id;
    setTimeout(() => {
      copiedId.value = null;
    }, 2000);
  });
}

function logout() {
  router.post(route('logout'));
}

function generateNewLink() {
  router.post(route('mairie.invitations.generate'), {}, {
    preserveScroll: true,
    onSuccess: () => {
      // Optionnel : ajouter une notification de succès ici
    }
  });
}
</script>

<template>
  <MairieLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans rounded-3xl">

      <!-- En-tête -->
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">{{ city }}</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Plateforme de gestion CityPlay</p>
        </div>
        <!-- <button @click="logout" class="bg-red-500/10 text-red-500 border border-red-500/20 px-5 py-2 rounded-2xl text-xs font-bold hover:bg-red-500 hover:text-white transition cursor-pointer">
          Déconnexion
        </button> -->
      </header>

      <div class="max-w-6xl mx-auto space-y-6">

        <!-- Cartes de statistiques -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-cyan-500/10 rounded-full blur-2xl"></div>
            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Points GPS</span>
            <p class="text-4xl font-black mt-2 text-slate-700">{{ stats?.locations ?? 0 }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/10 rounded-full blur-2xl"></div>
            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Énigmes Actives</span>
            <p class="text-4xl font-black mt-2 text-slate-700">{{ stats?.enigmas ?? 0 }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-500/10 rounded-full blur-2xl"></div>
            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Challengers</span>
            <p class="text-4xl font-black mt-2 text-slate-700">{{ stats?.players ?? 0 }}</p>
          </div>

          <div class="bg-white/40 border border-white/50 p-6 rounded-[2rem] relative overflow-hidden shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-fuchsia-500/10 rounded-full blur-2xl"></div>
            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Scans WhatsApp</span>
            <p class="text-4xl font-black mt-2 text-fuchsia-500">{{ statsFromMairieController?.total_invitations_uses ?? 0 }}</p>
          </div>
        </div>

        <!-- Section Liens de partage avec bouton de génération -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-2 px-2">
          <div>
            <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500">Liens de partage générés</h3>
            <p class="text-xs text-slate-400 mt-1">Suivez les invitations actives envoyées à vos citoyens et challengers.</p>
          </div>

          <button
            @click="generateNewLink"
            class="bg-cyan-500 text-slate-950 font-bold text-xs px-5 py-3 rounded-2xl hover:bg-cyan-400 transition shadow-lg shadow-cyan-500/10 cursor-pointer text-center flex items-center gap-2 justify-center"
          >
            <Link2 class="h-4 w-4" />
            Générer un nouveau lien
          </button>
        </div>

        <!-- Liste des invitations -->
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <div v-if="!invitations || invitations.length === 0" class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucun lien de jeu n'a été généré par vos équipes pour le moment.
          </div>

          <div v-else class="space-y-4">
            <div v-for="invite in invitations" :key="invite.id" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white/20 p-5 rounded-2xl border border-white/40 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] hover:bg-white/30 transition">
              <div class="space-y-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-cyan-500/10 text-cyan-600 uppercase tracking-wider">
                    Parcours : {{ invite.environment_name }}
                  </span>
                  <span class="text-[10px] text-slate-500 font-mono font-bold">Créé le {{ invite.created_at }}</span>
                </div>
                <p class="text-sm font-mono text-slate-500 mt-2 truncate max-w-full sm:max-w-md md:max-w-xl select-all font-bold">
                  {{ invite.url }}
                </p>
              </div>

              <div class="flex items-center justify-between sm:justify-end gap-3 border-t border-white/40 sm:border-0 pt-3 sm:pt-0">
                <div class="text-left sm:text-right mr-4">
                  <span class="block text-[9px] font-bold text-slate-500 uppercase tracking-widest">Utilisations</span>
                  <span class="text-lg font-black text-slate-700">{{ invite.uses_count }}</span>
                </div>

                <button
                  @click="copyToClipboard(invite.url, invite.id)"
                  :class="copiedId === invite.id ? 'bg-emerald-500 text-white border-emerald-500 shadow-sm' : 'bg-white/40 hover:bg-white/60 text-slate-600 border-white/50 shadow-sm'"
                  class="rounded-xl border px-3 py-2 text-xs font-bold transition duration-200 text-center cursor-pointer"
                  title="Copier le lien"
                >
                  <component :is="copiedId === invite.id ? Check : Clipboard" class="h-4 w-4" />
                </button>

                <button
                  @click="openShareModal(invite.url)"
                  class="bg-cyan-500 text-slate-950 font-bold text-xs px-4 py-2 rounded-xl hover:bg-cyan-400 transition shadow-md shadow-cyan-500/10 cursor-pointer flex items-center gap-2"
                >
                  <Share2 class="h-3.5 w-3.5" />
                  Partager
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Cartes d'action rapide -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
          <div class="bg-gradient-to-br from-white/80 to-white/40 border border-white/60 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md p-8 rounded-[2.5rem] flex flex-col justify-between items-start group">
            <div class="space-y-2">
              <h3 class="text-slate-800 text-2xl font-black leading-tight">Cartographier<br>un nouveau lieu.</h3>
              <p class="text-slate-500 text-sm font-medium">Ajoutez un point GPS d'intérêt historique ou culturel.</p>
            </div>
            <Link :href="route('mairie.locations.create')" class="mt-6 bg-gradient-to-r from-slate-700 to-slate-800 text-white shadow-md px-6 py-3 rounded-2xl text-xs font-bold group-hover:scale-105 transition">
              Ouvrir l'éditeur →
            </Link>
          </div>

          <div class="bg-gradient-to-br from-cyan-400 to-blue-500 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8 rounded-[2.5rem] flex flex-col justify-between items-start group text-white">
            <div class="space-y-2">
              <h3 class="text-2xl font-black leading-tight">Créer une<br>nouvelle énigme.</h3>
              <p class="opacity-90 text-sm font-medium">Associez un défi intellectuel à une position GPS.</p>
            </div>
            <Link :href="route('mairie.enigmas.create')" class="mt-6 bg-white/20 backdrop-blur-sm border border-white/40 shadow-sm text-white px-6 py-3 rounded-2xl text-xs font-bold group-hover:scale-105 transition">
              Lancer l'énigme →
            </Link>
          </div>
        </div>

        <!-- Derniers lieux ajoutés -->
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500 mb-6 px-2">Derniers lieux ajoutés</h3>
          <div class="space-y-4">
            <div v-for="loc in recentLocations" :key="loc.id" class="flex justify-between items-center bg-white/20 p-5 rounded-2xl border border-white/40 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff]">
              <div>
                <p class="font-bold text-sm text-slate-700">{{ loc.name }}</p>
                <p class="text-[10px] text-slate-400 font-mono mt-1 italic font-bold">{{ loc.coordinates ? 'GPS Validé' : 'Erreur Coordonnées' }}</p>
              </div>
              <span class="text-[10px] font-bold bg-white/50 border border-white/50 shadow-sm px-3 py-1 rounded-full text-slate-500">Étape {{ loc.order }}</span>
            </div>
          </div>
        </div>

        <!-- Section Environnements -->
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500 mb-6 px-2">Vos environnements ({{ environments?.length ?? 0 }})</h3>

          <div v-if="environments && environments.length > 0" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="env in environments" :key="env.id" class="rounded-xl border border-white/40 shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] bg-white/20 p-4">
              <h3 class="font-bold text-slate-800">{{ env.name }}</h3>
              <p class="text-slate-500 text-xs mt-2 font-bold">
                Conservation : {{ env.data_retention_days }} jours
              </p>
              <p class="text-slate-400 text-xs mt-1 font-bold">
                Créé le {{ new Date(env.created_at).toLocaleDateString('fr-FR') }}
              </p>
            </div>
          </div>

          <p v-else class="text-slate-500 text-center py-6 font-bold">Aucun environnement pour le moment.</p>
        </div>
  
      </div>
    </div>

    <!-- Modal de partage -->
    <ShareModal 
      :show="showShareModal" 
      :url="selectedInviteUrl" 
      :title="city" 
      @close="showShareModal = false" 
    />
  </MairieLayout>
</template>

<style scoped>
/* Suppression du grain pour coller au design clair */
</style>
