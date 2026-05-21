<script setup>
import { ref } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputError from '@/Components/InputError.vue';
import { ArrowLeft, Upload } from 'lucide-vue-next';

const { props: pageProps } = usePage();
const props = defineProps(['mairie', 'environment']);

const processing = ref(false);
const form = ref({
  name: props.mairie.name,
  email: props.mairie.email,
  environment_name: props.environment?.name || '',
  data_retention_days: props.environment?.data_retention_days || 30,
  conclusion_message: props.environment?.conclusion_message || '',
  image: null,
});
const imagePreview = ref(props.environment?.image_path ? '/storage/' + props.environment.image_path : null);

function handleImageChange(event) {
  const file = event.target.files[0];
  if (file) {
    form.value.image = file;
    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
}

function submit() {
  console.log('Form data to send:', form.value);
  processing.value = true;
  const formData = new FormData();
  formData.append('name', form.value.name);
  formData.append('email', form.value.email);
  formData.append('environment_name', form.value.environment_name);
  formData.append('data_retention_days', form.value.data_retention_days);
  formData.append('conclusion_message', form.value.conclusion_message);
  if (form.value.image) {
    formData.append('image', form.value.image);
  }
  formData.append('_method', 'PUT');
  router.post(route('admin.mairies.update', props.mairie), formData, {
    onFinish: () => {
      processing.value = false;
    },
    onError: (errors) => {
      console.log('Validation errors:', errors);
      processing.value = false;
    },
    onSuccess: () => {
      console.log('Success!');
    },
  });
}
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <div class="max-w-2xl mx-auto space-y-6">
        <header>
          <Link
            :href="route('admin.dashboard')"
            class="text-sm font-bold text-slate-700 hover:text-cyan-600 transition mb-4 inline-flex items-center gap-2"
          >
            <ArrowLeft class="h-4 w-4" />
            Retour au tableau de bord
          </Link>
          <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600">Super Admin</p>
          <h1 class="mt-2 text-3xl font-black text-slate-800">Modifier la mairie</h1>
        </header>

        <form @submit.prevent="submit" class="space-y-4 rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8">
          <div class="space-y-4">
            <h2 class="text-lg font-black text-cyan-600">Informations de la mairie</h2>

            <div>
              <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Nom de la mairie</label>
              <input
                v-model="form.name"
                type="text"
                required
                :class="[
                  'mt-1 w-full rounded-xl border bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400',
                  pageProps.errors.name ? 'border-red-300 focus:border-red-500' : 'border-white/50 focus:border-cyan-500'
                ]"
                placeholder="Ex: Mairie de cotonou"
              />
              <InputError :message="pageProps.errors.name" class="mt-2" />
            </div>

            <div>
              <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Email</label>
              <input
                v-model="form.email"
                type="email"
                required
                :class="[
                  'mt-1 w-full rounded-xl border bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400',
                  pageProps.errors.email ? 'border-red-300 focus:border-red-500' : 'border-white/50 focus:border-cyan-500'
                ]"
                placeholder="mairie@exemple.com"
              />
              <InputError :message="pageProps.errors.email" class="mt-2" />
            </div>
          </div>

          <div class="h-px bg-white/40" />

          <div class="space-y-4">
            <h2 class="text-lg font-black text-purple-600">Environnement associé</h2>

            <div>
              <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Nom de la ville/environnement</label>
              <input
                v-model="form.environment_name"
                type="text"
                required
                :class="[
                  'mt-1 w-full rounded-xl border bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400',
                  pageProps.errors.environment_name ? 'border-red-300 focus:border-red-500' : 'border-white/50 focus:border-cyan-500'
                ]"
                placeholder="Ex: cotonou"
              />
              <InputError :message="pageProps.errors.environment_name" class="mt-2" />
            </div>

            <div>
              <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Image de la ville</label>
              <div class="mt-1 space-y-3">
                <div
                  v-if="imagePreview"
                  class="relative rounded-xl overflow-hidden border border-white/50 bg-white/30"
                >
                  <img :src="imagePreview" alt="Preview" class="w-full h-48 object-cover" />
                  <button
                    type="button"
                    @click="imagePreview = props.environment?.image_path ? '/storage/' + props.environment.image_path : null; form.image = null"
                    class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
                <label
                  class="flex items-center justify-center gap-2 w-full rounded-xl border border-dashed border-white/50 bg-white/30 px-4 py-6 text-sm text-slate-500 cursor-pointer hover:bg-white/50 transition"
                >
                  <Upload class="w-5 h-5" />
                  <span class="font-bold">{{ imagePreview ? 'Changer l\'image' : 'Ajouter une image' }}</span>
                  <input
                    type="file"
                    accept="image/*"
                    @change="handleImageChange"
                    class="hidden"
                  />
                </label>
              </div>
              <InputError :message="pageProps.errors.image" class="mt-2" />
            </div>

            <div>
              <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Durée de conservation des données (jours)</label>
              <input
                v-model.number="form.data_retention_days"
                type="number"
                min="1"
                required
                :class="[
                  'mt-1 w-full rounded-xl border bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400',
                  pageProps.errors.data_retention_days ? 'border-red-300 focus:border-red-500' : 'border-white/50 focus:border-cyan-500'
                ]"
                placeholder="30"
              />
              <InputError :message="pageProps.errors.data_retention_days" class="mt-2" />
            </div>

            <div>
              <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block">Message de conclusion</label>
              <textarea
                v-model="form.conclusion_message"
                required
                rows="4"
                :class="[
                  'mt-1 w-full rounded-xl border bg-white/50 px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400',
                  pageProps.errors.conclusion_message ? 'border-red-300 focus:border-red-500' : 'border-white/50 focus:border-cyan-500'
                ]"
                placeholder="Message affiché à la fin du parcours..."
              />
              <InputError :message="pageProps.errors.conclusion_message" class="mt-2" />
            </div>
          </div>

          <div class="pt-4 flex justify-end gap-3">
            <Link
              :href="route('admin.mairies.index')"
              class="rounded-xl border border-white/50 bg-white/40 px-6 py-3 text-xs font-black uppercase tracking-wider text-slate-600 hover:bg-white/60 shadow-sm active:scale-95 transition-all"
            >
              Annuler
            </Link>
            <button
              type="submit"
              :disabled="processing"
              class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ processing ? 'Mise à jour...' : 'Mettre à jour' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
