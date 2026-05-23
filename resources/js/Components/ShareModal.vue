<script setup>
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import { 
  X, 
  Share2, 
  MessageCircle, 
  Facebook, 
  Mail, 
  Send,
  Twitter,
  Copy,
  Check
} from 'lucide-vue-next';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  show: Boolean,
  url: String,
  title: String,
});

const emit = defineEmits(['close']);

const copied = ref(false);
const processingBulk = ref(false);

const copyToClipboard = () => {
  navigator.clipboard.writeText(props.url);
  copied.value = true;
  setTimeout(() => copied.value = false, 2000);
};

const shareWhatsApp = () => {
  const text = encodeURIComponent(`Rejoignez notre parcours CityPlay à ${props.title} ! Cliquez ici : ${props.url}`);
  window.open(`https://wa.me/?text=${text}`, '_blank');
};

const shareFacebook = () => {
  window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(props.url)}`, '_blank');
};

const shareTwitter = () => {
  const text = encodeURIComponent(`Découvrez ${props.title} avec CityPlay !`);
  window.open(`https://twitter.com/intent/tweet?text=${text}&url=${encodeURIComponent(props.url)}`, '_blank');
};

const shareEmail = () => {
  const subject = encodeURIComponent(`Invitation CityPlay - ${props.title}`);
  const body = encodeURIComponent(`Bonjour,\n\nLa mairie de ${props.title} vous invite à découvrir la ville avec CityPlay !\n\nRejoignez le parcours ici : ${props.url}`);
  window.location.href = `mailto:?subject=${subject}&body=${body}`;
};

const shareToAllPlayers = () => {
  if (confirm("Voulez-vous envoyer cette invitation à TOUS les joueurs inscrits sur la plateforme ?")) {
    processingBulk.value = true;
    router.post(route('mairie.invitations.bulk-share'), {
      url: props.url
    }, {
      onFinish: () => {
        processingBulk.value = false;
        emit('close');
      }
    });
  }
};
</script>

<template>
  <Modal :show="show" @close="emit('close')" max-width="md">
    <div class="p-6 bg-white/90 backdrop-blur-xl rounded-[2.5rem] border border-white/50 shadow-2xl">
      <!-- Header -->
      <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
          <div class="p-3 bg-cyan-100 rounded-2xl text-cyan-600">
            <Share2 class="h-6 w-6" />
          </div>
          <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">Partager le parcours</h2>
        </div>
        <button @click="emit('close')" class="p-2 hover:bg-slate-100 rounded-xl transition-colors">
          <X class="h-5 w-5 text-slate-400" />
        </button>
      </div>

      <!-- Social Networks Grid -->
      <div class="grid grid-cols-2 gap-4 mb-8">
        <button 
          @click="shareWhatsApp"
          class="flex flex-col items-center gap-2 p-4 rounded-3xl bg-[#25D366]/10 text-[#25D366] border border-[#25D366]/20 hover:bg-[#25D366]/20 transition-all font-bold text-xs uppercase tracking-wider"
        >
          <MessageCircle class="h-8 w-8" />
          WhatsApp
        </button>
        <button 
          @click="shareFacebook"
          class="flex flex-col items-center gap-2 p-4 rounded-3xl bg-[#1877F2]/10 text-[#1877F2] border border-[#1877F2]/20 hover:bg-[#1877F2]/20 transition-all font-bold text-xs uppercase tracking-wider"
        >
          <Facebook class="h-8 w-8" />
          Facebook
        </button>
        <button 
          @click="shareTwitter"
          class="flex flex-col items-center gap-2 p-4 rounded-3xl bg-[#1DA1F2]/10 text-[#1DA1F2] border border-[#1DA1F2]/20 hover:bg-[#1DA1F2]/20 transition-all font-bold text-xs uppercase tracking-wider"
        >
          <Twitter class="h-8 w-8" />
          Twitter / X
        </button>
        <button 
          @click="shareEmail"
          class="flex flex-col items-center gap-2 p-4 rounded-3xl bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-all font-bold text-xs uppercase tracking-wider"
        >
          <Mail class="h-8 w-8" />
          Email
        </button>
      </div>

      <!-- Bulk Share Section -->
      <div class="mb-8 pt-6 border-t border-slate-100">
        <button 
          @click="shareToAllPlayers"
          :disabled="processingBulk"
          class="w-full flex items-center justify-center gap-3 p-4 rounded-3xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white shadow-lg shadow-cyan-500/20 hover:scale-[1.02] active:scale-95 transition-all font-black text-sm uppercase tracking-widest disabled:opacity-50"
        >
          <Send v-if="!processingBulk" class="h-5 w-5" />
          <svg v-else class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ processingBulk ? 'Envoi en cours...' : 'Envoyer à tous les joueurs' }}
        </button>
        <p class="text-center text-[10px] text-slate-400 font-bold mt-3 uppercase tracking-tighter italic">
          Envoie une notification et un email à tous les citoyens inscrits.
        </p>
      </div>

      <!-- Copy Link -->
      <div class="relative">
        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block px-2">Lien direct</label>
        <div class="flex items-center gap-2 p-1 bg-slate-50 border border-slate-200 rounded-2xl">
          <input 
            type="text" 
            readonly 
            :value="url"
            class="flex-1 bg-transparent border-none text-xs font-mono font-bold text-slate-500 px-3 outline-none focus:ring-0"
          />
          <button 
            @click="copyToClipboard"
            class="p-3 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors shadow-sm"
          >
            <Check v-if="copied" class="h-4 w-4 text-green-500" />
            <Copy v-else class="h-4 w-4" />
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>
