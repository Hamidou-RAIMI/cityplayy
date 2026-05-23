<script setup>
import PlayerLayout from '@/Layouts/PlayerLayout.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Camera, Trash2, CheckCircle2 } from 'lucide-vue-next';

const page = usePage();
const user = ref(page.props.auth.user);

const photoInput = ref(null);

const form = useForm({
  photo: null,
});

const updatePhoto = () => {
  if (photoInput.value.files[0]) {
    form.photo = photoInput.value.files[0];
    form.post(route('player.profile.photo.update'), {
      preserveScroll: true,
      onSuccess: () => {
        form.reset();
        user.value = page.props.auth.user;
      },
    });
  }
};

const deletePhoto = () => {
  if (confirm('Voulez-vous vraiment supprimer votre photo de profil ?')) {
    form.delete(route('player.profile.photo.delete'), {
      preserveScroll: true,
      onSuccess: () => {
        user.value = page.props.auth.user;
      },
    });
  }
};

const selectNewPhoto = () => {
  photoInput.value.click();
};
</script>

<template>
  <PlayerLayout>
    <div class="space-y-6 text-slate-700 max-w-4xl mx-auto">
      <header>
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-600">Mon compte</span>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-800">👤 Mon Profil</h1>
      </header>

      <div class="grid gap-8 md:grid-cols-2">
        <!-- Avatar & Identité Section -->
        <section class="rounded-[3rem] border border-white/50 bg-white/40 p-8 shadow-xl backdrop-blur-md">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2">
            <Camera class="h-5 w-5 text-cyan-500" />
            Avatar & Identité
          </h2>
          
          <div class="flex flex-col items-center space-y-6">
            <!-- Profile Photo Display -->
            <div class="relative group">
              <div class="h-32 w-32 rounded-[2.5rem] border-4 border-white shadow-2xl overflow-hidden bg-slate-100">
                <img 
                  :src="user.profile_photo_url" 
                  :alt="user.name"
                  class="h-full w-full object-cover"
                />
              </div>
              
              <button 
                @click="selectNewPhoto"
                class="absolute -bottom-2 -right-2 p-3 bg-cyan-500 text-white rounded-2xl shadow-lg hover:scale-110 transition-transform"
              >
                <Camera class="h-5 w-5" />
              </button>
            </div>

            <input 
              type="file" 
              ref="photoInput" 
              class="hidden" 
              @change="updatePhoto"
              accept="image/*"
            />

            <div class="text-center space-y-1">
              <p class="text-xl font-black text-slate-800">{{ user.name }}</p>
              <p class="text-xs font-bold text-slate-400">{{ user.email }}</p>
            </div>

            <div class="flex gap-3">
              <button 
                v-if="user.profile_photo_path"
                @click="deletePhoto"
                class="flex items-center gap-2 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-red-500 bg-red-50 rounded-xl border border-red-100 hover:bg-red-100 transition-colors"
              >
                <Trash2 class="h-3 w-3" />
                Supprimer la photo
              </button>
            </div>

            <div v-if="form.recentlySuccessful" class="flex items-center gap-2 text-green-600 animate-pulse">
              <CheckCircle2 class="h-4 w-4" />
              <span class="text-[10px] font-black uppercase tracking-widest">Mis à jour !</span>
            </div>
          </div>
        </section>

        <!-- Statistiques Section -->
        <section class="rounded-[3rem] border border-white/50 bg-white/40 p-8 shadow-xl backdrop-blur-md">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2">
            📊 Statistiques de Jeu
          </h2>
          <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-white/20 rounded-2xl border border-white/50 text-center">
              <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter mb-1">Énigmes</p>
              <p class="text-xl font-black text-slate-800">--</p>
            </div>
            <div class="p-4 bg-white/20 rounded-2xl border border-white/50 text-center">
              <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter mb-1">Points</p>
              <p class="text-xl font-black text-slate-800">--</p>
            </div>
          </div>
          <p class="text-slate-400 text-[10px] font-bold text-center mt-6 italic">Statistiques détaillées bientôt disponibles...</p>
        </section>

        <section class="rounded-[3rem] border border-white/50 bg-white/40 p-8 shadow-xl backdrop-blur-md">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-widest mb-2">⏳ Historique</h2>
          <div class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm text-center">
            <p class="text-slate-400 text-xs font-bold italic">Historique bientôt disponible...</p>
          </div>
        </section>

        <section class="rounded-[3rem] border border-white/50 bg-white/40 p-8 shadow-xl backdrop-blur-md">
          <h2 class="text-base font-black text-slate-800 uppercase tracking-widest mb-2">⚙️ Paramètres</h2>
          <div class="rounded-2xl border border-white/50 bg-white/20 p-4 shadow-sm text-center">
            <p class="text-slate-400 text-xs font-bold italic">Préférences bientôt disponibles...</p>
          </div>
        </section>
      </div>
    </div>
  </PlayerLayout>
</template>
