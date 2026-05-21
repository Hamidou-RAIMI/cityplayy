<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Globe, MapPin, Building2 } from 'lucide-vue-next';

const props = defineProps(['locations', 'environments']);
</script>

<template>
  <AdminLayout>
    <div class="min-h-screen bg-gradient-to-b from-blue-200 via-white to-blue-200 text-slate-800 p-6 font-sans">
      <header class="flex justify-between items-center mb-10 pb-6 border-b border-white/40">
        <div>
          <h1 class="text-3xl font-black tracking-tight uppercase text-slate-800">Villes & Territoires</h1>
          <p class="text-xs text-slate-500 font-mono tracking-widest mt-1">Gestion des environnements et lieux</p>
        </div>
      </header>

      <div class="max-w-7xl mx-auto space-y-8">
        <!-- Environnements -->
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <Globe class="h-6 w-6 text-cyan-600" />
            Environnements ({{ environments.length }})
          </h2>

          <div v-if="environments.length > 0" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="env in environments" :key="env.id" class="bg-white/30 border border-white/40 p-5 rounded-2xl shadow-[inset_1px_1px_4px_rgba(163,177,198,0.1),-1px_-1px_4px_#ffffff] hover:bg-white/40 transition">
              <div class="flex items-start gap-3">
                <div v-if="env.image_path" class="flex-shrink-0">
                  <img
                    :src="env.image_path.startsWith('http') || env.image_path.startsWith('/storage/') ? env.image_path : '/storage/' + env.image_path"
                    :alt="env.name"
                    class="w-16 h-16 object-cover rounded-xl border border-white/50 shadow-sm"
                  />
                </div>
                <div v-else class="h-16 w-16 rounded-xl bg-cyan-500/20 flex items-center justify-center flex-shrink-0">
                  <Building2 class="h-8 w-8 text-cyan-600" />
                </div>
                <div class="flex-1 min-w-0">
                  <h3 class="text-lg font-bold text-slate-800 truncate">{{ env.name }}</h3>
                  <p class="text-sm text-slate-500 mt-1">
                    Mairie : {{ env.mairie?.name || 'Non affecté' }}
                  </p>
                  <p class="text-xs text-slate-400 mt-2">
                    Conservation : {{ env.data_retention_days }} jours
                  </p>
                </div>
              </div>
            </div>
          </div>
          <p v-else class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucun environnement pour le moment.
          </p>
        </div>

        <!-- Lieux -->
        <div class="bg-white/40 border border-white/50 shadow-[12px_12px_24px_rgba(163,177,198,0.25),-12px_-12px_24px_#ffffff] backdrop-blur-md rounded-[2.5rem] p-8">
          <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
            <MapPin class="h-6 w-6 text-pink-600" />
            Lieux créés ({{ locations.length }})
          </h2>

          <div v-if="locations.length > 0" class="space-y-4">
            <div v-for="loc in locations" :key="loc.id" class="flex items-center gap-4 p-4 bg-white/30 rounded-2xl border border-white/40">
              <div v-if="loc.image_path" class="flex-shrink-0">
                <img
                  :src="loc.image_path.startsWith('http') || loc.image_path.startsWith('/storage/') ? loc.image_path : '/storage/' + loc.image_path"
                  :alt="loc.name"
                  class="w-12 h-12 object-cover rounded-lg border border-white/50"
                />
              </div>
              <div class="flex-1 min-w-0">
                <h4 class="font-bold text-slate-800">{{ loc.name }}</h4>
                <p class="text-sm text-slate-500">
                  Environnement : {{ loc.environment?.name || 'Non affecté' }}
                </p>
              </div>
              <span class="text-slate-500 text-sm font-medium whitespace-nowrap">
                {{ new Date(loc.created_at).toLocaleDateString('fr-FR') }}
              </span>
            </div>
          </div>
          <p v-else class="text-center py-10 border border-dashed border-white/50 rounded-2xl text-slate-500 text-sm font-bold">
            Aucun lieu pour le moment.
          </p>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
