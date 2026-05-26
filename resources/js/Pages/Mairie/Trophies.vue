<script setup>
import MairieLayout from '@/Layouts/MairieLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { 
  Award, 
  Plus, 
  Pencil, 
  Trash2, 
  Trophy, 
  Image as ImageIcon,
  X,
  CheckCircle2
} from 'lucide-vue-next';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps(['trophies']);

const isModalOpen = ref(false);
const editingTrophy = ref(null);

const form = useForm({
  title: '',
  description: '',
  min_points: 0,
  image: null,
});

const openCreateModal = () => {
  editingTrophy.value = null;
  form.reset();
  form.clearErrors();
  isModalOpen.value = true;
};

const openEditModal = (trophy) => {
  editingTrophy.value = trophy;
  form.clearErrors();
  form.title = trophy.title;
  form.description = trophy.description;
  form.min_points = trophy.min_points;
  form.image = null;
  isModalOpen.value = true;
};

const submit = () => {
  if (editingTrophy.value) {
    form.transform((data) => ({
      ...data,
      _method: 'PUT',
    })).post(route('mairie.trophies.update', editingTrophy.value.id), {
      onSuccess: () => closeModal(),
      forceFormData: true,
    });
  } else {
    form.post(route('mairie.trophies.store'), {
      onSuccess: () => closeModal(),
      forceFormData: true,
    });
  }
};

const closeModal = () => {
  isModalOpen.value = false;
  form.reset();
};

const deleteTrophy = (id) => {
  if (confirm('Voulez-vous vraiment supprimer ce trophée ?')) {
    form.delete(route('mairie.trophies.destroy', id));
  }
};

const getTrophyColor = (points) => {
  if (points <= 1000) return 'from-amber-600 to-amber-800';
  if (points <= 3000) return 'from-slate-300 to-slate-500';
  if (points <= 5000) return 'from-yellow-400 to-yellow-600';
  if (points <= 8000) return 'from-cyan-400 to-blue-500';
  return 'from-purple-500 to-indigo-700';
};
</script>

<template>
  <Head title="Gestion des Trophées" />

  <MairieLayout>
    <div class="space-y-8">
      <!-- Header -->
      <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <span class="text-[10px] font-black uppercase tracking-[0.3em] text-cyan-600">Récompenses</span>
          <h1 class="mt-1 text-3xl font-black tracking-tight text-slate-800 flex items-center gap-3">
            <Award class="h-8 w-8 text-cyan-500" />
            Gestion des Trophées
          </h1>
          <p class="text-slate-500 text-sm font-medium mt-1">Configurez les récompenses pour les meilleurs challengers.</p>
        </div>
        <button 
          @click="openCreateModal"
          class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-cyan-500/20 hover:scale-105 active:scale-95 transition-all"
        >
          <Plus class="h-4 w-4" />
          Nouveau Trophée
        </button>
      </header>

      <!-- Trophies Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="trophy in trophies" 
          :key="trophy.id"
          class="group bg-white/40 backdrop-blur-sm border border-white/60 rounded-[2.5rem] p-6 shadow-sm hover:shadow-xl transition-all duration-300 relative overflow-hidden"
        >
          <div v-if="!trophy.mairie_id" class="absolute top-4 right-4 px-3 py-1 bg-slate-100 rounded-full text-[8px] font-black uppercase tracking-widest text-slate-400 border border-slate-200">
            Global
          </div>

          <div class="flex flex-col items-center text-center space-y-4">
            <div 
              :class="[
                'h-20 w-20 rounded-[1.5rem] flex items-center justify-center shadow-xl border-4 border-white bg-gradient-to-br overflow-hidden',
                getTrophyColor(trophy.min_points)
              ]"
            >
              <img v-if="trophy.image_path" :src="'/storage/' + trophy.image_path" class="w-full h-full object-cover" />
              <Trophy v-else class="h-10 w-10 text-white drop-shadow-md" />
            </div>

            <div class="space-y-1">
              <h3 class="text-lg font-black text-slate-800">{{ trophy.title }}</h3>
              <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-cyan-50 rounded-full text-[10px] font-black text-cyan-700 uppercase tracking-wider border border-cyan-100">
                {{ trophy.min_points }} Points
              </div>
            </div>

            <p class="text-xs font-medium text-slate-500 line-clamp-2 italic">
              "{{ trophy.description }}"
            </p>

            <div v-if="trophy.mairie_id" class="flex items-center gap-2 w-full pt-4 border-t border-white/40">
              <button 
                @click="openEditModal(trophy)"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-white/60 rounded-xl text-[10px] font-black uppercase tracking-wider text-slate-600 hover:bg-white transition-colors"
              >
                <Pencil class="h-3 w-3" />
                Modifier
              </button>
              <button 
                @click="deleteTrophy(trophy.id)"
                class="p-2.5 bg-red-50 text-red-500 rounded-xl hover:bg-red-100 transition-colors"
              >
                <Trash2 class="h-4 w-4" />
              </button>
            </div>
            <div v-else class="w-full pt-4 border-t border-white/40">
              <p class="text-[9px] font-black text-slate-400 uppercase italic">Trophée système non modifiable</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Modal -->
      <Modal :show="isModalOpen" @close="closeModal" max-width="md">
        <div class="p-8 bg-white/90 backdrop-blur-xl rounded-[2.5rem] border border-white/50 shadow-2xl">
          <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tight">
              {{ editingTrophy ? 'Modifier le Trophée' : 'Nouveau Trophée' }}
            </h2>
            <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl">
              <X class="h-5 w-5 text-slate-400" />
            </button>
          </div>

          <form @submit.prevent="submit" class="space-y-6">
            <div>
              <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block px-2">Titre du trophée</label>
              <input 
                v-model="form.title"
                type="text" 
                required
                class="w-full px-5 py-4 bg-white border-white rounded-2xl text-sm font-bold text-slate-700 shadow-inner focus:ring-cyan-500 outline-none transition-all"
                placeholder="Ex: Maître de Cotonou"
              />
              <p v-if="form.errors.title" class="text-xs text-red-500 font-bold mt-1 px-2">{{ form.errors.title }}</p>
            </div>

            <div>
              <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block px-2">Description</label>
              <textarea 
                v-model="form.description"
                required
                rows="3"
                class="w-full px-5 py-4 bg-white border-white rounded-2xl text-sm font-bold text-slate-700 shadow-inner focus:ring-cyan-500 outline-none transition-all"
                placeholder="Petite phrase d'encouragement..."
              ></textarea>
              <p v-if="form.errors.description" class="text-xs text-red-500 font-bold mt-1 px-2">{{ form.errors.description }}</p>
            </div>

            <div>
              <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block px-2">Seuil de points (Min)</label>
              <input 
                v-model="form.min_points"
                type="number" 
                required
                class="w-full px-5 py-4 bg-white border-white rounded-2xl text-sm font-bold text-slate-700 shadow-inner focus:ring-cyan-500 outline-none transition-all"
              />
              <p v-if="form.errors.min_points" class="text-xs text-red-500 font-bold mt-1 px-2">{{ form.errors.min_points }}</p>
            </div>

            <div>
              <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block px-2">Photo du trophée (Optionnel)</label>
              <div class="flex items-center gap-4">
                <label class="flex-1 flex flex-col items-center justify-center border-2 border-dashed border-slate-200 rounded-2xl p-4 cursor-pointer hover:bg-slate-50 transition-colors">
                  <ImageIcon class="h-6 w-6 text-slate-300 mb-1" />
                  <span class="text-[10px] font-black text-slate-400 uppercase">Choisir une image</span>
                  <input type="file" @input="form.image = $event.target.files[0]" class="hidden" accept="image/*" />
                </label>
                <div v-if="form.image || editingTrophy?.image_path" class="h-16 w-16 rounded-xl bg-slate-100 flex items-center justify-center overflow-hidden border border-slate-200">
                  <CheckCircle2 class="h-6 w-6 text-green-500" />
                </div>
              </div>
              <p v-if="form.errors.image" class="text-xs text-red-500 font-bold mt-1 px-2">{{ form.errors.image }}</p>
            </div>

            <button 
              type="submit"
              :disabled="form.processing"
              class="w-full py-4 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-3xl font-black text-sm uppercase tracking-widest shadow-lg shadow-cyan-500/20 hover:scale-[1.02] active:scale-95 transition-all disabled:opacity-50"
            >
              <template v-if="form.processing">
                {{ editingTrophy ? 'Mise à jour...' : 'Création...' }}
              </template>
              <template v-else>
                {{ editingTrophy ? 'Mettre à jour' : 'Créer le trophée' }}
              </template>
            </button>
          </form>
        </div>
      </Modal>
    </div>
  </MairieLayout>
</template>
