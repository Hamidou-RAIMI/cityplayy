<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import MairieLayout from '@/Layouts/MairieLayout.vue';
import MapPicker from '@/Components/MapPicker.vue';

const props = defineProps(['location']);

const mapPickerRef = ref(null);

const form = useForm({
  name: props.location.name,
  order: props.location.order,
  latitude: props.location.location?.latitude || '',
  longitude: props.location.location?.longitude || '',
  description: props.location.description,
  history: props.location.history,
  image: null,
});

function handleManualSearch() {
  if (mapPickerRef.value && form.name) {
    mapPickerRef.value.searchByAddress(form.name);
  }
}

function updateLocation({ latitude, longitude }) {
  form.latitude = latitude;
  form.longitude = longitude;
}

function handleFileChange(event) {
  form.image = event.target.files[0];
}

function submit() {
  form.transform((data) => ({
    ...data,
    _method: 'PUT',
  })).post(route('mairie.locations.update', props.location.id));
}
</script>

<template>
  <MairieLayout>
    <div class="max-w-xl mx-auto space-y-6">
      <header>
        <Link
          :href="route('mairie.locations')"
          class="text-sm font-bold text-slate-500 hover:text-slate-800 transition mb-4 inline-flex items-center gap-2"
        >
          ← Retour sur la liste des lieux
        </Link>
        <p class="text-xs uppercase tracking-[0.35em] font-black text-cyan-600">Lieux</p>
        <h1 class="mt-2 text-3xl font-black text-slate-800">Modifier le lieu</h1>
      </header>

      <form @submit.prevent="submit" class="space-y-6 rounded-[2.5rem] border border-white/50 bg-white/40 backdrop-blur-md shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] p-8">

        <div>
          <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Nom du Lieu</label>
          <div class="flex gap-2">
            <input 
              type="text" 
              v-model="form.name" 
              class="flex-1 bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400" 
              placeholder="Ex: Place Amazon" 
              required 
            />
            <button 
              type="button"
              @click="handleManualSearch"
              class="rounded-xl bg-white/50 border border-white/50 px-4 py-3 text-xs font-black uppercase tracking-wider text-cyan-600 hover:bg-white/80 shadow-sm active:scale-95 transition-all flex items-center gap-2"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              Localiser
            </button>
          </div>
          <p v-if="form.errors.name" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.name }}</p>
        </div>

        <div>
          <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Localisation (Carte)</label>
          <MapPicker 
            ref="mapPickerRef"
            :latitude="form.latitude" 
            :longitude="form.longitude" 
            @update:location="updateLocation"
          />
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Latitude</label>
            <input type="number" step="any" v-model="form.latitude" class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm font-mono text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400" placeholder="6.3708" required />
            <p v-if="form.errors.latitude" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.latitude }}</p>
          </div>
          <div>
            <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Longitude</label>
            <input type="number" step="any" v-model="form.longitude" class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm font-mono text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400" placeholder="2.3925" required />
            <p v-if="form.errors.longitude" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.longitude }}</p>
          </div>
        </div>

        <div>
          <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Ordre d'activation (Étape n°)</label>
          <input type="number" v-model="form.order" class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400" placeholder="1" required />
          <p v-if="form.errors.order" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.order }}</p>
        </div>

        <div>
          <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Photo du Lieu (Optionnelle)</label>
          <input type="file" @change="handleFileChange" accept="image/*" class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:outline-none focus:border-cyan-500/50 transition file:mr-4 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-wider file:bg-cyan-50 file:text-cyan-600 hover:file:bg-cyan-100" />
          <p v-if="form.errors.image" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.image }}</p>
        </div>

        <div>
          <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Description Courte / Indication</label>
          <textarea v-model="form.description" rows="2" class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none" placeholder="Description rapide du lieu..." required></textarea>
          <p v-if="form.errors.description" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.description }}</p>
        </div>

        <div>
          <label class="text-xs font-black uppercase tracking-widest text-slate-500 mb-1 block px-1">Histoire / Anecdotes du Lieu</label>
          <textarea v-model="form.history" rows="4" class="w-full bg-white/50 border border-white/50 rounded-xl px-4 py-3 text-sm text-slate-700 shadow-[inset_1px_1px_3px_rgba(0,0,0,0.05)] focus:border-cyan-500 focus:ring-cyan-500 font-bold outline-none transition-all placeholder:text-slate-400 resize-none" placeholder="Histoire complète ou secrets culturels de ce lieu..." required></textarea>
          <p v-if="form.errors.history" class="text-xs text-red-500 font-bold mt-1">{{ form.errors.history }}</p>
        </div>

        <div class="pt-4 flex justify-end gap-3">
          <Link
            :href="route('mairie.locations')"
            class="rounded-xl border border-white/50 bg-white/40 px-6 py-3 text-xs font-black uppercase tracking-wider text-slate-600 hover:bg-white/60 shadow-sm active:scale-95 transition-all"
          >
            Annuler
          </Link>
          <button type="submit" :disabled="form.processing" class="rounded-xl bg-gradient-to-br from-cyan-400 to-blue-500 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-[2px_2px_8px_rgba(163,177,198,0.35)] hover:from-cyan-300 hover:to-blue-400 active:scale-95 transition-all disabled:opacity-50">
            {{ form.processing ? 'Mise à jour...' : 'Mettre à jour le lieu' }}
          </button>
        </div>
      </form>
    </div>
  </MairieLayout>
</template>
